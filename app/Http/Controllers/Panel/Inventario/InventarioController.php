<?php

namespace App\Http\Controllers\Panel\Inventario;

use App\Http\Controllers\Controller;
use App\Models\ArticuloInventario;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Listado de inventario (/panel/inventario).
 *
 * Toda la lógica (búsqueda, filtros, orden, paginación y estado del stock)
 * vive aquí, en Laravel. React solo muestra lo que recibe.
 * Los filtros llegan como parámetros de la URL, por ejemplo:
 *   /panel/inventario?buscar=a10&marca=Samsung&estado=bajo&orden=precio&dir=desc&por_pagina=25
 */
#[Middleware('auth')]
#[Middleware('verified')]
class InventarioController extends Controller
{
    /** Columnas por las que se puede ordenar (nombre en la URL => columna real). */
    private const ORDENES = [
        'marca' => 'marca',
        'modelo' => 'modelo',
        'precio' => 'precio_venta',
        'stock' => 'stock',
    ];

    private const POR_PAGINA = [10, 25, 50, 100];

    public function index(Request $request): Response
    {
        $filtros = [
            'buscar' => trim((string) $request->query('buscar', '')),
            'marca' => (string) $request->query('marca', ''),
            'estado' => (string) $request->query('estado', ''),
            'orden' => array_key_exists($request->query('orden'), self::ORDENES) ? $request->query('orden') : 'marca',
            'dir' => $request->query('dir') === 'desc' ? 'desc' : 'asc',
            'por_pagina' => in_array((int) $request->query('por_pagina'), self::POR_PAGINA, true) ? (int) $request->query('por_pagina') : 10,
        ];

        $articulos = ArticuloInventario::query()
            ->select(['id', 'marca', 'modelo', 'precio_venta', 'stock', 'stock_minimo', 'en_camino'])
            // Buscador: marca o modelo, sin distinguir mayúsculas.
            ->when($filtros['buscar'] !== '', function ($q) use ($filtros) {
                $texto = '%'.mb_strtolower($filtros['buscar']).'%';
                $q->where(fn ($q) => $q
                    ->whereRaw('LOWER(marca) LIKE ?', [$texto])
                    ->orWhereRaw('LOWER(modelo) LIKE ?', [$texto]));
            })
            ->when($filtros['marca'] !== '', fn ($q) => $q->where('marca', $filtros['marca']))
            // Reglas de stock (mismas que estadoDe()).
            ->when($filtros['estado'] === 'sin_stock', fn ($q) => $q->where('stock', 0))
            ->when($filtros['estado'] === 'bajo', fn ($q) => $q->where('stock', '>', 0)->whereColumn('stock', '<=', 'stock_minimo'))
            ->when($filtros['estado'] === 'disponible', fn ($q) => $q->whereColumn('stock', '>', 'stock_minimo'))
            ->orderBy(self::ORDENES[$filtros['orden']], $filtros['dir'])
            ->orderBy('id') // orden estable entre páginas
            ->paginate($filtros['por_pagina'])
            ->withQueryString()
            ->through(fn (ArticuloInventario $a) => [
                'id' => $a->id,
                'marca' => $a->marca,
                'modelo' => $a->modelo,
                'precio' => (float) $a->precio_venta,
                'stock' => $a->stock,
                'stock_minimo' => $a->stock_minimo,
                'en_camino' => $a->en_camino,
                'estado' => $this->estadoDe($a),
            ]);

        return Inertia::render('Inventario/Index', [
            'articulos' => $articulos,
            'marcas' => ArticuloInventario::query()->distinct()->orderBy('marca')->pluck('marca'),
            'filtros' => $filtros,
        ]);
    }

    /** Sin stock: 0 · Stock bajo: 1..mínimo · Disponible: más que el mínimo. */
    private function estadoDe(ArticuloInventario $a): string
    {
        if ($a->stock === 0) {
            return 'sin_stock';
        }

        return $a->stock <= $a->stock_minimo ? 'bajo' : 'disponible';
    }
}

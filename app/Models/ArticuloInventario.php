<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticuloInventario extends Model
{
    protected $table = 'articulos_inventario';

    protected $fillable = [
        'marca',
        'modelo',
        'codigo',
        'descripcion',
        'precio_venta',
        'stock',
        'stock_minimo',
        'en_camino',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio_venta' => 'decimal:2',
            'stock' => 'integer',
            'stock_minimo' => 'integer',
            'en_camino' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function proveedores(): HasMany
    {
        return $this->hasMany(ProveedorArticulo::class);
    }
}

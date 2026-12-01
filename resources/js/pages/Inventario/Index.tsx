/**
 * Página "Inventario" (/panel/inventario).
 *
 * La renderiza InventarioController::index(). Esta página NO filtra ni ordena
 * datos: cada cambio de filtro pide a Laravel la página correspondiente con
 * router.get() de Inertia, y Laravel devuelve solo los registros a mostrar.
 */
import { router } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import { route } from 'ziggy-js';
import AdminLayout from '@/layouts/AdminLayout';

type Estado = 'disponible' | 'bajo' | 'sin_stock';

type Articulo = {
    id: number;
    marca: string;
    modelo: string;
    precio: number;
    stock: number;
    stock_minimo: number;
    en_camino: number;
    estado: Estado;
};

type Filtros = {
    buscar: string;
    marca: string;
    estado: string;
    orden: 'marca' | 'modelo' | 'precio' | 'stock';
    dir: 'asc' | 'desc';
    por_pagina: number;
};

type Props = {
    articulos: {
        data: Articulo[];
        current_page: number;
        last_page: number;
        from: number | null;
        to: number | null;
        total: number;
    };
    marcas: string[];
    filtros: Filtros;
};

const ESTADOS: Record<Estado, { texto: string; clase: string }> = {
    disponible: { texto: 'Disponible', clase: 'bg-green-50 text-green-700' },
    bajo: { texto: 'Stock bajo', clase: 'bg-amber-50 text-amber-700' },
    sin_stock: { texto: 'Sin stock', clase: 'bg-red-50 text-red-700' },
};

const precioFormato = new Intl.NumberFormat('es-AR', {
    style: 'currency',
    currency: 'ARS',
});

const inputClase =
    'h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none';

export default function Index({ articulos, marcas, filtros }: Props) {
    const [buscar, setBuscar] = useState(filtros.buscar);

    // Pide a Laravel la lista con los filtros nuevos (vuelve a la página 1).
    const aplicar = (cambios: Partial<Filtros> & { page?: number }) => {
        const params = { ...filtros, page: 1, ...cambios };
        // No mandar parámetros vacíos para que la URL quede limpia.
        const limpios = Object.fromEntries(
            Object.entries(params).filter(([, v]) => v !== '' && v !== null),
        );
        router.get(route('panel.inventario'), limpios, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    // Buscador: espera 400 ms después de la última tecla antes de consultar.
    const primeraVez = useRef(true);
    useEffect(() => {
        if (primeraVez.current) {
            primeraVez.current = false;
            return;
        }
        const t = setTimeout(() => aplicar({ buscar }), 400);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [buscar]);

    const ordenarPor = (orden: Filtros['orden']) =>
        aplicar({
            orden,
            dir:
                filtros.orden === orden && filtros.dir === 'asc'
                    ? 'desc'
                    : 'asc',
        });

    const Encabezado = ({
        texto,
        orden,
        derecha,
    }: {
        texto: string;
        orden?: Filtros['orden'];
        derecha?: boolean;
    }) => (
        <th
            className={`px-4 py-3 text-xs font-medium text-gray-500 ${derecha ? 'text-right' : 'text-left'}`}
        >
            {orden ? (
                <button
                    type="button"
                    onClick={() => ordenarPor(orden)}
                    className="inline-flex items-center gap-1 hover:text-gray-700"
                >
                    {texto}
                    <span className="text-[10px]">
                        {filtros.orden === orden
                            ? filtros.dir === 'asc'
                                ? '▲'
                                : '▼'
                            : '↕'}
                    </span>
                </button>
            ) : (
                texto
            )}
        </th>
    );

    const { current_page, last_page } = articulos;

    return (
        <AdminLayout title="Inventario">
            <div className="rounded-2xl border border-gray-200 bg-white">
                {/* Encabezado y filtros */}
                <div className="flex flex-col gap-4 border-b border-gray-200 p-5 md:p-6">
                    <div>
                        <h2 className="text-lg font-semibold text-gray-800">
                            Módulos en inventario
                        </h2>
                        <p className="text-sm text-gray-500">
                            {articulos.total} registros
                        </p>
                    </div>

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <input
                            type="search"
                            value={buscar}
                            onChange={(e) => setBuscar(e.target.value)}
                            placeholder="Buscar marca o modelo…"
                            className={`${inputClase} lg:col-span-2`}
                        />
                        <select
                            value={filtros.marca}
                            onChange={(e) => aplicar({ marca: e.target.value })}
                            className={inputClase}
                        >
                            <option value="">Todas las marcas</option>
                            {marcas.map((m) => (
                                <option key={m} value={m}>
                                    {m}
                                </option>
                            ))}
                        </select>
                        <select
                            value={filtros.estado}
                            onChange={(e) =>
                                aplicar({ estado: e.target.value })
                            }
                            className={inputClase}
                        >
                            <option value="">Todos los estados</option>
                            <option value="disponible">Disponible</option>
                            <option value="bajo">Stock bajo</option>
                            <option value="sin_stock">Sin stock</option>
                        </select>
                    </div>
                </div>

                {/* Tabla (con scroll horizontal en pantallas chicas) */}
                <div className="custom-scrollbar overflow-x-auto">
                    <table className="w-full min-w-[800px]">
                        <thead className="border-b border-gray-200 bg-gray-50">
                            <tr>
                                <Encabezado texto="Marca" orden="marca" />
                                <Encabezado texto="Modelo" orden="modelo" />
                                <Encabezado
                                    texto="Precio"
                                    orden="precio"
                                    derecha
                                />
                                <Encabezado
                                    texto="Stock"
                                    orden="stock"
                                    derecha
                                />
                                <Encabezado texto="Mínimo" derecha />
                                <Encabezado texto="En camino" derecha />
                                <Encabezado texto="Estado" />
                                <Encabezado texto="Acciones" derecha />
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-gray-100">
                            {articulos.data.map((a) => (
                                <tr key={a.id} className="hover:bg-gray-50">
                                    <td className="px-4 py-3 text-sm font-medium text-gray-800">
                                        {a.marca}
                                    </td>
                                    <td className="px-4 py-3 text-sm text-gray-600">
                                        {a.modelo}
                                    </td>
                                    <td className="px-4 py-3 text-right text-sm text-gray-800 tabular-nums">
                                        {precioFormato.format(a.precio)}
                                    </td>
                                    <td className="px-4 py-3 text-right text-sm text-gray-800 tabular-nums">
                                        {a.stock}
                                    </td>
                                    <td className="px-4 py-3 text-right text-sm text-gray-500 tabular-nums">
                                        {a.stock_minimo}
                                    </td>
                                    <td className="px-4 py-3 text-right text-sm text-gray-500 tabular-nums">
                                        {a.en_camino}
                                    </td>
                                    <td className="px-4 py-3">
                                        <span
                                            className={`inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ${ESTADOS[a.estado].clase}`}
                                        >
                                            {ESTADOS[a.estado].texto}
                                        </span>
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        {/* Solo visual por ahora: todavía no hay edición. */}
                                        <button
                                            type="button"
                                            disabled
                                            title="Próximamente"
                                            className="rounded-lg border border-gray-200 px-3 py-1 text-xs font-medium text-gray-400"
                                        >
                                            Editar
                                        </button>
                                    </td>
                                </tr>
                            ))}
                            {articulos.data.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={8}
                                        className="px-4 py-10 text-center text-sm text-gray-500"
                                    >
                                        No hay módulos que coincidan con los
                                        filtros.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {/* Paginación */}
                <div className="flex flex-col items-center justify-between gap-3 border-t border-gray-200 px-5 py-4 sm:flex-row md:px-6">
                    <div className="flex items-center gap-2 text-sm text-gray-500">
                        <span>Mostrar</span>
                        <select
                            value={filtros.por_pagina}
                            onChange={(e) =>
                                aplicar({ por_pagina: Number(e.target.value) })
                            }
                            className={`${inputClase} h-9`}
                        >
                            {[10, 25, 50, 100].map((n) => (
                                <option key={n} value={n}>
                                    {n}
                                </option>
                            ))}
                        </select>
                        <span>
                            {articulos.from ?? 0}–{articulos.to ?? 0} de{' '}
                            {articulos.total}
                        </span>
                    </div>

                    <div className="flex items-center gap-2">
                        <button
                            type="button"
                            disabled={current_page <= 1}
                            onClick={() => aplicar({ page: current_page - 1 })}
                            className="rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50 disabled:opacity-40"
                        >
                            Anterior
                        </button>
                        <span className="text-sm text-gray-600">
                            Página {current_page} de {last_page}
                        </span>
                        <button
                            type="button"
                            disabled={current_page >= last_page}
                            onClick={() => aplicar({ page: current_page + 1 })}
                            className="rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50 disabled:opacity-40"
                        >
                            Siguiente
                        </button>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}

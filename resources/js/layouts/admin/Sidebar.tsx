/**
 * Sidebar.tsx — Menú lateral del panel (estilo TailAdmin).
 *
 * Comportamiento:
 * - Escritorio (lg+): siempre visible. Puede estar expandido (290px)
 *   o colapsado (90px, solo iconos).
 * - Móvil: oculto fuera de la pantalla; se desliza al abrirlo desde el Header.
 *
 * El estado (abierto/colapsado) NO vive aquí: lo maneja AdminLayout y llega
 * por props. Este componente solo dibuja.
 */
import { Link, usePage } from '@inertiajs/react';
import { route } from 'ziggy-js';
import { navItems } from './navigation';

type Props = {
    collapsed: boolean; // escritorio: solo iconos
    mobileOpen: boolean; // móvil: menú visible
    onNavigate: () => void; // cierra el menú en móvil al elegir una opción
};

export default function Sidebar({ collapsed, mobileOpen, onNavigate }: Props) {
    // URL actual que conoce Inertia, por ejemplo "/dashboard/settings/profile".
    const { url } = usePage();
    const currentPath = url.split('?')[0];

    return (
        <aside
            className={[
                'fixed inset-y-0 left-0 z-50 flex flex-col border-r border-gray-200 bg-white px-5 transition-all duration-300',
                // Ancho: en móvil siempre 290px; en escritorio depende de "collapsed".
                collapsed ? 'w-[290px] lg:w-[90px]' : 'w-[290px]',
                // Posición: en móvil entra/sale; en escritorio siempre visible.
                mobileOpen ? 'translate-x-0' : '-translate-x-full',
                'lg:translate-x-0',
            ].join(' ')}
        >
            {/* Logo / nombre */}
            <div
                className={`flex items-center pt-8 pb-7 ${collapsed ? 'lg:justify-center' : ''}`}
            >
                <Link href={route('panel')} className="flex items-center gap-2">
                    <span className="bg-brand-500 flex size-8 items-center justify-center rounded-lg font-bold text-white">
                        M
                    </span>
                    <span
                        className={`text-xl font-semibold text-gray-900 ${collapsed ? 'lg:hidden' : ''}`}
                    >
                        MobilPro
                    </span>
                </Link>
            </div>

            {/* Opciones */}
            <nav className="custom-scrollbar flex-1 overflow-y-auto">
                <h2
                    className={`mb-4 text-xs text-gray-400 uppercase ${collapsed ? 'lg:hidden' : ''}`}
                >
                    Menú
                </h2>

                <ul className="flex flex-col gap-1">
                    {navItems.map((item) => {
                        const href = route(item.route);
                        const active = new URL(href).pathname === currentPath;

                        const className = `group menu-item ${active ? 'menu-item-active' : 'menu-item-inactive'} ${collapsed ? 'lg:justify-center' : ''}`;

                        const content = (
                            <>
                                <span
                                    className={
                                        active
                                            ? 'menu-item-icon-active'
                                            : 'menu-item-icon-inactive'
                                    }
                                >
                                    {item.icon}
                                </span>
                                <span className={collapsed ? 'lg:hidden' : ''}>
                                    {item.label}
                                </span>
                            </>
                        );

                        return (
                            <li key={item.route}>
                                {item.inertia ? (
                                    // Página Inertia: navegación sin recargar.
                                    <Link
                                        href={href}
                                        className={className}
                                        onClick={onNavigate}
                                        title={item.label}
                                    >
                                        {content}
                                    </Link>
                                ) : (
                                    // Página Blade: enlace HTML normal.
                                    <a
                                        href={href}
                                        className={className}
                                        title={item.label}
                                    >
                                        {content}
                                    </a>
                                )}
                            </li>
                        );
                    })}
                </ul>
            </nav>
        </aside>
    );
}

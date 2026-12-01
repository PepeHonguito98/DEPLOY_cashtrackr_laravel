/**
 * AdminLayout.tsx — Estructura general del panel administrativo.
 *
 *   ┌──────────┬──────────────────────────────┐
 *   │          │ Header                       │
 *   │ Sidebar  ├──────────────────────────────┤
 *   │          │ children (contenido página)  │
 *   └──────────┴──────────────────────────────┘
 *
 * Cada página React lo usa así:
 *
 *   <AdminLayout title="Inicio">
 *       ...contenido de la página...
 *   </AdminLayout>
 *
 * Aquí vive el único estado del layout:
 * - collapsed:  en escritorio, el sidebar muestra solo iconos.
 * - mobileOpen: en móvil, el sidebar está desplegado.
 */
import { Head } from '@inertiajs/react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import Header from './admin/Header';
import Sidebar from './admin/Sidebar';

type Props = {
    title: string;
    children: ReactNode;
};

export default function AdminLayout({ title, children }: Props) {
    const [collapsed, setCollapsed] = useState(false);
    const [mobileOpen, setMobileOpen] = useState(false);

    // El mismo botón hace cosas distintas según el tamaño de pantalla
    // (lg = 1024px, el mismo punto de corte que usa Tailwind).
    const toggleSidebar = () => {
        if (window.innerWidth >= 1024) {
            setCollapsed(!collapsed);
        } else {
            setMobileOpen(!mobileOpen);
        }
    };

    return (
        <div className="min-h-screen">
            {/* <title> del navegador. "MobilPro - " lo agrega inertia.tsx. */}
            <Head title={title} />

            <Sidebar
                collapsed={collapsed}
                mobileOpen={mobileOpen}
                onNavigate={() => setMobileOpen(false)}
            />

            {/* Fondo oscuro detrás del menú en móvil; al tocarlo se cierra. */}
            {mobileOpen && (
                <div
                    className="fixed inset-0 z-40 bg-gray-900/50 lg:hidden"
                    onClick={() => setMobileOpen(false)}
                />
            )}

            {/* Columna derecha: se corre a la derecha el ancho del sidebar. */}
            <div
                className={`transition-all duration-300 ${collapsed ? 'lg:ml-[90px]' : 'lg:ml-[290px]'}`}
            >
                <Header
                    title={title}
                    mobileOpen={mobileOpen}
                    onToggleSidebar={toggleSidebar}
                />

                <main className="mx-auto w-full max-w-screen-2xl p-4 md:p-6">
                    {children}
                </main>
            </div>
        </div>
    );
}

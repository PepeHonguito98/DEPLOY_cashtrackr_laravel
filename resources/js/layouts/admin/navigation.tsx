/**
 * navigation.tsx — Lista de opciones del menú lateral.
 *
 * Para agregar una opción al menú, se agrega un objeto a la lista.
 *
 * - label:   texto visible.
 * - route:   nombre de la ruta de Laravel (routes/web.php, ->name('...')).
 * - icon:    icono de '@/icons'.
 * - inertia: true  -> la página es React/Inertia: se navega sin recargar.
 *            false -> la página es Blade: se navega con un enlace normal
 *                     (recarga completa). Inertia no puede mostrar Blade.
 */
import type { ReactNode } from 'react';
import {
    LayoutGridIcon,
    LockIcon,
    PieChartIcon,
    UserCircleIcon,
} from '@/icons';

export type NavItem = {
    label: string;
    route: string;
    icon: ReactNode;
    inertia: boolean;
};

export const navItems: NavItem[] = [
    {
        label: 'Inicio',
        route: 'panel',
        icon: <LayoutGridIcon className="size-6" />,
        inertia: true,
    },
    {
        label: 'Presupuestos',
        route: 'dashboard',
        icon: <PieChartIcon className="size-6" />,
        inertia: false, // todavía es una vista Blade de CashTrackr
    },
    {
        label: 'Mi perfil',
        route: 'settings.profile',
        icon: <UserCircleIcon className="size-6" />,
        inertia: true,
    },
    {
        label: 'Contraseña',
        route: 'settings.password',
        icon: <LockIcon className="size-6" />,
        inertia: true,
    },
];

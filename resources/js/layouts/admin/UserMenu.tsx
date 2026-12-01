/**
 * UserMenu.tsx — Menú desplegable del usuario (arriba a la derecha).
 *
 * Muestra nombre y email, accesos a perfil/suscripción y "Cerrar sesión".
 *
 * Sobre el cierre de sesión:
 * Se usa un <form method="POST"> HTML normal hacia la ruta existente
 * 'logout.store' (LogoutController). NO se usa router.post() de Inertia porque
 * LogoutController redirige a la vista Blade del login, y Inertia no puede
 * mostrar vistas Blade. Así la autenticación queda exactamente como estaba.
 */
import { Link, usePage } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import { route } from 'ziggy-js';
import {
    ChevronDownIcon,
    DollarIcon,
    LogOutIcon,
    UserCircleIcon,
} from '@/icons';

export default function UserMenu() {
    // "user" es un dato compartido por HandleInertiaRequests::share().
    const { user } = usePage().props;
    const [open, setOpen] = useState(false);
    const menuRef = useRef<HTMLDivElement>(null);

    // Cerrar el menú al hacer clic fuera de él.
    useEffect(() => {
        if (!open) return;
        const handleClick = (event: MouseEvent) => {
            if (!menuRef.current?.contains(event.target as Node)) {
                setOpen(false);
            }
        };
        document.addEventListener('mousedown', handleClick);
        return () => document.removeEventListener('mousedown', handleClick);
    }, [open]);

    if (!user?.user.name) {
        return null; // sin sesión no hay menú de usuario
    }

    // Token CSRF que Laravel imprime en <meta name="csrf-token"> (inertia.blade.php).
    const csrfToken =
        typeof document !== 'undefined'
            ? (document
                  .querySelector('meta[name="csrf-token"]')
                  ?.getAttribute('content') ?? '')
            : '';

    const itemClass =
        'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100';

    return (
        <div className="relative" ref={menuRef}>
            <button
                type="button"
                onClick={() => setOpen(!open)}
                className="flex items-center gap-2 text-gray-700"
            >
                <span className="bg-brand-50 text-brand-500 flex size-10 items-center justify-center rounded-full font-semibold">
                    {user.user.name.charAt(0).toUpperCase()}
                </span>
                <span className="hidden text-sm font-medium sm:block">
                    {user.user.name}
                </span>
                <ChevronDownIcon
                    className={`size-5 text-gray-500 transition-transform ${open ? 'rotate-180' : ''}`}
                />
            </button>

            {open && (
                <div className="shadow-theme-lg absolute right-0 mt-3 w-64 rounded-2xl border border-gray-200 bg-white p-3">
                    <div className="border-b border-gray-200 px-3 pb-3">
                        <p className="text-sm font-medium text-gray-700">
                            {user.user.name}
                        </p>
                        <p className="text-xs text-gray-500">
                            {user.user.email}
                        </p>
                    </div>

                    <div className="flex flex-col gap-1 border-b border-gray-200 py-3">
                        <Link
                            href={route('settings.profile')}
                            className={itemClass}
                        >
                            <UserCircleIcon className="size-5 text-gray-500" />
                            Mi perfil
                        </Link>
                        {user.subscribed ? (
                            <Link
                                href={route('subscription.manage')}
                                className={itemClass}
                            >
                                <DollarIcon className="size-5 text-gray-500" />
                                Suscripción
                            </Link>
                        ) : (
                            <Link href={route('plans')} className={itemClass}>
                                <DollarIcon className="size-5 text-gray-500" />
                                Suscribirse a PRO
                            </Link>
                        )}
                    </div>

                    <form
                        method="POST"
                        action={route('logout.store')}
                        className="pt-3"
                    >
                        <input type="hidden" name="_token" value={csrfToken} />
                        <button type="submit" className={`${itemClass} w-full`}>
                            <LogOutIcon className="size-5 text-gray-500" />
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            )}
        </div>
    );
}

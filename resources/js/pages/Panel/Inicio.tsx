/**
 * Página "Inicio" del panel.
 *
 * La renderiza PanelController::index() con Inertia::render('Panel/Inicio').
 * Las props ("fecha") llegan desde ese controlador.
 */
import { usePage } from '@inertiajs/react';
import AdminLayout from '@/layouts/AdminLayout';

type Props = {
    fecha: string;
};

export default function Inicio({ fecha }: Props) {
    const { user } = usePage().props;

    return (
        <AdminLayout title="Inicio">
            <div className="rounded-2xl border border-gray-200 bg-white p-5 md:p-6">
                <h2 className="text-xl font-semibold text-gray-800">
                    Hola, {user?.user.name}
                </h2>
                <p className="mt-1 text-sm text-gray-500">{fecha}</p>
                <p className="mt-4 text-gray-600">
                    Bienvenido al panel de MobilPro. Usá el menú lateral para
                    navegar.
                </p>
            </div>
        </AdminLayout>
    );
}

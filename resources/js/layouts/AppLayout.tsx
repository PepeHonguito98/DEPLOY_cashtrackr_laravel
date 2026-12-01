import React, { useEffect } from 'react';
import { ToastContainer } from 'react-toastify';
import { usePage } from '@inertiajs/react';
import { toast } from 'react-toastify';
import AdminLayout from '@/layouts/AdminLayout';

type Props = {
    title: string;
    children: React.ReactNode;
};

/**
 * Layout heredado de CashTrackr. Lo siguen usando las páginas existentes
 * (Budgets/Show, settings, Subscription, Pro/Plans).
 *
 * Ahora envuelve su contenido en AdminLayout, así esas páginas ya se ven
 * dentro del panel nuevo sin tener que modificarlas una por una.
 * Además sigue mostrando los mensajes "flash" como notificaciones (toasts).
 */
export default function AppLayout({ title, children }: Props) {
    const { flash } = usePage().props;

    useEffect(() => {
        if (flash.success) {
            toast.success(flash.success);
        }
        if (flash.error) {
            toast.error(flash.error);
        }
    }, [flash]);

    return (
        <AdminLayout title={title}>
            {children}

            <ToastContainer />
        </AdminLayout>
    );
}

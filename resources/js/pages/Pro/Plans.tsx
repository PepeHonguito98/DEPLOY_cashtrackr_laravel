import PricingTable from "@/components/PricingTable";
import { Head } from "@inertiajs/react";

export default function Plans() {
    return (
        <>
            <Head title="Planes PRO" />
            <main className="mt-5">
                <PricingTable />
            </main>
        </>
    );
}

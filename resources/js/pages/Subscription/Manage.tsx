import SubscriptionCancellation from "@/components/subcriptions/SubscriptionCancelation";
import SubscriptionResume from "@/components/subcriptions/SubscriptionResume";
import { Subscription } from "@/types/subscription";
import SubscriptionDowngrade from "@/components/subcriptions/SubscriptionDowngrade";
import SubscriptionUpgrade from "@/components/subcriptions/SubscriptionUpgrade";
import AppLayout from "@/layouts/AppLayout";
import SubscriptionStatus from "@/components/subcriptions/SubscriptionStatus";

type Props = {
    subscription: Subscription;
};

const statusColors = {
    green: "bg-green-50 text-green-600 border-green-200",
    yellow: "bg-yellow-50 text-yellow-600 border-yellow-200",
    orange: "bg-orange-50 text-orange-600 border-orange-200",
    red: "bg-red-50 text-red-600 border-red-200",
    gray: "bg-gray-50 text-gray-700 border-gray-200",
};

export default function Manage({ subscription }: Props) {
    const title = "Administra tu subscripcion";

    const isYearly = subscription.plan === "yearly";
    console.log("SUBSCRIPTION:", subscription, "isYearly:", isYearly);

    return (
        <AppLayout title={title}>
            <main className="max-w-3xl mx-auto py-12 px-4">
                <h1 className="text-3xl font-black mb-2">{title}</h1>
                <p className="text-gray-500 mb-8">
                    Cambia tu plan, Cancela o Reactiva tu subscripcion
                </p>

                <SubscriptionStatus
                    isYearly={isYearly}
                    price={subscription.price}
                    status_label={subscription.status_label}
                    color={statusColors[subscription.status_label.color]}
                />

                {subscription.on_grace_period ? (
                    <SubscriptionResume ends_at={subscription.ends_at} />
                ) : (
                    <>
                        {isYearly ? (
                            <SubscriptionDowngrade
                                next_billing_date={
                                    subscription.next_billing_date
                                }
                                ends_at={subscription.ends_at}
                            />
                        ) : (
                            <SubscriptionUpgrade />
                        )}

                        <SubscriptionCancellation
                            next_billing_date={subscription.next_billing_date}
                        />
                    </>
                )}
            </main>
        </AppLayout>
    );
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class SubscriptionCheckoutController extends Controller
{
    public function store(Request $request, string $plan)
    {
        // Aquí puedes manejar la lógica de suscripción para el plan especificado
        $prices = [
            'monthly' => config('services.stripe.price_ai_monthly'),
            'yearly' => config('services.stripe.price_ai_yearly'),
        ];
        
        abort_unless(isset($prices[$plan]), 404, 'Plan de suscripción no encontrado.');

        $checkout = $request->user()
                            ->newSubscription('default', $prices[$plan])
                            ->trialDays(7)
                            ->checkout([
                                'success_url' => route('billing.success'),
                                'cancel_url' => route('billing.cancel'),
                            ]);

        return Inertia::location($checkout->url);
    }
}

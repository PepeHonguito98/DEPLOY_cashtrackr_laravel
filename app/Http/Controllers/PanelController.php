<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Página de inicio del panel administrativo.
 *
 * Por ahora no carga datos de negocio: solo demuestra el recorrido
 * Ruta → Controlador → Inertia::render() → Página React → AdminLayout.
 */
#[Middleware('auth')]
#[Middleware('verified')]
class PanelController extends Controller
{
    public function index(): Response
    {
        // Busca resources/js/pages/Panel/Inicio.tsx y le pasa estas props.
        return Inertia::render('Panel/Inicio', [
            // Ej.: "Martes 1 de diciembre de 2026"
            'fecha' => Str::ucfirst(now()->translatedFormat('l j \d\e F \d\e Y')),
        ]);
    }
}

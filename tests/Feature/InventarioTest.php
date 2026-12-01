<?php

use App\Models\ArticuloInventario;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function articulo(array $datos): ArticuloInventario
{
    return ArticuloInventario::create(array_merge([
        'marca' => 'Samsung', 'modelo' => 'A10', 'precio_venta' => 1000,
        'stock' => 5, 'stock_minimo' => 2, 'en_camino' => 0, 'activo' => true,
    ], $datos));
}

test('invitado es redirigido al login', function () {
    $this->get('/panel/inventario')->assertRedirect(route('login'));
});

test('muestra artículos reales con su estado de stock', function () {
    articulo(['modelo' => 'A10', 'stock' => 0]);
    articulo(['modelo' => 'A20', 'stock' => 2]);
    articulo(['modelo' => 'A30', 'stock' => 9]);

    $this->actingAs(User::factory()->create())
        ->get('/panel/inventario?orden=modelo')
        ->assertInertia(fn (Assert $page) => $page
            ->component('Inventario/Index')
            ->where('articulos.total', 3)
            ->where('articulos.data.0.estado', 'sin_stock')
            ->where('articulos.data.1.estado', 'bajo')
            ->where('articulos.data.2.estado', 'disponible'));
});

test('filtra por búsqueda, marca y estado', function () {
    articulo(['marca' => 'Samsung', 'modelo' => 'A10', 'stock' => 0]);
    articulo(['marca' => 'Motorola', 'modelo' => 'G8', 'stock' => 9]);

    $user = User::factory()->create();

    $this->actingAs($user)->get('/panel/inventario?buscar=g8')
        ->assertInertia(fn (Assert $p) => $p->where('articulos.total', 1)->where('articulos.data.0.modelo', 'G8'));

    $this->actingAs($user)->get('/panel/inventario?marca=Samsung')
        ->assertInertia(fn (Assert $p) => $p->where('articulos.total', 1)->where('articulos.data.0.marca', 'Samsung'));

    $this->actingAs($user)->get('/panel/inventario?estado=sin_stock')
        ->assertInertia(fn (Assert $p) => $p->where('articulos.total', 1)->where('articulos.data.0.modelo', 'A10'));
});

<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('Un visitante sin sesión es enviado al login', function () {
    $this->get(route('panel'))->assertRedirect(route('login'));
});

test('Un usuario con email sin verificar es enviado a verificar', function () {
    $user = User::factory()->create(['email_verified_at' => null]);

    $this->actingAs($user)->get(route('panel'))
        ->assertRedirect(route('verification.notice'));
});

test('Un usuario verificado ve la página Inicio del panel', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);

    $this->actingAs($user)->get(route('panel'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Panel/Inicio')
            ->has('fecha')
            ->where('user.user.name', $user->name)
        );
});

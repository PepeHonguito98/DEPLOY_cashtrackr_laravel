<?php

use App\Models\User;
use App\Models\Budget;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Permite al dueño ver el formulario de edición de presupuesto', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'name' => 'Presupuesto de prueba',
        'amount' => 1000,
        'type' => 'general'
    ]);

    $response = $this->actingAs($user)->get(route('budgets.edit', $budget));
    $response->assertStatus(200);
    $response->assertSee('Presupuesto de prueba');

});

test('No permite a los invitados ver el formulario de edición de presupuesto', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create();

    $response = $this->get(route('budgets.edit', $budget));
    $response->assertRedirect(route('login'));

});

test('No permite a otros usuarios ver el formulario de edición de presupuesto', function () {
    $owner = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $otherUser = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($owner)->create();

    $response = $this->actingAs($otherUser)->get(route('budgets.edit', $budget));
    $response->assertStatus(403);
});
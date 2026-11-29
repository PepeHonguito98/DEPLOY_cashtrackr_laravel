<?php

use App\Models\User;
use App\Models\Budget;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Permite al dueño actualizar un presupuesto', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'name' => 'Presupuesto de prueba',
        'amount' => 1000,
        'type' => 'general'
    ]);

    $response = $this->actingAs($user)->put(route('budgets.update', $budget), [
        'name' => 'Presupuesto actualizado',
        'amount' => 2000,
        'type' => 'goal'
    ]);

    $response->assertRedirect(route('budgets.show', $budget));
    $response->assertSessionHas('success', 'Presupuesto actualizado correctamente');
    
    $this->assertDatabaseHas('budgets', [
        'id' => $budget->id,
        'name' => 'Presupuesto actualizado',
        'amount' => 2000,
        'type' => 'goal'
    ]);
});

test('Valida los campos requeridos al actualizar un presupuesto', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->from(route('budgets.edit', $budget))
        ->put(route('budgets.update', $budget), [
            'name' => '',
            'amount' => '',
            'type' => ''
    ]);

    $response->assertRedirect(route('budgets.edit', $budget));
    $response->assertSessionHasErrors(['name', 'amount', 'type']);

    $this->assertDatabaseHas('budgets', [
        'id' => $budget->id,
        'name' => $budget->name,
        'amount' => $budget->amount,
        'type' => $budget->type
    ]);
    $this->assertDatabaseCount('budgets', 1);


});

test('Valida que el monto sea mayor a cero al actualizar un presupuesto', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->from(route('budgets.edit', $budget))
        ->put(route('budgets.update', $budget), [
            'name' => 'Presupuesto con monto inválido',
            'amount' => 0,
            'type' => 'general'
        ]);

    $response->assertRedirect(route('budgets.edit', $budget));
    $response->assertSessionHasErrors(['amount']);

    $this->assertDatabaseHas('budgets', [
        'id' => $budget->id,
        'name' => $budget->name,
        'amount' => $budget->amount,
        'type' => $budget->type
    ]);
    $this->assertDatabaseCount('budgets', 1);


});

test('Valida que el tipo sea válido al actualizar un presupuesto', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->from(route('budgets.edit', $budget))
        ->put(route('budgets.update', $budget), [
            'name' => 'Presupuesto con tipo inválido',
            'amount' => 1000,
            'type' => 'invalid'
        ]);

    $response->assertRedirect(route('budgets.edit', $budget));
    $response->assertSessionHasErrors(['type']);

    $this->assertDatabaseHas('budgets', [
        'id' => $budget->id,
        'name' => $budget->name,
        'amount' => $budget->amount,
        'type' => $budget->type
    ]);
    $this->assertDatabaseCount('budgets', 1);   

});

test('No permite a los invitados actualizar presupuestos', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create();

    $response = $this->put(route('budgets.update', $budget), [
        'name' => 'Intento de actualización por invitado',
        'amount' => 1000,
        'type' => 'general'
    ]);

    $response->assertRedirect(route('login'));
    $this->assertDatabaseHas('budgets', [
        'id' => $budget->id,
        'name' => $budget->name,
        'amount' => $budget->amount,
        'type' => $budget->type
    ]);
    $this->assertDatabaseCount('budgets', 1);

});

test('No permite a otros usuarios actualizar presupuestos', function () {
    $owner = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $otherUser = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($owner)->create();

    $response = $this->actingAs($otherUser)
        ->from(route('budgets.edit', $budget))
        ->put(route('budgets.update', $budget), [
            'name' => 'Intento de actualización por otro usuario',
            'amount' => 1000,
            'type' => 'general'
        ]);

    
    $response->assertStatus(403);

    $this->assertDatabaseHas('budgets', [
        'id' => $budget->id,
        'name' => $budget->name,
        'amount' => $budget->amount,
        'type' => $budget->type
    ]);
    $this->assertDatabaseCount('budgets', 1);
});
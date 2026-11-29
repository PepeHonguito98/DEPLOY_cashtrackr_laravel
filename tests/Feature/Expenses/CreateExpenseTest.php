<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

use App\Models\User;
use App\Models\Budget;


it('Permite al usuario crear un gasto en un presupuesto general', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $response = $this->actingAs($user)->post(route('expenses.store', $budget), [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'category' => 'other',
    ]);


    $response->assertRedirect(route('budgets.show', $budget));
    $response->assertSessionHas('success', 'Gasto agregado correctamente');

    $this->assertDatabaseHas('expenses', [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'category' => 'other',
        'budget_id' => $budget->id,
    ]);
});


it('Permite al usuario crear un gasto en un presupuesto con objetivo sin categoría', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'goal',
    ]);

    $response = $this->actingAs($user)->post(route('expenses.store', $budget), [
        'name' => 'Gasto de prueba',
        'amount' => 100,
    ]);

    $response->assertRedirect(route('budgets.show', $budget));
    $response->assertSessionHas('success', 'Gasto agregado correctamente');

    $this->assertDatabaseHas('expenses', [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'budget_id' => $budget->id,
    ]);


});

it('No permite a los invitados crear gastos', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $response = $this->post(route('expenses.store', $budget), [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'category' => 'other',
    ]);

    $response->assertRedirect(route('login'));
    $this->assertDatabaseMissing('expenses', [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'budget_id' => $budget->id,
    ]);


});

it('No permite a los usuarios no verificados crear gastos', function () {
    $user = User::factory()->create([
        'email_verified_at' => null,
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $response = $this->actingAs($user)->post(route('expenses.store', $budget), [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'category' => 'other',
    ]);

    $response->assertRedirect(route('verification.notice'));
    $this->assertDatabaseMissing('expenses', [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'budget_id' => $budget->id,
    ]);


});

it('No permite a otros usuarios crear gastos en el presupuesto de otra persona', function () {
    $owner = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $otherUser = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($owner)->create([
        'type' => 'general',
    ]);

    $response = $this->actingAs($otherUser)->post(route('expenses.store', $budget), [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'category' => 'other',
    ]);

    $response->assertForbidden();
    $this->assertDatabaseMissing('expenses', [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'budget_id' => $budget->id,
    ]);
});

it('Valida los campos obligatorios al crear un gasto en un presupuesto general', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $response = $this->actingAs($user)->from(route('budgets.show', $budget))->post(route('expenses.store', $budget), [
        'name' => '',
        'amount' => '',
        'category' => '',
    ]);

    $response->assertRedirect(route('budgets.show', $budget));
    $response->assertSessionHasErrors(['name', 'amount', 'category']);
    
 
});

it('Valida que la categoría debe ser válida para un presupuesto general', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $response = $this->actingAs($user)->from(route('budgets.show', $budget))->post(route('expenses.store', $budget), [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'category' => 'invalid-category',
    ]);

    $response->assertRedirect(route('budgets.show', $budget));
    $response->assertSessionHasErrors(['category']);
});

it('No requiere categoría para un presupuesto con objetivo', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'goal',
    ]);

    $response = $this->actingAs($user)->post(route('expenses.store', $budget), [
        'name' => 'Gasto de prueba',
        'amount' => 100,
    ]);

    $response->assertRedirect(route('budgets.show', $budget));
    $this->assertDatabaseHas('expenses', [
        'name' => 'Gasto de prueba',
        'amount' => 100,
        'budget_id' => $budget->id,
    ]);
    $response->assertSessionDoesntHaveErrors(['category']);
});

<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

use App\Models\User;
use App\Models\Budget;
use App\Models\Expense;

it('Permite al propietario del gasto actualizar un gasto', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $expense = Expense::factory()->for($budget)->create([
        'name' => 'Supermercado',
        'amount' => 500,
        'category' => 'food',
    ]);

    $response = $this->actingAs($user)->put(route('expenses.update', [$budget, $expense]), [
        'name' => 'Supermercado actualizado',
        'amount' => 600,
        'category' => 'food',
    ]);

    $response->assertRedirect(route('budgets.show', $budget));
    $response->assertSessionHas('success', 'Gasto actualizado correctamente');
    $this->assertDatabaseHas('expenses', [
        'id' => $expense->id,
        'name' => 'Supermercado actualizado',
        'amount' => 600,
        'budget_id' => $budget->id,
    ]);

});

it('No permite a los invitados actualizar gastos', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $expense = Expense::factory()->for($budget)->create([
        'name' => 'Supermercado',
        'amount' => 500,
        'category' => 'food',
    ]);

    $response = $this->put(route('expenses.update', [$budget, $expense]), [
        'name' => 'Supermercado actualizado',
        'amount' => 600,
        'category' => 'food',
    ]);

    $response->assertRedirect(route('login'));
    $this->assertDatabaseMissing('expenses', [
        'id' => $expense->id,
        'name' => 'Supermercado actualizado',
        'amount' => 600,
        'budget_id' => $budget->id,
    ]);


});

it('No permite a los usuarios no verificados actualizar gastos', function () {
    $user = User::factory()->create([
        'email_verified_at' => null,
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $expense = Expense::factory()->for($budget)->create([
        'name' => 'Supermercado',
        'amount' => 500,
        'category' => 'food',
    ]);

    $response = $this->actingAs($user)->put(route('expenses.update', [$budget, $expense]), [
        'name' => 'Supermercado actualizado',
        'amount' => 600,
        'category' => 'food',
    ]);

    $response->assertRedirect(route('verification.notice'));
    $this->assertDatabaseMissing('expenses', [
        'id' => $expense->id,
        'name' => 'Supermercado actualizado',
        'amount' => 600,
        'budget_id' => $budget->id,
    ]);
});

it('No permite a otros usuarios actualizar gastos que no les pertenecen', function () {
    $owner = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $otherUser = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($owner)->create([
        'type' => 'general',
    ]);

    $expense = Expense::factory()->for($budget)->create([
        'name' => 'Supermercado',
        'amount' => 500,
        'category' => 'food',
    ]);

    $response = $this->actingAs($otherUser)->put(route('expenses.update', [$budget, $expense]), [
        'name' => 'Supermercado actualizado',
        'amount' => 600,
        'category' => 'food',
    ]);

    $response->assertForbidden();
    $this->assertDatabaseMissing('expenses', [
        'id' => $expense->id,
        'name' => 'Supermercado actualizado',
        'amount' => 600,
        'budget_id' => $budget->id,
    ]);

});

it('Valida los campos obligatorios al actualizar un gasto en un presupuesto general', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $expense = Expense::factory()->for($budget)->create([
        'name' => 'Supermercado',
        'amount' => 500,
        'category' => 'food',
    ]);

    $response = $this->actingAs($user)->from(route('budgets.show', $budget))->put(route('expenses.update', [$budget, $expense]), [
        'name' => '',
        'amount' => '',
        'category' => '',
    ]);

    $response->assertRedirect(route('budgets.show', $budget));
    $response->assertSessionHasErrors(['name', 'amount', 'category']);


});
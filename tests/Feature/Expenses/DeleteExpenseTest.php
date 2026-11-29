<?php

use App\Models\Budget;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('Permite al propietario del gasto eliminar un gasto', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $expense = Expense::factory()->for($budget)->create([
        'name' => 'Supermercado',
    ]);

    $response = $this->actingAs($user)->delete(route('expenses.destroy', [$budget, $expense]));
    $response->assertRedirect(route('budgets.show', $budget));
    $this->assertSoftDeleted('expenses', [
        'id' => $expense->id,
    ]);


});

it('No permite a los invitados eliminar gastos', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $expense = Expense::factory()->for($budget)->create();

    $response = $this->delete(route('expenses.destroy', [$budget, $expense]));
    $response->assertRedirect(route('login'));
    $this->assertDatabaseHas('expenses', [
        'id' => $expense->id,
    ]);
});

it('No permite a los usuarios no verificados eliminar gastos', function () {
    $user = User::factory()->create([
        'email_verified_at' => null,
    ]);

    $budget = Budget::factory()->for($user)->create([
        'type' => 'general',
    ]);

    $expense = Expense::factory()->for($budget)->create();

    $response = $this->actingAs($user)->delete(route('expenses.destroy', [$budget, $expense]));
    $response->assertRedirect(route('verification.notice'));
    $this->assertDatabaseHas('expenses', [
        'id' => $expense->id,
    ]);
});

it('No permite a otros usuarios eliminar gastos que no les pertenecen', function () {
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
    ]);

    $response = $this->actingAs($otherUser)->delete(route('expenses.destroy', [$budget, $expense]));
    $response->assertForbidden();
    $this->assertDatabaseHas('expenses', [
        'id' => $expense->id,
    ]);

});
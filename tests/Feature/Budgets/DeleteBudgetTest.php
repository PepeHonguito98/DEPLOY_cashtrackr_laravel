<?php

use App\Models\User;
use App\Models\Budget;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Permite al propietario eliminar un presupuesto suyo', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->delete(route('budgets.destroy', $budget));

    $response->assertRedirect(route('dashboard'));
    $response->assertSessionHas('success', 'Presupuesto eliminado correctamente');

    $this->assertSoftDeleted('budgets', [
        'id' => $budget->id,
    ]);

    $this->assertDatabaseCount('budgets', 1);
});


test('No permite a los invitados eliminar presupuestos', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($user)->create();

    $response = $this->delete(route('budgets.destroy', $budget));

    $response->assertRedirect(route('login'));
    $this->assertDatabaseHas('budgets', [
        'id' => $budget->id,
    ]);
    $this->assertDatabaseCount('budgets', 1);

});

test('No permite a los usuarios no verificados eliminar presupuestos', function () {
    $user = User::factory()->create([
        'email_verified_at' => null,
    ]);

    $budget = Budget::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->delete(route('budgets.destroy', $budget));

    $response->assertRedirect(route('verification.notice'));
    $this->assertDatabaseHas('budgets', [
        'id' => $budget->id,
    ]);
    $this->assertDatabaseCount('budgets', 1);
});

test('No permite a otros usuarios eliminar presupuestos', function () {
    $owner = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $otherUser = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $budget = Budget::factory()->for($owner)->create();

    $response = $this->actingAs($otherUser)
        ->delete(route('budgets.destroy', $budget));

    $response->assertStatus(403);
    $this->assertDatabaseHas('budgets', [
        'id' => $budget->id,
    ]);
    $this->assertDatabaseCount('budgets', 1);



});
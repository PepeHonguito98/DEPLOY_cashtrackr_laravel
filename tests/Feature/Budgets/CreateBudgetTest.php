<?php
use App\Models\User;
use App\Models\Budget;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Verifica que el formulario muestra las alertas de error ante datos inválidos', function () {
    
    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);
    $response = $this->actingAs($user)
        ->from(route('budgets.create'))
        ->post(route('budgets.store'), [
            'name' => '',
            'amount' => '',
            'type' => ''
        ]);

    $response->assertRedirect(route('budgets.create'));

    $response->assertSessionHasErrors(['name', 'amount', 'type']); 

});

test('Verifica que el usuario está autenticado antes de crear un presupuesto', function () {
    
    $response = $this->post(route('budgets.store'), [
        'name' => 'Presupuesto de prueba',
        'amount' => 1000,
        'type' => 'general'
    ]);

    $response->assertRedirect(route('login'));
});

test('Verifica que el presupuesto creado se asigna al usuario que lo creo', function () {
    
    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);

    $response = $this->actingAs($user)
        ->post(route('budgets.store'), [
            'name' => 'Presupuesto de prueba',
            'amount' => 1000,
            'type' => 'general'
        ]);

    $this->assertDatabaseHas('budgets', [
        'user_id' => $user->id,
        'name' => 'Presupuesto de prueba',
        'amount' => 1000,
        'type' => 'general'
    ]);

    $budget = Budget::first();
    expect($budget->user_id)->toBe($user->id);
}); 

test('Crea un presupuesto y redirege al usuario con un mensaje de éxito', function () {
    
    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);

    $response = $this->actingAs($user)
        ->post(route('budgets.store'), [
            'name' => 'Presupuesto de prueba',
            'amount' => 1000,
            'type' => 'general'
        ]);

    $response->assertRedirect(route('budgets.show', Budget::first()->id));
    $response->assertSessionHas('success', 'Presupuesto creado correctamente');
});

test('Verifica que el amount sea mayor a 0', function () {
    
    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);

    $response = $this->actingAs($user)
        ->from(route('budgets.create'))
        ->post(route('budgets.store'), [
            'name' => 'Presupuesto de prueba',
            'amount' => 0,
            'type' => 'general'
        ]);

    $response->assertRedirect(route('budgets.create'));
    $response->assertSessionHasErrors(['amount']);
});

test('Verifica que el type sea válido', function () {
    
    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);

    $response = $this->actingAs($user)
        ->from(route('budgets.create'))
        ->post(route('budgets.store'), [
            'name' => 'Presupuesto de prueba',
            'amount' => 1000,
            'type' => 'invalido'
        ]);

    $response->assertRedirect(route('budgets.create'));
    $response->assertSessionHasErrors(['type']);
});
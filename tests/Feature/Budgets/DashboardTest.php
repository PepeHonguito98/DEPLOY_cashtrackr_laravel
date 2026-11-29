<?php

use App\Models\User;
use App\Models\Budget;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Test para verificar que se muestra el mensaje cuando no hay presupuestos
test('Muestra que no hay presupuestos, cuando el usuario no tiene ninguno', function () {
    $user = User::factory()->create([
        'email_verified_at' => now()
        
    ]);
    $response = $this->actingAs($user)->get('/dashboard/dashboard');
    $response->assertStatus(200);
    $response->assertSee('No hay presupuestos.');
    $response->assertSee('Comienza creando uno.');
});

// Muestra los presupupestos al usuario que corresponde
test('Oculta entre usuarios los presupuestos que no les pertenecen', function () {
    
    // Creamos los usuarios
    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);

    $otherUser = User::factory()->create([
        'email_verified_at' => now()
    ]);


    $budget = Budget::factory()->create([
        'user_id' => $user->id
    ]);

    $otherBudget = Budget::factory()->create([
        'user_id' => $otherUser->id
    ]);


    $response = $this->actingAs($user)->get('/dashboard/dashboard');
    $response->assertStatus(200);

    $response->assertSee($budget->name);
    $response->assertSee($budget->amount);
    $response->assertDontSee($otherBudget->name);
    $response->assertDontSee($otherBudget->amount);
});

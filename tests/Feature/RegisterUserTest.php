<?php

use App\Models\User;
use App\Notifications\VerifyEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);


test('Shows the registration screen', function () {
    $response = $this->get(route('register'));

    $response->assertStatus(200);

    $response->assertSee('Registrarse');
    $response->assertSeeInOrder(['Nombre', 'Email', 'Password', 'Repetir Password']);
});

test('Registers a new user unverified and dispatches the registered event', function () {

    Event::fake();

    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Elu@2024',
        'password_confirmation' => 'Elu@2024',
    ]);

    $response->assertRedirect(route('verification.notice'));

    $user = User::where('email', 'test@example.com')->first();

    expect($user)->not()->toBeNull();
    expect($user->name)->toBe('Test User');
    expect($user->email)->toBe('test@example.com');
    expect($user->hasVerifiedEmail())->toBeFalse();

    Event::assertDispatched(Registered::class);
});

test('Should validate required fields when the request body is empty', function () {

    $response = $this->post(route('register.store'), []);

    $response->assertSessionHasErrors(['name', 'email', 'password']);
});

test('Prevents duplicate email addresses', function () {

    User::factory()->create([
        'email' => 'test@example.com',
    ]);

    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Elu@2024',
        'password_confirmation' => 'Elu@2024',
    ]);

    $response->assertSessionHasErrors(['email']);
});

test('Sends the email verification notification after registration', function () {

    Notification::fake();

    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Elu@2024',
        'password_confirmation' => 'Elu@2024',
    ]);

    $user = User::where('email', 'test@example.com')->first();

    expect($user)->not()->toBeNull();

    Notification::assertSentTo($user, VerifyEmail::class);
});

test('Verifies the user email from a signed verification link', function () {

    $user = User::factory()->unverified()->create();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]
    );

    $response = $this->actingAs($user)->get($verificationUrl);

    $response->assertRedirect(route('dashboard'));

    $user->refresh();
    expect($user->hasVerifiedEmail())->toBeTrue();
});

test('Does not allow an unverified user to access the dashboard', function () {

    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('verification.notice'));
});

test('Allow a verified user to enter the Dashboard', function () {

    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertStatus(200);
});
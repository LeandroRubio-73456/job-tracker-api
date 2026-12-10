<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('users can register and receive a Sanctum token', function (): void {
    $response = $this->postJson('/api/register', [
        'name' => 'Leandro Rubio',
        'email' => 'leandro@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.name', 'Leandro Rubio')
        ->assertJsonPath('data.email', 'leandro@example.com')
        ->assertJsonStructure(['data' => ['id', 'name', 'email'], 'token']);

    $user = User::query()->where('email', 'leandro@example.com')->firstOrFail();

    expect($response->json('token'))->toBeString()->not->toBeEmpty()
        ->and(Hash::check('password123', $user->password))->toBeTrue()
        ->and($response->json())->not->toHaveKey('password');

    $this->assertDatabaseHas('personal_access_tokens', [
        'tokenable_id' => $user->id,
        'name' => 'job-tracker-web',
    ]);
});

test('registration validates required fields and matching passwords', function (): void {
    $response = $this->postJson('/api/register', [
        'name' => '',
        'email' => 'not-an-email',
        'password' => 'short',
        'password_confirmation' => 'different',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});

test('registration rejects duplicate email addresses', function (): void {
    User::factory()->create(['email' => 'demo@example.com']);

    $this->postJson('/api/register', [
        'name' => 'Usuario Demo',
        'email' => 'demo@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

test('users can log in with valid credentials', function (): void {
    $user = User::factory()->create([
        'email' => 'demo@example.com',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'demo@example.com',
        'password' => 'password123',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.id', $user->id)
        ->assertJsonPath('data.email', 'demo@example.com')
        ->assertJsonStructure(['token']);

    expect($response->json('token'))->toBeString()->not->toBeEmpty();
});

test('users cannot log in with invalid credentials', function (): void {
    User::factory()->create([
        'email' => 'demo@example.com',
        'password' => 'password123',
    ]);

    $this->postJson('/api/login', [
        'email' => 'demo@example.com',
        'password' => 'wrong-password',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    $this->postJson('/api/login', [
        'email' => 'missing@example.com',
        'password' => 'password123',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

test('login validates credentials format', function (): void {
    $this->postJson('/api/login', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'password']);

    $this->postJson('/api/login', [
        'email' => 'not-an-email',
        'password' => 'password123',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

test('authenticated users can retrieve their profile', function (): void {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/me')
        ->assertOk()
        ->assertJsonPath('data.id', $user->id)
        ->assertJsonPath('data.email', $user->email);
});

test('profile requires authentication', function (): void {
    $this->getJson('/api/me')->assertUnauthorized();
});

test('logout revokes the current access token', function (): void {
    $user = User::factory()->create();
    $accessToken = $user->createToken('test');
    $tokenId = $accessToken->accessToken->id;

    $this->withToken($accessToken->plainTextToken)
        ->postJson('/api/logout')
        ->assertNoContent();

    $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
});

test('logout requires authentication', function (): void {
    $this->postJson('/api/logout')->assertUnauthorized();
});

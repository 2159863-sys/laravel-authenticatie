<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

test('a user can register and gets a token', function () {
    $this->postJson('/api/register', [
        'name' => 'Student',
        'email' => 'student@example.com',
        'password' => 'password123',
        'c_password' => 'password123',
    ])->assertCreated()->assertJsonStructure(['success', 'data' => ['token', 'name'], 'message']);

    $this->assertDatabaseHas('users', ['email' => 'student@example.com']);
});

test('registering with invalid data fails', function () {
    $this->postJson('/api/register', ['name' => 'Student', 'password' => 'password123', 'c_password' => 'other'])
        ->assertUnprocessable()
        ->assertJsonStructure(['data' => ['email', 'c_password']]);
});

test('a wrong password is rejected', function () {
    User::factory()->create(['email' => 'student@example.com', 'password' => 'password123']);

    $this->postJson('/api/login', ['email' => 'student@example.com', 'password' => 'wrong'])
        ->assertUnauthorized();
});

test('products need a token', function () {
    $this->get('/api/products')->assertUnauthorized();
});

test('a token from login gives access until logout', function () {
    User::factory()->create(['email' => 'student@example.com', 'password' => 'password123']);

    $token = $this->postJson('/api/login', ['email' => 'student@example.com', 'password' => 'password123'])
        ->assertOk()->json('data.token');

    $this->withToken($token)->getJson('/api/products')->assertOk();
    $this->withToken($token)->postJson('/api/logout')->assertOk();

    $this->app['auth']->forgetGuards();
    $this->withToken($token)->getJson('/api/products')->assertUnauthorized();
});

test('products can be created, shown, updated and deleted', function () {
    Sanctum::actingAs(User::factory()->create());

    $id = $this->postJson('/api/products', ['name' => 'Laptop', 'detail' => '16 GB'])
        ->assertCreated()->json('data.id');

    $this->getJson('/api/products')->assertOk()->assertJsonCount(1, 'data');
    $this->getJson("/api/products/$id")->assertOk()->assertJsonPath('data.name', 'Laptop');
    $this->putJson("/api/products/$id", ['name' => 'Laptop Pro', 'detail' => '32 GB'])
        ->assertOk()->assertJsonPath('data.name', 'Laptop Pro');
    $this->deleteJson("/api/products/$id")->assertOk();

    expect(Product::count())->toBe(0);
    $this->getJson("/api/products/$id")->assertNotFound();
});

test('a product needs a name and detail', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/products', [])
        ->assertUnprocessable()
        ->assertJsonStructure(['data' => ['name', 'detail']]);
});

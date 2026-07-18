<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;

uses(RefreshDatabase::class);

test('panel requires a valid token', function () {
    $response = $this->get(route('db.migrate-seed.panel'));
    $response->assertStatus(200);
    $response->assertSee('Security Authorization Required');

    $response = $this->get(route('db.migrate-seed.panel', ['token' => 'invalid-token']));
    $response->assertStatus(200);
    $response->assertSee('Security Authorization Required');
    $response->assertSee('Invalid token provided');
});

test('panel displays admin specs when correct token is provided', function () {
    Config::set('app.migration_key', 'test-secret-key-999');

    $response = $this->get(route('db.migrate-seed.panel', ['token' => 'test-secret-key-999']));
    $response->assertStatus(200);
    $response->assertSee('Database Driver');
    $response->assertSee('Execute Migration and Seeding');
    $response->assertDontSee('Security Authorization Required');
});

test('post action is blocked with invalid token', function () {
    Config::set('app.migration_key', 'test-secret-key-999');

    $response = $this->post(route('db.migrate-seed.run'), ['token' => 'wrong-token']);
    $response->assertRedirect(route('db.migrate-seed.panel'));
    $response->assertSessionHas('message', 'Unauthorized: Invalid token.');
});

test('post action runs migration and redirects with success', function () {
    Config::set('app.migration_key', 'test-secret-key-999');

    $response = $this->post(route('db.migrate-seed.run'), ['token' => 'test-secret-key-999']);
    $response->assertRedirect(route('db.migrate-seed.panel', ['token' => 'test-secret-key-999']));
    $response->assertSessionHas('status', 'success');
    $response->assertSessionHas('output');
});

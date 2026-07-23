<?php

use Illuminate\Support\Facades\Artisan;

test('it renders optimize clear panel', function () {
    $response = $this->get(route('optimize.clear.panel'));

    $response->assertStatus(200);
});

test('it prevents unauthorized optimize clear execution', function () {
    $response = $this->post(route('optimize.clear.run'), [
        'token' => 'invalid-token',
    ]);

    $response->assertRedirect(route('optimize.clear.panel'))
        ->assertSessionHas('error', 'unauthorized');
});

test('it executes optimize:clear and filament:optimize-clear when token is valid', function () {
    Artisan::shouldReceive('call')
        ->once()
        ->with('optimize:clear')
        ->andReturn(0);

    Artisan::shouldReceive('call')
        ->once()
        ->with('filament:optimize-clear')
        ->andReturn(0);

    Artisan::shouldReceive('output')
        ->twice()
        ->andReturn('Caches cleared!');

    $response = $this->post(route('optimize.clear.run'), [
        'token' => config('app.migration_key'),
    ]);

    $response->assertRedirect(route('optimize.clear.panel', ['token' => config('app.migration_key')]))
        ->assertSessionHas('status', 'success');
});

test('it resolves subcommands during real execution via http request', function () {
    $response = $this->post(route('optimize.clear.run'), [
        'token' => config('app.migration_key'),
    ]);

    $response->assertRedirect(route('optimize.clear.panel', ['token' => config('app.migration_key')]))
        ->assertSessionHas('status', 'success');
});

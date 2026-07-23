<?php

test('it renders storage permission panel', function () {
    $response = $this->get(route('storage.permission.panel'));

    $response->assertStatus(200);
});

test('it prevents unauthorized storage permission execution', function () {
    $response = $this->post(route('storage.permission.run'), [
        'token' => 'invalid-token',
    ]);

    $response->assertRedirect(route('storage.permission.panel'))
        ->assertSessionHas('error', 'unauthorized');
});

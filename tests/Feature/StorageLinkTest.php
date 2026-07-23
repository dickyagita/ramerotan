<?php

test('it renders storage link panel', function () {
    $response = $this->get(route('storage.link.panel'));

    $response->assertStatus(200);
});

test('it prevents unauthorized storage link execution', function () {
    $response = $this->post(route('storage.link.run'), [
        'token' => 'invalid-token',
    ]);

    $response->assertRedirect(route('storage.link.panel'))
        ->assertSessionHas('error', 'unauthorized');
});



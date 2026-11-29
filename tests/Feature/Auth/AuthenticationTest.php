<?php

use Tests\Support\EsquemaAuth;

test('login screen can be rendered', function () {
    $this->get('/login')->assertOk();
});

test('users can authenticate using the login screen', function () {
    $user = EsquemaAuth::usuario();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => EsquemaAuth::PASSWORD,
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect('/home');
});

test('users can not authenticate with invalid password', function () {
    $user = EsquemaAuth::usuario();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('users can logout', function () {
    $user = EsquemaAuth::usuario();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});

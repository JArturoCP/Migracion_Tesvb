<?php

use Illuminate\Support\Facades\DB;

test('registration screen can be rendered', function () {
    $this->get('/register')->assertOk();
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'email' => 'nuevo@prueba.test',
        'password' => 'clave-123',
        'password_confirmation' => 'clave-123',
    ]);

    // La cuenta queda pendiente de activación por correo: no se inicia sesión.
    $this->assertGuest();
    $response->assertRedirect('/login')->assertSessionHas('status');
    $usuario = DB::table('users')->where('email', 'nuevo@prueba.test')->first();
    expect($usuario)->not->toBeNull()
        ->and((int) $usuario->activated)->toBe(0)
        ->and((int) $usuario->tipo_usuario)->toBe(0)   // sin tipo: Centro de Cómputo lo da de alta
        ->and(DB::table('user_activations')->where('user_id', $usuario->id)->exists())->toBeTrue();
});

test('registration rejects passwords shorter than 8 characters', function () {
    $this->post('/register', [
        'email' => 'corta@prueba.test',
        'password' => 'abc1234',
        'password_confirmation' => 'abc1234',
    ])->assertSessionHasErrors('password');

    expect(DB::table('users')->where('email', 'corta@prueba.test')->exists())->toBeFalse();
});

test('registration is rate limited to 5 attempts per minute', function () {
    foreach (range(1, 5) as $i) {
        $this->post('/register', ['email' => "limite$i@prueba.test", 'password' => 'clave-123', 'password_confirmation' => 'clave-123'])
            ->assertRedirect('/login');
    }

    $this->post('/register', ['email' => 'limite6@prueba.test', 'password' => 'clave-123', 'password_confirmation' => 'clave-123'])
        ->assertStatus(429);
    expect(DB::table('users')->where('email', 'limite6@prueba.test')->exists())->toBeFalse();
});

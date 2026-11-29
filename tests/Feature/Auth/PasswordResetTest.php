<?php

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\Support\EsquemaAuth;

test('reset password link screen can be rendered', function () {
    $this->get('/password/reset')->assertOk();
});

test('reset password link can be requested', function () {
    Notification::fake();
    $user = EsquemaAuth::usuario();

    $this->post('/password/email', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class);
});

test('reset password screen can be rendered', function () {
    Notification::fake();
    $user = EsquemaAuth::usuario();

    $this->post('/password/email', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
        $this->get('/password/reset/' . $notification->token)->assertOk();

        return true;
    });
});

test('password can be reset with valid token', function () {
    Notification::fake();
    $user = EsquemaAuth::usuario();

    $this->post('/password/email', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        $this->post('/password/reset', [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'nueva-clave-123',
            'password_confirmation' => 'nueva-clave-123',
        ])->assertSessionHasNoErrors();

        expect(Hash::check('nueva-clave-123', $user->fresh()->password))->toBeTrue();

        return true;
    });
});

test('reset password link requests are rate limited to 5 per minute', function () {
    Notification::fake();

    foreach (range(1, 5) as $i) {
        $this->post('/password/email', ['email' => "nadie$i@prueba.test"])->assertStatus(302);
    }

    $this->post('/password/email', ['email' => 'nadie6@prueba.test'])->assertStatus(429);
});

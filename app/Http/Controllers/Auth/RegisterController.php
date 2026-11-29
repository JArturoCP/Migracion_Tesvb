<?php

namespace App\Http\Controllers\Auth;

use App\User;
use Illuminate\Validation\Rules\Password;
use Validator;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use App\ActivationService;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $activationService;
    protected $redirectTo = '/home';

    public function __construct(ActivationService $activationService)
    {
        $this->middleware('guest');
        // Cada registro manda un correo: máximo 5 intentos por minuto (por IP).
        $this->middleware('throttle:5,1')->only('register');
        $this->activationService = $activationService;
    }

    protected function validator(array $data)
    {
        return Validator::make($data, $this->reglas());
    }

    /** Misma regla de contraseña que al restablecerla (Password::defaults(): mínimo 8 caracteres). */
    protected function reglas(): array
    {
        return [
            'email' => 'required|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    protected function create(array $data)
    {
        return User::create([
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            // 0 = sin tipo asignado: /home lo manda con Centro de Cómputo para que lo den de alta.
            // La columna es NOT NULL sin valor por defecto (MySQL estricto rechazaría el INSERT).
            'tipo_usuario' => 0,
        ]);
    }

    public function register(Request $request)
    {
        // ✅ Nueva forma de validar (ya no se usa throwValidationException)
        $this->validate($request, $this->reglas());

        // Crear usuario
        $user = $this->create($request->all());

        // Enviar correo de activación
        $this->activationService->sendActivationMail($user);

        // Redirigir con mensaje de confirmación
        return redirect('/login')->with(
            'status',
            'Te hemos enviado un código de activación. Verifica tu correo.'
        );
    }
}
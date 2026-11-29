<?php

namespace Tests\Support;

use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * Esquema mínimo en SQLite para las pruebas de autenticación. Las migraciones del proyecto usan SQL de
 * MySQL (ENGINE=InnoDB, esquema TESVB_SI.) y no corren en SQLite, así que se crean aquí solo las tablas
 * que usa el login de Laravel UI (Auth::routes), con las mismas columnas que la base real.
 */
class EsquemaAuth
{
    public const PASSWORD = 'clave-de-prueba';

    public static function crear(): void
    {
        $tablas = [
            'users' => function (Blueprint $t) {
                $t->increments('id');
                $t->string('email');
                $t->string('password');
                $t->boolean('activated')->default(0);
                $t->integer('tipo_usuario');   // NOT NULL sin valor por defecto, como en MySQL
                $t->boolean('info_ok')->default(0);
                $t->string('remember_token', 100)->nullable();
                $t->timestamps();
                $t->text('name')->nullable();
                $t->timestamp('deleted_at')->nullable();
            },
            'password_reset_tokens' => function (Blueprint $t) {
                $t->string('email')->primary();
                $t->string('token');
                $t->timestamp('created_at')->nullable();
            },
            'user_activations' => function (Blueprint $t) {
                $t->unsignedInteger('user_id');
                $t->string('token');
                $t->timestamp('created_at')->nullable();
            },
        ];
        foreach ($tablas as $nombre => $definicion) {
            if (! Schema::hasTable($nombre)) {
                Schema::create($nombre, $definicion);
            }
        }
    }

    /** Usuario activado con la contraseña de prueba. */
    public static function usuario(array $datos = []): User
    {
        return User::forceCreate(array_merge([
            'email' => 'usuario' . uniqid() . '@prueba.test',
            'password' => Hash::make(self::PASSWORD),
            'activated' => 1,
            'tipo_usuario' => 1,
        ], $datos));
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Índices para columnas muy consultadas que no tenían ninguno.
 * Solo agrega índices: no cambia columnas, datos ni relaciones.
 * En InnoDB, ADD INDEX se crea en línea sin bloquear escrituras.
 */
return new class extends Migration
{
    /** tabla => [nombre del índice => columnas] */
    private array $indices = [
        // SesionPlaneaciones la consulta en cada petición (tipo_usuario = users.id).
        'gnral_personales' => ['idx_personales_tipo_usuario' => ['tipo_usuario']],
        'gnral_unidad_personal' => ['idx_unidad_personal_unidad_admin' => ['id_unidad_admin']],
        'pres_fuentes_financiamiento' => ['idx_fuentes_presupuesto_ante' => ['id_presupuesto_ante']],
        // Se unen con gnral_alumnos.cuenta en reportes de tutorías.
        'reporte_tutor' => ['idx_reporte_tutor_n_cuenta' => ['n_cuenta']],
        'exp_generales' => ['idx_exp_generales_no_cuenta' => ['no_cuenta']],
    ];

    public function up(): void
    {
        foreach ($this->indices as $tabla => $indices) {
            if (! Schema::hasTable($tabla)) {
                continue;
            }

            foreach ($indices as $nombre => $columnas) {
                if (Schema::hasIndex($tabla, $nombre) || Schema::hasIndex($tabla, $columnas)) {
                    continue;
                }

                Schema::table($tabla, fn (Blueprint $table) => $table->index($columnas, $nombre));
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indices as $tabla => $indices) {
            if (! Schema::hasTable($tabla)) {
                continue;
            }

            foreach (array_keys($indices) as $nombre) {
                if (Schema::hasIndex($tabla, $nombre)) {
                    Schema::table($tabla, fn (Blueprint $table) => $table->dropIndex($nombre));
                }
            }
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Índices de prioridad media: filtros que se repiten en Inglés, Presupuesto,
 * Horarios y Residencia y que no tenían índice.
 * Solo agrega índices: no cambia columnas, datos ni relaciones.
 * El orden de las columnas sigue el de los filtros del código.
 */
return new class extends Migration
{
    /** tabla => [nombre del índice => columnas] */
    private array $indices = [
        // where id_profesor = ? and id_periodo = ?
        'in_hrs_ingles_profesor' => ['idx_hrs_ingles_profesor_periodo' => ['id_profesor', 'id_periodo']],
        'in_hrs_horas_profesor' => ['idx_hrs_horas_profesor_periodo' => ['id_profesor', 'id_periodo']],
        // where id_usuario = ? and id_periodo_ingles = ?
        'in_voucher_pago' => ['idx_voucher_usuario_periodo' => ['id_usuario', 'id_periodo_ingles']],
        // Filtran por año y a veces por unidad: el año va primero para cubrir ambos casos.
        'pres_aut_solicitudes' => ['idx_aut_solicitudes_year_unidad' => ['year_presupuesto', 'id_unidad_admin']],
        'pres_req_mat_ante' => ['idx_req_mat_ante_year_unidad' => ['year_requisicion', 'id_unidad_admin']],
        'hrs_personal_docentes' => ['idx_personal_docentes_horario' => ['id_horario']],
        'resi_asesores' => ['idx_resi_asesores_profesor' => ['id_profesor']],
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

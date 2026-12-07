<?php

namespace App\Services;

use App\Services\Panel\DatosEstudiante;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class AccesoBecas
{
    public function __construct(private readonly DatosEstudiante $estudiantes)
    {
    }

    public function alumno(?Authenticatable $usuario): object
    {
        abort_unless(in_array($usuario?->tipo_usuario, [1, '1'], true), 403);
        $ficha = $this->estudiantes->ficha($usuario);
        abort_if($ficha === null || (int) $ficha->id_carrera <= 0, 403);

        return $ficha;
    }

    public function escolares(?Authenticatable $usuario): void
    {
        $personal = $this->personal($usuario);
        $nombre = DB::table('gnral_departamentos')
            ->where('id_departamento', $personal->id_departamento)
            ->value('nombre_departamento');

        // El perfil escolar del flujo original corresponde al departamento 5.
        abort_unless((int) $personal->id_departamento === 5 && in_array($this->nombre($nombre), [
            'CONTROL ESCOLAR', 'SERVICIOS ESCOLARES', 'SUBDIRECCION DE SERVICIOS ESCOLARES',
        ], true), 403);
    }

    public function profesionales(?Authenticatable $usuario): void
    {
        $personal = $this->personal($usuario);
        $unidades = DB::table('gnral_unidad_personal as asignacion')
            ->leftJoin('gnral_unidad_administrativa as unidad', 'unidad.id_unidad_admin', '=', 'asignacion.id_unidad_admin')
            ->where('asignacion.id_personal', $personal->id_personal)
            ->limit(2)->get(['asignacion.id_unidad_admin', 'unidad.nom_departamento']);
        abort_unless($unidades->count() === 1, 403);
        $unidad = $unidades->first();

        // Los dos accesos del menú sólo son válidos si la unidad realmente es Estudios Profesionales.
        abort_unless(in_array((int) $unidad->id_unidad_admin, [5, 26], true) && in_array($this->nombre($unidad->nom_departamento), [
            'ESTUDIOS PROFESIONALES', 'SUBDIRECCION DE ESTUDIOS PROFESIONALES',
        ], true), 403);
    }

    private function personal(?Authenticatable $usuario): object
    {
        abort_unless(in_array($usuario?->tipo_usuario, [2, '2'], true), 403);
        $fichas = DB::table('gnral_personales')
            ->where('tipo_usuario', $usuario->getAuthIdentifier())
            ->limit(2)->get(['id_personal', 'id_departamento']);
        abort_unless($fichas->count() === 1 && (int) $fichas->first()->id_personal > 0, 403);

        return $fichas->first();
    }

    public function periodo(): int
    {
        $periodo = filter_var(session('periodo_actual'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        abort_unless($periodo && DB::table('gnral_periodos')->where('id_periodo', $periodo)->exists(), 403, 'Selecciona un periodo escolar válido.');

        return $periodo;
    }

    public function hoy(): string
    {
        return now('America/Mexico_City')->toDateString();
    }

    public function convocatoriaAbierta(int $periodo): bool
    {
        $hoy = $this->hoy();

        // El esquema identifica solicitudes por periodo, sin distinguir convocatorias que lo comparten.
        $convocatorias = DB::table('beca_periodo')->where('id_periodo', $periodo)
            ->limit(2)->get(['fecha_inicial', 'fecha_final']);
        $convocatoria = $convocatorias->first();

        return $convocatorias->count() === 1
            && $this->fechaValida($convocatoria->fecha_inicial) && $this->fechaValida($convocatoria->fecha_final)
            && $convocatoria->fecha_inicial <= $hoy && $convocatoria->fecha_final >= $hoy;
    }

    public function fechaValida(?string $fecha): bool
    {
        return $fecha !== null && preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $fecha, $partes) === 1
            && checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1]);
    }

    public function exigirConvocatoria(int $periodo): void
    {
        abort_unless($this->convocatoriaAbierta($periodo), 409, 'La convocatoria no está disponible para esta operación.');
    }

    public function cargaAutorizada(int $alumno, int $periodo): bool
    {
        $estados = DB::table('eva_validacion_de_cargas')->where('id_alumno', $alumno)
            ->where('id_periodo', $periodo)->distinct()->pluck('estado_validacion');

        return $estados->count() === 1 && in_array((int) $estados->first(), [2, 8, 9], true);
    }

    /**
     * Las dos altas del módulo se serializan en la misma fila InnoDB del alumno,
     * aun cuando todavía no haya una solicitud o declaración que bloquear.
     */
    public function bloquearAlumno(int $alumno, int $usuario): void
    {
        $fichas = DB::table('gnral_alumnos')->where('id_usuario', $usuario)
            ->orderBy('id_alumno')->limit(2)->lockForUpdate()->pluck('id_alumno');
        abort_unless($fichas->count() === 1 && (int) $fichas->first() === $alumno, 403);
    }

    private function nombre(?string $nombre): string
    {
        return Str::upper(Str::squish(Str::ascii($nombre ?? '')));
    }
}

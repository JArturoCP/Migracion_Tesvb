<?php

namespace App\Http\Controllers;

use App\Services\AccesoBecas;
use App\Services\ElegibilidadBecas;
use App\Services\Panel\Notificaciones\PeriodoVigente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Beca_SolicitudController extends Controller
{
    private const PENDIENTE_ESCOLARES = 1;

    private const RECHAZADA_ESCOLARES = 2;

    private const PENDIENTE_PROFESIONALES = 3;

    private const RECHAZADA_PROFESIONALES = 4;

    private const AUTORIZADA = 5;

    public function __construct(
        private readonly AccesoBecas $acceso,
        private readonly ElegibilidadBecas $elegibilidad,
    ) {
    }

    public function index(Request $request)
    {
        $ficha = $this->acceso->alumno($request->user());
        $id_alumno = (int) $ficha->id_alumno;
        $periodo = $this->acceso->periodo();
        $periodo_beca = $this->acceso->convocatoriaAbierta($periodo);
        $alta_carga = $this->acceso->cargaAutorizada($id_alumno, $periodo);
        $peri = DB::table('beca_periodo')->join('gnral_periodos', 'gnral_periodos.id_periodo', '=', 'beca_periodo.id_periodo')
            ->where('beca_periodo.id_periodo', $periodo)->orderBy('fecha_inicial')
            ->first(['fecha_inicial', 'fecha_final', 'gnral_periodos.periodo']);
        $ficha->curp_al = DB::table('gnral_alumnos')->where('id_alumno', $id_alumno)
            ->where('id_usuario', $request->user()->getAuthIdentifier())->value('curp_al');
        $datosalumno = [$ficha];
        $descuento_estimulo = $promedio_final = 0;
        $estado_estimulo = 0;
        $solicitudes = $this->solicitudes($id_alumno, $periodo)
            ->leftJoin('gnral_semestres', 'gnral_semestres.id_semestre', '=', 'beca_autorizar.id_semestre')
            ->limit(2)->get(['beca_autorizar.*', 'gnral_semestres.descripcion as semestre']);
        abort_if($solicitudes->count() > 1, 409, 'Tu solicitud requiere verificación por Servicios Escolares.');
        $registro_estado = $solicitudes->first();
        $estado_beca = (int) ($registro_estado !== null);

        if ($registro_estado !== null || ! $periodo_beca || ! $alta_carga) {
            $porcentajeSolicitud = match ((string) ($registro_estado->id_descuento ?? '')) {
                '1' => 100,
                '2', '3' => 50,
                default => null,
            };
            $mostrarFelicitacion = false;
            if ((int) ($registro_estado->id_estado ?? 0) === self::AUTORIZADA
                && $porcentajeSolicitud !== null
                && PeriodoVigente::resolver($periodo, $this->acceso->hoy()) !== null) {
                $idUsuario = $request->user()->getAuthIdentifier();
                $clave = 'becas.autorizacion_vista.'.hash('sha256', "{$idUsuario}:{$periodo}:{$registro_estado->id_autorizar}");
                $sesion = $request->session();
                $mostrarFelicitacion = ! $sesion->has($clave);
                if ($mostrarFelicitacion) {
                    $sesion->put($clave, true);
                }
            }


            return view('beca_estimulo.solicitud_beca', compact(
                'periodo_beca', 'alta_carga', 'peri', 'datosalumno', 'descuento_estimulo', 'promedio_final',
                'estado_beca', 'estado_estimulo', 'registro_estado', 'porcentajeSolicitud', 'mostrarFelicitacion',
            ));
        }

        $vulnerabilidad = $this->elegibilidad->vulnerabilidad($id_alumno, $periodo);
        if ($vulnerabilidad === null) {
            abort_if(DB::table('beca_vulnerabilidad')->where('id_alumno', $id_alumno)
                ->where('id_periodo', $periodo)->exists(), 409, 'Tu declaración requiere verificación por Servicios Escolares.');

            return view('beca_estimulo.vulnerabilidad');
        }

        $estado_estimulo = 1;
        $estimulo = $this->elegibilidad->calcular($id_alumno, $periodo, (int) $vulnerabilidad->id_estado);
        $semestre = $this->elegibilidad->semestre($id_alumno, $periodo);
        $semestres = DB::table('gnral_semestres')->where('id_semestre', $semestre)->get();
        if ($semestres->isEmpty()) {
            $estimulo['descuento_estimulo'] = 4;
        }
        $vista = in_array((int) $vulnerabilidad->id_estado, [1, 2], true)
            ? 'beca_estimulo.solicitud_beca_vulnerabilidad' : 'beca_estimulo.solicitud_beca';

        return view($vista, $estimulo + compact(
            'peri', 'periodo_beca', 'alta_carga', 'estado_estimulo', 'datosalumno',
            'estado_beca', 'semestres', 'vulnerabilidad',
        ));
    }

    public function enviar_estimulo(Request $request)
    {
        $ficha = $this->acceso->alumno($request->user());
        $periodo = $this->acceso->periodo();
        $datos = $request->validate([
            'id_semestre' => ['required', 'integer', 'min:1'],
            'id_alumno' => ['prohibited'],
            'id_usuario' => ['prohibited'],
            'id_carrera' => ['prohibited'],
            'id_periodo' => ['prohibited'],
            'promedio' => ['prohibited'],
            'promedio_final' => ['prohibited'],
            'descuento_estimulo' => ['prohibited'],
            'id_descuento' => ['prohibited'],
        ]);
        $alumno = (int) $ficha->id_alumno;

        DB::transaction(function () use ($request, $alumno, $periodo, $datos) {
            $this->acceso->bloquearAlumno($alumno, (int) $request->user()->getAuthIdentifier());
            $this->acceso->exigirConvocatoria($periodo);
            $solicitudes = $this->solicitudes($alumno, $periodo)->limit(2)->get(['id_semestre']);
            if ($solicitudes->isNotEmpty()) {
                abort_unless($solicitudes->count() === 1
                    && (int) $solicitudes->first()->id_semestre === (int) $datos['id_semestre'], 409);

                return;
            }

            $criterios = $this->elegibilidad->evaluar($alumno, $periodo);
            if ($criterios === null || ! $criterios['elegible']) {
                throw ValidationException::withMessages(['beca' => 'Los datos institucionales no permiten confirmar tu elegibilidad.']);
            }
            if ($criterios['semestre'] !== (int) $datos['id_semestre']) {
                throw ValidationException::withMessages(['id_semestre' => 'Selecciona el semestre registrado en tu expediente para este periodo.']);
            }

            DB::table('beca_autorizar')->insert([
                'id_alumno' => $alumno,
                'id_descuento' => $criterios['descuento'],
                'promedio' => $criterios['promedio'],
                'id_estado' => self::PENDIENTE_ESCOLARES,
                'id_periodo' => $periodo,
                'id_semestre' => $criterios['semestre'],
                'fecha' => now('America/Mexico_City')->format('d/m/Y'),
            ]);
        }, attempts: 3);

        return redirect('/beca_estimulo');
    }

    public function verificar_beca(Request $request, int $id_autorizar, int $autorizacion)
    {
        $this->acceso->escolares($request->user());
        $this->resolver($id_autorizar, $autorizacion, self::PENDIENTE_ESCOLARES, self::PENDIENTE_PROFESIONALES, self::RECHAZADA_ESCOLARES);

        return redirect('/beca_estimulo/escolares/autorizar');
    }

    public function verificar_beca_profesionales(Request $request, int $id_autorizar, int $autorizacion)
    {
        $this->acceso->profesionales($request->user());
        $this->resolver($id_autorizar, $autorizacion, self::PENDIENTE_PROFESIONALES, self::AUTORIZADA, self::RECHAZADA_PROFESIONALES);

        return redirect('/beca_estimulo/academico/autorizar');
    }

    private function resolver(int $id, int $decision, int $origen, int $autorizacion, int $rechazo): void
    {
        abort_unless(in_array($decision, [1, 2], true), 404);
        $periodo = $this->acceso->periodo();
        $destino = $decision === 1 ? $autorizacion : $rechazo;

        DB::transaction(function () use ($id, $periodo, $origen, $destino, $decision) {
            $solicitud = DB::table('beca_autorizar')->where('id_periodo', $periodo)
                ->where('id_autorizar', $id)->lockForUpdate()->first();
            abort_if($solicitud === null, 404);
            $this->acceso->exigirConvocatoria($periodo);

            if ((int) $solicitud->id_estado === $destino) {
                return;
            }
            abort_unless((int) $solicitud->id_estado === $origen && $this->expedienteUnico($solicitud), 409);
            if ($decision === 1) {
                $criterios = $this->elegibilidad->evaluar((int) $solicitud->id_alumno, $periodo);
                abort_unless($criterios !== null && $criterios['elegible'] && $this->coincide($solicitud, $criterios), 409,
                    'La solicitud requiere conciliación con el expediente antes de autorizarse.');
            }
            $this->cambiarEstado($solicitud, $origen, $destino);
        }, attempts: 3);
    }

    public function auto_verificar_beca(Request $request)
    {
        $this->acceso->escolares($request->user());
        $periodo = $this->acceso->periodo();

        [$aprobados, $rechazados, $porVerificar] = DB::transaction(function () use ($periodo) {
            $this->acceso->exigirConvocatoria($periodo);
            $pendientes = DB::table('beca_autorizar')->where('id_periodo', $periodo)
                ->where('id_estado', self::PENDIENTE_ESCOLARES)->orderBy('id_autorizar')->lockForUpdate()->get();

            $aprobados = $rechazados = $porVerificar = 0;
            foreach ($pendientes as $solicitud) {
                if (! $this->expedienteUnico($solicitud)) {
                    $porVerificar++;
                    continue;
                }
                $criterios = $this->elegibilidad->evaluar((int) $solicitud->id_alumno, $periodo);
                if ($criterios === null || ! $this->coincide($solicitud, $criterios)) {
                    $porVerificar++;
                    continue;
                }
                if ($criterios['elegible']) {
                    $this->cambiarEstado($solicitud, self::PENDIENTE_ESCOLARES, self::PENDIENTE_PROFESIONALES);
                    $aprobados++;
                } else {
                    $this->cambiarEstado($solicitud, self::PENDIENTE_ESCOLARES, self::RECHAZADA_ESCOLARES);
                    $rechazados++;
                }
            }

            return [$aprobados, $rechazados, $porVerificar];
        }, attempts: 3);

        return redirect('/beca_estimulo/escolares/autorizar')->with('mensaje_auto',
            "Validación automática: {$aprobados} pasan a Estudios Profesionales, {$rechazados} rechazadas y {$porVerificar} por verificar."
        );
    }

    private function solicitudes(int $alumno, int $periodo)
    {
        return DB::table('beca_autorizar')->where('beca_autorizar.id_alumno', $alumno)->where('beca_autorizar.id_periodo', $periodo);
    }

    private function expedienteUnico(object $solicitud): bool
    {
        return $this->solicitudes((int) $solicitud->id_alumno, (int) $solicitud->id_periodo)->count() === 1
            && DB::table('gnral_alumnos')->where('id_alumno', $solicitud->id_alumno)->exists();
    }

    private function coincide(object $solicitud, array $criterios): bool
    {
        return is_numeric($solicitud->promedio) && round((float) $solicitud->promedio, 2) === (float) $criterios['promedio']
            && (int) $solicitud->id_descuento === $criterios['descuento']
            && (int) $solicitud->id_semestre === $criterios['semestre'];
    }

    private function cambiarEstado(object $solicitud, int $origen, int $destino): void
    {
        $actualizadas = DB::table('beca_autorizar')->where('id_autorizar', $solicitud->id_autorizar)
            ->where('id_periodo', $solicitud->id_periodo)->where('id_alumno', $solicitud->id_alumno)
            ->where('id_estado', $origen)->update(['id_estado' => $destino]);
        abort_unless($actualizadas === 1, 409);
    }

    // =========================================================================
    //  ESCOLARES AUTORIZAR – Vista de S. de S. E.
    // =========================================================================
    public function escolares_autorizar(Request $request)
    {
        $this->acceso->escolares($request->user());
        $id_periodo = $this->acceso->periodo();

        $autorizar_escolares = DB::select('
            SELECT ga.correo_al, ga.id_alumno, ga.cuenta, ga.nombre, ga.apaterno, ga.amaterno,
                   ga.curp_al, bd.descripcion descuento, bd.id_descuento, ba.promedio,
                   gs.id_semestre, gs.descripcion semestre, ba.id_autorizar,
                   gc.id_carrera, gc.nombre carrera, bv.id_estado
            FROM gnral_alumnos ga
            JOIN beca_autorizar ba      ON ba.id_alumno   = ga.id_alumno
            JOIN beca_descuento bd      ON bd.id_descuento = ba.id_descuento
            JOIN gnral_semestres gs     ON gs.id_semestre  = ba.id_semestre
            JOIN gnral_carreras gc      ON gc.id_carrera   = ga.id_carrera
            JOIN beca_vulnerabilidad bv ON bv.id_alumno   = ga.id_alumno
                                       AND bv.id_periodo  = ba.id_periodo
            WHERE ba.id_periodo = ?
              AND ba.id_estado  = 1
        ', [$id_periodo]);

        $rechazados_escolares = DB::select('
            SELECT ga.correo_al, ga.id_alumno, ga.cuenta, ga.nombre, ga.apaterno, ga.amaterno,
                   ga.curp_al, bd.descripcion descuento, bd.id_descuento, ba.promedio,
                   gs.id_semestre, gs.descripcion semestre, ba.id_autorizar,
                   gc.id_carrera, gc.nombre carrera, bv.id_estado
            FROM gnral_alumnos ga
            JOIN beca_autorizar ba      ON ba.id_alumno   = ga.id_alumno
            JOIN beca_descuento bd      ON bd.id_descuento = ba.id_descuento
            JOIN gnral_semestres gs     ON gs.id_semestre  = ba.id_semestre
            JOIN gnral_carreras gc      ON gc.id_carrera   = ga.id_carrera
            JOIN beca_vulnerabilidad bv ON bv.id_alumno   = ga.id_alumno
                                       AND bv.id_periodo  = ba.id_periodo
            WHERE ba.id_periodo = ?
              AND ba.id_estado  = 2
        ', [$id_periodo]);

        $autorizar_profesionales = DB::select('
            SELECT ga.correo_al, ga.id_alumno, ga.cuenta, ga.nombre, ga.apaterno, ga.amaterno,
                   ga.curp_al, bd.descripcion descuento, bd.id_descuento, ba.promedio,
                   gs.id_semestre, gs.descripcion semestre, ba.id_autorizar,
                   gc.id_carrera, gc.nombre carrera, bv.id_estado
            FROM gnral_alumnos ga
            JOIN beca_autorizar ba      ON ba.id_alumno   = ga.id_alumno
            JOIN beca_descuento bd      ON bd.id_descuento = ba.id_descuento
            JOIN gnral_semestres gs     ON gs.id_semestre  = ba.id_semestre
            JOIN gnral_carreras gc      ON gc.id_carrera   = ga.id_carrera
            JOIN beca_vulnerabilidad bv ON bv.id_alumno   = ga.id_alumno
                                       AND bv.id_periodo  = ba.id_periodo
            WHERE ba.id_periodo = ?
              AND ba.id_estado  = 3
        ', [$id_periodo]);

        $rechazados_profesionales = DB::select('
            SELECT ga.correo_al, ga.id_alumno, ga.cuenta, ga.nombre, ga.apaterno, ga.amaterno,
                   ga.curp_al, bd.descripcion descuento, bd.id_descuento, ba.promedio,
                   gs.id_semestre, gs.descripcion semestre, ba.id_autorizar,
                   gc.id_carrera, gc.nombre carrera, bv.id_estado
            FROM gnral_alumnos ga
            JOIN beca_autorizar ba      ON ba.id_alumno   = ga.id_alumno
            JOIN beca_descuento bd      ON bd.id_descuento = ba.id_descuento
            JOIN gnral_semestres gs     ON gs.id_semestre  = ba.id_semestre
            JOIN gnral_carreras gc      ON gc.id_carrera   = ga.id_carrera
            JOIN beca_vulnerabilidad bv ON bv.id_alumno   = ga.id_alumno
                                       AND bv.id_periodo  = ba.id_periodo
            WHERE ba.id_periodo = ?
              AND ba.id_estado  = 4
        ', [$id_periodo]);

        $autorizados_profesionales = DB::select('
            SELECT ga.correo_al, ga.id_alumno, ga.cuenta, ga.nombre, ga.apaterno, ga.amaterno,
                   ga.curp_al, bd.descripcion descuento, bd.id_descuento, ba.promedio,
                   gs.id_semestre, gs.descripcion semestre, ba.id_autorizar,
                   gc.id_carrera, gc.nombre carrera, bv.id_estado
            FROM gnral_alumnos ga
            JOIN beca_autorizar ba      ON ba.id_alumno   = ga.id_alumno
            JOIN beca_descuento bd      ON bd.id_descuento = ba.id_descuento
            JOIN gnral_semestres gs     ON gs.id_semestre  = ba.id_semestre
            JOIN gnral_carreras gc      ON gc.id_carrera   = ga.id_carrera
            JOIN beca_vulnerabilidad bv ON bv.id_alumno   = ga.id_alumno
                                       AND bv.id_periodo  = ba.id_periodo
            WHERE ba.id_periodo = ?
              AND ba.id_estado  = 5
        ', [$id_periodo]);

        return view('beca_estimulo.autorizar_escolares',
            compact('autorizar_escolares', 'rechazados_escolares',
                    'autorizar_profesionales', 'rechazados_profesionales', 'autorizados_profesionales'));
    }

    // =========================================================================
    //  AUTORIZAR ACADEMICO – Vista de S. de E. P.
    // =========================================================================
    public function autorizar_academico(Request $request)
    {
        $this->acceso->profesionales($request->user());
        $id_periodo = $this->acceso->periodo();

        $autorizar_escolares = DB::select('
            SELECT ga.correo_al, ga.id_alumno, ga.cuenta, ga.nombre, ga.apaterno, ga.amaterno,
                   ga.curp_al, bd.descripcion descuento, bd.id_descuento, ba.promedio,
                   gs.id_semestre, gs.descripcion semestre, ba.id_autorizar,
                   gc.id_carrera, gc.nombre carrera, bv.id_estado
            FROM gnral_alumnos ga
            JOIN beca_autorizar ba      ON ba.id_alumno   = ga.id_alumno
            JOIN beca_descuento bd      ON bd.id_descuento = ba.id_descuento
            JOIN gnral_semestres gs     ON gs.id_semestre  = ba.id_semestre
            JOIN gnral_carreras gc      ON gc.id_carrera   = ga.id_carrera
            JOIN beca_vulnerabilidad bv ON bv.id_alumno   = ga.id_alumno
                                       AND bv.id_periodo  = ba.id_periodo
            WHERE ba.id_periodo = ? AND ba.id_estado = 1
        ', [$id_periodo]);

        $rechazados_escolares = DB::select('
            SELECT ga.correo_al, ga.id_alumno, ga.cuenta, ga.nombre, ga.apaterno, ga.amaterno,
                   ga.curp_al, bd.descripcion descuento, bd.id_descuento, ba.promedio,
                   gs.id_semestre, gs.descripcion semestre, ba.id_autorizar,
                   gc.id_carrera, gc.nombre carrera, bv.id_estado
            FROM gnral_alumnos ga
            JOIN beca_autorizar ba      ON ba.id_alumno   = ga.id_alumno
            JOIN beca_descuento bd      ON bd.id_descuento = ba.id_descuento
            JOIN gnral_semestres gs     ON gs.id_semestre  = ba.id_semestre
            JOIN gnral_carreras gc      ON gc.id_carrera   = ga.id_carrera
            JOIN beca_vulnerabilidad bv ON bv.id_alumno   = ga.id_alumno
                                       AND bv.id_periodo  = ba.id_periodo
            WHERE ba.id_periodo = ? AND ba.id_estado = 2
        ', [$id_periodo]);

        $autorizar_profesionales = DB::select('
            SELECT ga.correo_al, ga.id_alumno, ga.cuenta, ga.nombre, ga.apaterno, ga.amaterno,
                   ga.curp_al, bd.descripcion descuento, bd.id_descuento, ba.promedio,
                   gs.id_semestre, gs.descripcion semestre, ba.id_autorizar,
                   gc.id_carrera, gc.nombre carrera, bv.id_estado
            FROM gnral_alumnos ga
            JOIN beca_autorizar ba      ON ba.id_alumno   = ga.id_alumno
            JOIN beca_descuento bd      ON bd.id_descuento = ba.id_descuento
            JOIN gnral_semestres gs     ON gs.id_semestre  = ba.id_semestre
            JOIN gnral_carreras gc      ON gc.id_carrera   = ga.id_carrera
            JOIN beca_vulnerabilidad bv ON bv.id_alumno   = ga.id_alumno
                                       AND bv.id_periodo  = ba.id_periodo
            WHERE ba.id_periodo = ? AND ba.id_estado = 3
        ', [$id_periodo]);

        $rechazados_profesionales = DB::select('
            SELECT ga.correo_al, ga.id_alumno, ga.cuenta, ga.nombre, ga.apaterno, ga.amaterno,
                   ga.curp_al, bd.descripcion descuento, bd.id_descuento, ba.promedio,
                   gs.id_semestre, gs.descripcion semestre, ba.id_autorizar,
                   gc.id_carrera, gc.nombre carrera, bv.id_estado
            FROM gnral_alumnos ga
            JOIN beca_autorizar ba      ON ba.id_alumno   = ga.id_alumno
            JOIN beca_descuento bd      ON bd.id_descuento = ba.id_descuento
            JOIN gnral_semestres gs     ON gs.id_semestre  = ba.id_semestre
            JOIN gnral_carreras gc      ON gc.id_carrera   = ga.id_carrera
            JOIN beca_vulnerabilidad bv ON bv.id_alumno   = ga.id_alumno
                                       AND bv.id_periodo  = ba.id_periodo
            WHERE ba.id_periodo = ? AND ba.id_estado = 4
        ', [$id_periodo]);

        $autorizados_profesionales = DB::select('
            SELECT ga.correo_al, ga.id_alumno, ga.cuenta, ga.nombre, ga.apaterno, ga.amaterno,
                   ga.curp_al, bd.descripcion descuento, bd.id_descuento, ba.promedio,
                   gs.id_semestre, gs.descripcion semestre, ba.id_autorizar,
                   gc.id_carrera, gc.nombre carrera, bv.id_estado
            FROM gnral_alumnos ga
            JOIN beca_autorizar ba      ON ba.id_alumno   = ga.id_alumno
            JOIN beca_descuento bd      ON bd.id_descuento = ba.id_descuento
            JOIN gnral_semestres gs     ON gs.id_semestre  = ba.id_semestre
            JOIN gnral_carreras gc      ON gc.id_carrera   = ga.id_carrera
            JOIN beca_vulnerabilidad bv ON bv.id_alumno   = ga.id_alumno
                                       AND bv.id_periodo  = ba.id_periodo
            WHERE ba.id_periodo = ? AND ba.id_estado = 5
        ', [$id_periodo]);

        $total_madres      = 0;
        $total_discapacidad = 0;
        $total_normales    = 0;
        $total_alumnos     = 0;

        foreach ($autorizados_profesionales as $autorizadas) {
            $total_alumnos++;
            if ($autorizadas->id_estado == 1)      { $total_madres++; }
            elseif ($autorizadas->id_estado == 2)  { $total_discapacidad++; }
            else                                    { $total_normales++; }
        }

        return view('beca_estimulo.autorizar_academico',
            compact('total_alumnos', 'total_madres', 'total_discapacidad', 'total_normales',
                    'autorizar_escolares', 'rechazados_escolares', 'autorizar_profesionales',
                    'rechazados_profesionales', 'autorizados_profesionales'));
    }
}

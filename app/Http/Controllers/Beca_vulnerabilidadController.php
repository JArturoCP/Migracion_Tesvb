<?php

namespace App\Http\Controllers;

use App\Services\AccesoBecas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Beca_vulnerabilidadController extends Controller
{
    public function index(Request $request, AccesoBecas $acceso)
    {
        $ficha = $acceso->alumno($request->user());
        $periodo = $acceso->periodo();
        $datos = $request->validate([
            'pregunta1' => ['required', 'integer', 'in:1,2,3'],
            'id_alumno' => ['prohibited'],
            'id_usuario' => ['prohibited'],
            'id_periodo' => ['prohibited'],
        ], ['pregunta1.required' => 'Selecciona una respuesta.']);
        $alumno = (int) $ficha->id_alumno;

        DB::transaction(function () use ($acceso, $request, $alumno, $periodo, $datos) {
            $acceso->bloquearAlumno($alumno, (int) $request->user()->getAuthIdentifier());
            $acceso->exigirConvocatoria($periodo);
            abort_unless($acceso->cargaAutorizada($alumno, $periodo), 409, 'Tu carga académica aún no está autorizada.');

            $registros = DB::table('beca_vulnerabilidad')->where('id_alumno', $alumno)
                ->where('id_periodo', $periodo)->limit(2)->pluck('id_estado');
            if ($registros->isNotEmpty()) {
                abort_unless($registros->count() === 1 && (int) $registros->first() === (int) $datos['pregunta1'], 409);

                return;
            }
            abort_if(DB::table('beca_autorizar')->where('id_alumno', $alumno)
                ->where('id_periodo', $periodo)->exists(), 409);

            DB::table('beca_vulnerabilidad')->insert([
                'id_alumno' => $alumno,
                'id_estado' => (int) $datos['pregunta1'],
                'id_periodo' => $periodo,
                'fecha_registro' => $acceso->hoy(),
            ]);
        }, attempts: 3);

        return redirect('/beca_estimulo');
    }
}

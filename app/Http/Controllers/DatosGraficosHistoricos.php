<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests;
use App\RegistroAlumno;
use App\Alumnos;
use App\User;
use Session;

class DatosGraficosHistoricos extends Controller
{

    public function index()
    {
        $periodo = Session::get('periodo_actual');
        $carreras = DB::table('gnral_carreras')->orderBy('id_carrera')->get(['id_carrera', 'nombre']);
        $registros = DB::table('actcomple_registro_alumnos as registro')
            ->join('gnral_alumnos as alumno', 'alumno.cuenta', '=', 'registro.cuenta')
            ->join('actcomple_docente_actividad as asignacion', 'asignacion.id_docente_actividad', '=', 'registro.id_docente_actividad')
            ->where('registro.id_periodo', $periodo)
            ->where('asignacion.id_periodo', $periodo)
            ->where('registro.liberacion', 1)
            ->selectRaw('alumno.id_carrera, alumno.genero, COUNT(DISTINCT registro.id_registro_alumno) AS total')
            ->groupBy('alumno.id_carrera', 'alumno.genero')
            ->get()
            ->keyBy(fn ($registro) => $registro->id_carrera . $registro->genero);

        return view('actividades_complementarias.subdireccion.datos_graficos_historicos', [
            'carreras' => $carreras,
            'numero_carreras' => $carreras->count(),
            'arregloF' => $carreras->map(fn ($carrera) => (int) ($registros[$carrera->id_carrera . 'F']->total ?? 0))->toJson(),
            'arregloM' => $carreras->map(fn ($carrera) => (int) ($registros[$carrera->id_carrera . 'M']->total ?? 0))->toJson(),
        ]);
    }

    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        //
    }
    public function show($id)
    {
        //
    }
    public function edit($id)
    {
        //
    }
    public function update(Request $request, $id)
    {
        //
    }
    public function destroy($id)
    {
        //
    }
    public function excelAlumnosActividades()
    {
        $periodo=Session::get('periodo_actual');
        $datos_excel=DB::select('select gnral_alumnos.cuenta,gnral_alumnos.nombre,gnral_alumnos.apaterno,gnral_alumnos.amaterno,gnral_alumnos.genero,
                                gnral_semestres.descripcion,actividades_complementarias.descripcion actividad,ROUND(AVG(actcomple_evaluaciones.calificacion)) promedio,gnral_carreras.nombre carrera,gnral_periodos.periodo,abreviaciones.titulo titulo,gnral_personales.nombre docente
                                from abreviaciones,abreviaciones_prof,actividades_complementarias,actcomple_docente_actividad,actcomple_registros_coordinadores,actcomple_registro_alumnos,actcomple_evidencias_alumno,actcomple_evaluaciones,gnral_alumnos,gnral_periodos,gnral_carreras,gnral_semestres,gnral_personales
                                where gnral_periodos.id_periodo= ?
                                and actcomple_evaluaciones.estado=1
                                and actividades_complementarias.id_actividad_comple=actcomple_docente_actividad.id_actividad_comple
                                and actcomple_docente_actividad.id_docente_actividad=actcomple_registros_coordinadores.id_docente_actividad
                                and actcomple_docente_actividad.id_docente_actividad=actcomple_registro_alumnos.id_docente_actividad
                                and actcomple_registro_alumnos.id_registro_alumno=actcomple_evidencias_alumno.id_registro_alumno
                                and actcomple_evidencias_alumno.id_evidencia_alumno=actcomple_evaluaciones.id_evidencia_alumno
                                 and actcomple_docente_actividad.id_periodo= ?
                                and actcomple_registro_alumnos.cuenta=gnral_alumnos.cuenta
                                and gnral_alumnos.id_carrera=gnral_carreras.id_carrera
                                and gnral_alumnos.id_semestre=gnral_semestres.id_semestre
                                and actcomple_docente_actividad.id_personal=gnral_personales.id_personal
                                and abreviaciones.id_abreviacion=abreviaciones_prof.id_abreviacion
                                and abreviaciones_prof.id_personal=gnral_personales.id_personal
                                and actcomple_registro_alumnos.id_periodo=gnral_periodos.id_periodo
                                GROUP BY actcomple_registro_alumnos.id_registro_alumno,cuenta,nombre,amaterno,apaterno,genero,descripcion,
                                    actividad,promedio,carrera,periodo,docente,titulo', [$periodo, $periodo]);


        $this->datos_excel = $datos_excel;
        Excel::create('AlumnosActividades-'.date('d-m-Y'), function($excel) {

            $excel->sheet('Datos Estadísticos', function($sheet)
            {

                $cabeceras = array();
                array_push($cabeceras, array('Cuenta','Nombre del Alumno','Género','Semestre','Actividad','Promedio','Carrera','Periodo','Docente Encargado'));

                $sheet->fromArray($cabeceras, null, 'A1', false, false);

                foreach ($this->datos_excel as $datos_excel) {
                    $nombre_alumno=$datos_excel->nombre.' '.$datos_excel->apaterno.' '.$datos_excel->amaterno;
                    $nombre_docente=$datos_excel->titulo.' '.$datos_excel->docente;
                    $cuerpo = array();
                    array_push($cuerpo,
                        array(html_entity_decode($datos_excel->cuenta) ,
                        html_entity_decode($nombre_alumno),html_entity_decode($datos_excel->genero),
                        html_entity_decode($datos_excel->descripcion),html_entity_decode($datos_excel->actividad),
                        html_entity_decode($datos_excel->promedio),html_entity_decode($datos_excel->carrera),
                        html_entity_decode($datos_excel->periodo),html_entity_decode($nombre_docente)));
                    $sheet->fromArray($cuerpo, null, '', false, false);



                }

            });
        })->export('xls');

        return back();
    }
}

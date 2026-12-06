<?php

namespace App\View\Composers;

use App\Services\Panel\AgendaAcademica;
use App\Services\Panel\DatosAlumno;
use App\Services\Panel\DatosEstudiante;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Datos del dashboard del ALUMNO (vista panel.dashboard.estudiante.inicio, la que HomeController2 devuelve a los usuarios
 * con tipo_usuario = 1). Ver docs/DASHBOARD_ALUMNO.md.
 *
 * - $tablero: App\Services\Panel\DatosAlumno del alumno de la sesión (ficha verificada del usuario autenticado) y del
 *   periodo seleccionado (session('periodo_actual')). null en la vista previa local, sin ficha o si falla la consulta.
 * - $accesosAlumno: accesos rápidos con las MISMAS condiciones que hoy (DatosEstudiante) y que el sidebar del alumno.
 */
class PanelEstudianteComposer
{
    public function __construct(
        private readonly DatosEstudiante $datos,
        private readonly AgendaAcademica $agenda,
    ) {
    }

    public function compose(View $view): void
    {
        $estudiante = $view->getData()['estudiante'] ?? null;
        $vistaPrevia = ! empty($view->getData()['vistaPreviaDashboard']);
        $tablero = null;

        if (is_array($estudiante) && ! $vistaPrevia && ($usuario = Auth::user()) !== null) {
            $ficha = $this->datos->ficha($usuario);
            if ($ficha !== null) {
                $idPeriodo = ! empty($estudiante['contexto']) ? (int) session('periodo_actual') : 0;
                $tablero = DatosAlumno::paraAlumno((int) $ficha->id_alumno, (int) $ficha->id_carrera, $idPeriodo);
            }
        }

        $view->with('tablero', $tablero)
            ->with('agenda', $this->agenda->paraHorario($tablero['horario'] ?? null))
            ->with('accesosAlumno', is_array($estudiante) && ! $vistaPrevia ? $this->accesos($estudiante) : []);
    }

    /** Solo los accesos que el alumno puede abrir (sin url: no se muestran). */
    private function accesos(array $estudiante): array
    {
        // Los cuatro de siempre, con sus condiciones (DatosEstudiante::presentacion).
        $base = [];
        foreach ($estudiante['accesos'] ?? [] as $acceso) {
            $base[$acceso['titulo']] = $acceso['url'] ?? null;
        }

        $accesos = [
            ['titulo' => 'Calificaciones', 'detalle' => 'Calificaciones por unidad del periodo', 'icono' => 'tablas', 'url' => $base['Calificaciones'] ?? null],
            ['titulo' => 'Mi horario', 'detalle' => 'Tus clases y aulas', 'icono' => 'calendario', 'url' => $base['Horario'] ?? null],
            ['titulo' => 'Ver carga académica', 'detalle' => 'Tus materias del periodo', 'icono' => 'formularios', 'url' => $base['Materias'] ?? null],
            ['titulo' => 'Tutorías', 'detalle' => 'Tu acompañamiento académico', 'icono' => 'usuario', 'url' => $base['Tutorías'] ?? null],
            ['titulo' => 'Complementarias', 'detalle' => 'Registro de actividades', 'icono' => 'cuadricula', 'url' => url('/consulta_actividades')],
            // Sidebar: "Evaluación docente" solo con session('ver_eva'); "Inglés" con session('palumno') (menu_ingles).
            ['titulo' => 'Evaluación docente', 'detalle' => 'Evalúa a tus docentes', 'icono' => 'paginas', 'url' => session()->has('ver_eva') ? url('/evaluacion_alumno') : null],
            ['titulo' => 'Inglés', 'detalle' => 'Inicio de Inglés', 'icono' => 'elementos', 'url' => session()->has('palumno') ? url('/ingles') : null],
        ];

        return array_values(array_filter($accesos, fn ($a) => $a['url'] !== null));
    }
}

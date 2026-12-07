<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\GnralPeriodo;
use App\Models\Planeaciones\Plan_Pase_Cal;
use App\Models\Planeaciones\PlanDiasNoLaborale;
use App\Models\Planeaciones\PlanDiasVacaciones;
use Illuminate\Http\Request;

class PlanDiasVacacionesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Planeacion Ver Fechas  | Planeacion Crear Fechas|Planeacion Editar Fechas|Planeacion Borrar Fechas', ['only' => ['index']]);
        $this->middleware('permission: Planeacion Crear Fechas  ', ['only' => ['create', 'store']]);
        $this->middleware('permission: Planeacion Editar Fechas ', ['only' => ['edit', 'update']]);
        $this->middleware('permission: Planeacion Borrar Fechas ', ['only' => ['destroy']]);
    }


    public function index()
    {
        $planDiasVacaciones = PlanDiasVacaciones::all();
        $paseCal = Plan_Pase_Cal::all();
        $planDiasNoLaborales = PlanDiasNoLaborale::all();
        $periodos = GnralPeriodo::all();
        //dd($periodos);


        return view('planeaciones.dias_vacaciones.index', compact('planDiasVacaciones','paseCal','planDiasNoLaborales','periodos'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Ya no es página: el formulario es un modal del listado.
        return redirect()->route('dias_vacaciones.index')->with('abrir_modal', 'open_modal_vacaciones');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'f_inicio' => 'required|date',
            'f_final' => 'required|date|after_or_equal:f_inicio',
            'id_periodo' => 'required|integer|exists:gnral_periodos,id_periodo',
        ], [], ['f_inicio' => 'inicio', 'f_final' => 'fin', 'id_periodo' => 'periodo']);
        $planDiasVacaciones = PlanDiasVacaciones::create($request->only(['f_inicio', 'f_final', 'id_periodo']));
        return redirect()->route('dias_vacaciones.index')->with('success', 'Creado exitosamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Planeaciones\PlanDiasVacaciones  $planDiasVacaciones
     * @return \Illuminate\Http\Response
     */
    public function show(PlanDiasVacaciones $planDiasVacaciones)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Planeaciones\PlanDiasVacaciones  $planDiasVacaciones
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // Ya no es página: el formulario es un modal del listado.
        return redirect()->route('dias_vacaciones.index')->with('abrir_modal', 'open_modal_editVacaciones'.$id);
    }




    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Planeaciones\PlanDiasVacaciones  $planDiasVacaciones
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_vacaciones)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_final' => 'required|date',
            'id_periodo' => 'required|integer',
        ]);

        $planDiasVacaciones = PlanDiasVacaciones::find($id_vacaciones);
        $planDiasVacaciones->f_inicio = $request->fecha_inicio;
        $planDiasVacaciones->f_final = $request->fecha_final;
        $planDiasVacaciones->id_periodo = $request->id_periodo;
        $planDiasVacaciones->save();
        return redirect()->route('dias_vacaciones.index')->with('success', 'Actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Planeaciones\PlanDiasVacaciones  $planDiasVacaciones
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_vacaciones)
    {
        $planDiasVacaciones = PlanDiasVacaciones::find($id_vacaciones)->delete();
        return redirect()->route('dias_vacaciones.index')
            ->with('success', 'Eliminado exitosamente.');
    }
}

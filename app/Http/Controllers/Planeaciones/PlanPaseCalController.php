<?php

namespace App\Http\Controllers\Planeaciones;


use App\Http\Controllers\Controller;
use App\Models\GnralPeriodo;
use App\Models\Planeaciones\Plan_Pase_Cal;
use Illuminate\Http\Request;

class PlanPaseCalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Las fechas de pase de calificación se administran en la pestaña de Fechas disponibles.
        return redirect()->route('dias_vacaciones.index')->with('editCalificacion', true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return redirect()->route('dias_vacaciones.index')->with('editCalificacion', true)->with('abrir_modal', 'open_modal_calificacion');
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
        $paseCal = Plan_Pase_Cal::create($request->only(['f_inicio', 'f_final', 'id_periodo']));
        return redirect()->route('dias_vacaciones.index')
            ->with('successCalificacion', ' Creado Correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Planeaciones\Plan_Pase_Cal  $plan_Pase_Cal
     * @return \Illuminate\Http\Response
     */
    public function show(Plan_Pase_Cal $plan_Pase_Cal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Planeaciones\Plan_Pase_Cal  $plan_Pase_Cal
     * @return \Illuminate\Http\Response
     */
    public function edit($id_pase)
    {
        return redirect()->route('dias_vacaciones.index')->with('editCalificacion', true)->with('abrir_modal', 'open_modal_editCalificaciones'.$id_pase);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Planeaciones\Plan_Pase_Cal  $plan_Pase_Cal
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id_pase)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_final' => 'required|date',
            'id_periodo' => 'required|integer',
        ]);

        $plan_Pase_Cal = Plan_Pase_Cal::find($id_pase);
        $plan_Pase_Cal->f_inicio = $request->fecha_inicio;
        $plan_Pase_Cal->f_final = $request->fecha_final;
        $plan_Pase_Cal->id_periodo = $request->id_periodo;
        $plan_Pase_Cal->save();
        return redirect()->route('dias_vacaciones.index')
            ->with('successCalificacion', 'Actualizado Correctamente ');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Planeaciones\Plan_Pase_Cal  $plan_Pase_Cal
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_pase)
    {
        $paseCal = Plan_Pase_Cal::find($id_pase)->delete();
        return redirect()->route('dias_vacaciones.index')
            ->with('successCalificacion', 'Eliminado Correctamente');
    }
}

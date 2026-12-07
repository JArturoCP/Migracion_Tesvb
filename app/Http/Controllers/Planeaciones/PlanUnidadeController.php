<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\Planeaciones\PlanTemario;
use App\Models\Planeaciones\PlanUnidade;
use Illuminate\Http\Request;

class PlanUnidadeController extends Controller
{
    /*function __construct()
    {
        $this->middleware('permission:Ver-Plan_Unidad|Crear-Plan_Unidad|Editar-Plan_Unidad|Borrar-Plan_Unidad',['only' => ['index']]);
        $this->middleware('permission:Crear-Plan_Unidad', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Plan_Unidad', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Plan_Unidad', ['only' => ['destroy']]);
    }*/
    public function index()
    {
        $planUnidades = PlanUnidade::getAll();
        $planTemarios = PlanTemario::all();
        return view('planeaciones.plan-unidades.index', compact('planUnidades', 'planTemarios'))
            ->with('i', (request()->input('page', 1) - 1) * $planUnidades->perPage());
    }

    public function create()
    {
        $planUnidade = new PlanUnidade();
        return view('planeaciones.plan-unidades.create', compact('planUnidade'));
    }




    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|integer|min:1',
            'nombre' => 'required|string|max:255',
            'competencia' => 'nullable|string',
            'id_temario' => 'required|exists:plan_temarios,id_temario',
        ]);
        $planUnidade = PlanUnidade::create($request->only(['numero', 'nombre', 'id_temario', 'competencia']));

        // Guardar el ID de la unidad en la sesión para mantenerla abierta
        session()->flash('unidad_abierta', $planUnidade->id);

        // Redirigir de vuelta a la vista principal, manteniendo la unidad abierta
        return redirect()->back()->with('success', 'Unidad creada correctamente.');
    }

    public function edit($id_unidad)
    {
        session()->put('show_modal', true);
        $planUnidade = PlanUnidade::find($id_unidad);
        return redirect()->back()->with(['editUnidad' => true, "dataUnidad" => $planUnidade]);
    }


    public function update(Request $request, PlanUnidade $planUnidade)
    {
        $request->validate([
            'numero' => 'required|integer|min:1',
            'nombre' => 'required|string|max:255',
            'competencia' => 'nullable|string',
        ]);
        $planUnidade->update($request->only(['numero', 'nombre', 'competencia']));
        $temario = PlanTemario::findOrFail($planUnidade->id_temario);
        $temarioC = new PlanTemarioController();
        return redirect()->back()->with('success','Unidad Actualizada Correctamente');
        //return $temarioC->show($temario->id_materia);
    }

    public function destroy($id)
    {
        $planUnidade = PlanUnidade::find($id);

        if ($planUnidade) {
            $planUnidade->delete();
        }

        return redirect()->back()->with('success', 'Unidad eliminada correctamente.');
    }

    public function show($id_materia)
    {
        $datos_mat1 = PlanTemario::datos_m($id_materia);
        $subtemas1 = PlanTemario::temas2($id_materia);

        session()->flash('showUnidad', true);
        session()->flash('datos_subtemas1', $subtemas1);
        session()->flash('datos_materia1', $datos_mat1);

        return redirect()->back();
    }
}

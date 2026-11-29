<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CreditosComplementarios;
use Session;

class ActividadesGenralesController extends Controller
{

    public function index()
    {

        $cinco_creditos = CreditosComplementarios::porAlumno()
            ->where('alumno.id_carrera', Session::get('carrera'))
            ->orderBy('alumno.apaterno')
            ->get();

        return view('actividades_complementarias.jefatura.constancia_general',compact('cinco_creditos'));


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

    public function edit($cuenta)
    {

    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}

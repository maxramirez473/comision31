<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evaluacion;


class EvaluacionController extends Controller
{
    public function index()
    {
        $evaluaciones = Evaluacion::all();
        return view('evaluaciones.index', compact('evaluaciones'));
    }

    public function create()
    {
        $Evaluacions = Evaluacion::all();
        return view('evaluaciones.create', compact('Evaluacions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'nota_aprobacion' => 'required|integer',
            'descripcion' => 'required|string|max:100',
            'nota_promocion' => 'required|integer'
        ]);

        Evaluacion::create($request->all());

        return redirect()->route('evaluaciones.index')->with('success', 'Evaluacion creado exitosamente.');
    }

    public function edit(Evaluacion $evaluacione)
    {
        return view('evaluaciones.edit', compact('evaluacione'));
    }

    public function update(Request $request, Evaluacion $evaluacione)
    {
        //dd($request->all());
        $request->validate([
            'nombre' => 'required|string|max:100',
            'nota_aprobacion' => 'required|integer',
            'descripcion' => 'required|string|max:100',
            'nota_promocion' => 'required|integer'
        ]);

        $evaluacione->update($request->all());

        return redirect()->route('evaluaciones.index')->with('success', 'Evaluacion actualizado exitosamente.');
    }

    public function destroy(Evaluacion $evaluacione)
    {
        $evaluacione->delete();
        return redirect()->route('evaluaciones.index')->with('success', 'Evaluacion eliminado exitosamente.');
    }
}

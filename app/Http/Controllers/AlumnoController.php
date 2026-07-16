<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;
use App\Models\Grupo;

class AlumnoController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::all();
        return view('alumnos.index', compact('alumnos'));
    }

    public function create()
    {
        $grupos = Grupo::all();
        return view('alumnos.create', compact('grupos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'legajo' => 'required|string|max:20|unique:alumnos,legajo',
            'email' => 'required|email|unique:alumnos,email',
            'grupo_id' => 'nullable|integer',
        ]);

        Alumno::create($request->all());

        return redirect()->route('alumnos.index')->with('success', 'Alumno creado exitosamente.');
    }

    public function edit(Alumno $alumno)
    {
        $grupos = Grupo::all();
        return view('alumnos.edit', compact('alumno', 'grupos'));
    }

    public function update(Request $request, Alumno $alumno)
    {
        //dd($request->all());
        //dd($alumno->id);
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'legajo' => 'required|string|max:20|unique:alumnos,legajo,' . $alumno->id,
            'email' => 'required|email|unique:alumnos,email,' . $alumno->id,
            'grupo_id' => 'nullable|integer',
        ]);

        $alumno->update($request->all());

        return redirect()->route('alumnos.index')->with('success', 'Alumno actualizado exitosamente.');
    }

    public function destroy(Alumno $alumno)
    {
        $alumno->delete();
        return redirect()->route('alumnos.index')->with('success', 'Alumno eliminado exitosamente.');
    }
}

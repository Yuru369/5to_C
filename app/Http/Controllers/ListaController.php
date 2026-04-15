<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ListaController extends Controller
{
    public function lista()
    {
        $alumnos = Alumno::all();
        $texto = '';
        return view('vistaAlumnos', compact('alumnos', 'texto'));
    }

    public function destroy($id)
    {
        try {
            $alumno = Alumno::where('AlumnoId', $id)->first();

            if (!$alumno) {
                return redirect()->back()->with('error', 'Alumno no encontrado');
            }

            $alumno->delete();

            return redirect()->back()->with('success', 'Alumno eliminado correctamente');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al eliminar el alumno: ' . $e->getMessage());
        }
    }

    public function buscar(Request $request)
    {
        $texto = trim($request->get('texto', ''));
        
        if (empty($texto)) {
            $alumnos = Alumno::all();
        } else {
            $alumnos = Alumno::where('Nombre', 'like', '%'.$texto.'%')->get();
        }
        
        return view('vistaAlumnos', compact('alumnos', 'texto'));
    }

    public function create()
    {
        return view('crearAlumno');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'AlumnoId' => 'required|integer|unique:alumnos,AlumnoId',
            'Nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:alumnos,email',
            'Dirección' => 'nullable|string|max:255',
            'Cuidad' => 'nullable|string|max:255',
            'Estado' => 'nullable|string|max:255',
            'CodPos' => 'nullable|string|max:255',
        ]);

        Alumno::create($validated);

        return redirect()->route('vistaAlumnos')->with('success', 'Alumno agregado exitosamente');
    }

    public function edit($id)
    {
        $alumno = Alumno::where('AlumnoId', $id)->first();

        if (!$alumno) {
            return redirect()->route('vistaAlumnos')->with('error', 'Alumno no encontrado');
        }

        return view('editarAlumno', compact('alumno'));
    }

    public function update(Request $request, $id)
    {
        $alumno = Alumno::where('AlumnoId', $id)->first();

        if (!$alumno) {
            return redirect()->route('vistaAlumnos')->with('error', 'Alumno no encontrado');
        }

        $validated = $request->validate([
            'AlumnoId' => ['required', 'integer', Rule::unique('alumnos', 'AlumnoId')->ignore($alumno->id)],
            'Nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('alumnos', 'email')->ignore($alumno->id)],
            'Dirección' => ['nullable', 'string', 'max:255'],
            'Cuidad' => ['nullable', 'string', 'max:255'],
            'Estado' => ['nullable', 'string', 'max:255'],
            'CodPos' => ['nullable', 'string', 'max:255'],
        ]);

        $alumno->AlumnoId = $validated['AlumnoId'];
        $alumno->Nombre = $validated['Nombre'];
        $alumno->email = $validated['email'];
        $alumno->Dirección = $validated['Dirección'] ?? $alumno->Dirección;
        $alumno->Cuidad = $validated['Cuidad'] ?? $alumno->Cuidad;
        $alumno->Estado = $validated['Estado'] ?? $alumno->Estado;
        $alumno->CodPos = $validated['CodPos'] ?? $alumno->CodPos;
        $alumno->save();

        return redirect()->route('vistaAlumnos')->with('success', 'Alumno actualizado exitosamente');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pacientes = Paciente::all();
        return view('paciente.index', compact('pacientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('paciente.createPaciente');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $paciente = new Paciente();
        $paciente->NSS = $request->NSS;
        $paciente->NombreCliente = $request->NombreCliente;
        $paciente->Dirección = $request->Dirección;
        $paciente->Sexo = $request->Sexo;
        $paciente->FechaNacimiento = $request->FechaNacimiento;
        $paciente->save();
        return redirect()->route('pacientes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Paciente $paciente)
    {
        return view('paciente.show', compact('paciente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Paciente $paciente)
    {
        return view('paciente.modificarPaciente', compact('paciente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Paciente $paciente)
    {
        $paciente->NSS = $request->NSS;
        $paciente->NombreCliente = $request->NombreCliente;
        $paciente->Dirección = $request->Dirección;
        $paciente->Sexo = $request->Sexo;
        $paciente->FechaNacimiento = $request->FechaNacimiento;
        $paciente->save();
        return redirect()->route('pacientes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Paciente $paciente)
    {
        $paciente = Paciente::findOrFail($paciente->id);
        $paciente->delete();
        return redirect()->route('pacientes.index');
    }
}

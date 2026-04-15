@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-lg mx-auto">
        <h1 class="text-3xl font-bold mb-6">Modificar Paciente</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-gray-100 border border-gray-400 text-gray-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pacientes.update', $paciente->id) }}" method="POST" class="bg-white p-6 rounded-lg shadow">
            @csrf
            @method('PUT')

            <!-- NSS -->
            <div class="mb-4">
                <label for="NSS" class="block text-gray-700 font-bold mb-2">NSS</label>
                <input 
                    type="text" 
                    id="NSS" 
                    name="NSS" 
                    value="{{ old('NSS', $paciente->NSS) }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500"
                    placeholder="Número de Seguridad Social"
                    required
                >
                @error('NSS')
                    <span class="text-gray-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Nombre Cliente -->
            <div class="mb-4">
                <label for="NombreCliente" class="block text-gray-700 font-bold mb-2">Nombre</label>
                <input 
                    type="text" 
                    id="NombreCliente" 
                    name="NombreCliente" 
                    value="{{ old('NombreCliente', $paciente->NombreCliente) }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500"
                    placeholder="Nombre del paciente"
                    required
                >
                @error('NombreCliente')
                    <span class="text-gray-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Dirección -->
            <div class="mb-4">
                <label for="Dirección" class="block text-gray-700 font-bold mb-2">Dirección</label>
                <input 
                    type="text" 
                    id="Dirección" 
                    name="Dirección" 
                    value="{{ old('Dirección', $paciente->Dirección) }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500"
                    placeholder="Dirección completa"
                    required
                >
                @error('Dirección')
                    <span class="text-gray-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Sexo -->
            <div class="mb-4">
                <label for="Sexo" class="block text-gray-700 font-bold mb-2">Sexo</label>
                <select 
                    id="Sexo" 
                    name="Sexo"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500"
                    required
                >
                    <option value="">Seleccionar...</option>
                    <option value="M" {{ old('Sexo', $paciente->Sexo) == 'M' ? 'selected' : '' }}>Masculino</option>
                    <option value="F" {{ old('Sexo', $paciente->Sexo) == 'F' ? 'selected' : '' }}>Femenino</option>
                </select>
                @error('Sexo')
                    <span class="text-gray-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Fecha de Nacimiento -->
            <div class="mb-6">
                <label for="FechaNacimiento" class="block text-gray-700 font-bold mb-2">Fecha de Nacimiento</label>
                <input 
                    type="date" 
                    id="FechaNacimiento" 
                    name="FechaNacimiento" 
                    value="{{ old('FechaNacimiento', $paciente->FechaNacimiento) }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500"
                    required
                >
                @error('FechaNacimiento')
                    <span class="text-gray-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button 
                    type="submit" 
                    class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg"
                >
                    Guardar Cambios
                </button>
                <a 
                    href="{{ route('pacientes.index') }}" 
                    class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded-lg text-center"
                >
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

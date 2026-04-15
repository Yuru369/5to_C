@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Pacientes</h1>
        <a href="{{ route('pacientes.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg">
            Crear Paciente
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-gray-100 border border-gray-400 text-gray-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse border border-gray-300">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border border-gray-300 px-4 py-2 text-left">NSS</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Nombre</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Dirección</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Sexo</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Fecha de Nacimiento</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pacientes as $paciente)
                    <tr class="hover:bg-gray-100">
                        <td class="border border-gray-300 px-4 py-2">{{ $paciente->NSS }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $paciente->NombreCliente }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $paciente->Dirección }}</td>
                        <td class="border border-gray-300 px-4 py-2">
                            {{ $paciente->Sexo == 'M' ? 'Masculino' : 'Femenino' }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2">{{ $paciente->FechaNacimiento }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            <a href="{{ route('pacientes.edit', $paciente->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1 px-3 rounded text-sm">
                                Editar
                            </a>
                            <form action="{{ route('pacientes.destroy', $paciente->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este paciente?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-1 px-3 rounded text-sm">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border border-gray-300 px-4 py-2 text-center text-gray-500">
                            No hay pacientes registrados
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

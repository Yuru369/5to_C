@extends('projects.layout')

@section('content')
<div class="container">
    <h2 class="text-center mt-5 mb-3">Administrador de proyectos</h2>

    <div class="card">
        <div class="card-header">
            <a class="btn btn-outline-primary" href="{{ route('projects.create') }}">
                Crear nuevo proyecto
            </a>
        </div>

        <div class="card-body">
            @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    <b>{{ $message }}</b>
                </div>
            @endif

            <table class="table table-bordered">
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th width="240px">Acción</th>
                </tr>

                @foreach ($projects as $project)
                    <tr>
                        <td>{{ $project->name }}</td>
                        <td>{{ $project->description }}</td>
                        <td>
                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST">
                                <a class="btn btn-outline-info" href="{{ route('projects.show', $project->id) }}">
                                    Ver
                                </a>

                                <a class="btn btn-outline-success" href="{{ route('projects.edit', $project->id) }}">
                                    Editar
                                </a>

                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Borrar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
@endsection

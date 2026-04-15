<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de estudiantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    
</head>
<body>
   <div class="container">
        <h4 class="text-center mt-4">Lista de estudiantes</h4>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="mb-3">
            <a href="{{ route('alumnos.create') }}" class="btn btn-success">+ Agregar Alumno</a>
        </div>

        <!-- Formulario de búsqueda separado -->
        <div class="row mb-3">
            <div class="col-md-8">
                <form action="{{route('buscar')}}" method="get" class="d-flex">
                    <input type="text" class="form-control me-2" name="texto" value="{{ $texto ?? '' }}" placeholder="Buscar por nombre...">
                    <input type="submit" class="btn btn-primary" value="Buscar">
                </form>
            </div>
        </div>

         <div class="row">
            <div class = "col-xl-12">
                <div class = "table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Apellido</th>
                                            <th>Edad</th>
                                        </tr>
                                     </thead>
                                    <tbody>
                                        @foreach($alumnos as $alumno) 
                                            <tr>
                                                <td>{{ $alumno->AlumnoId }}</td>
                                                <td>{{ $alumno->Nombre }}</td>
                                                <td>{{ $alumno->email }}</td>
                                                <td>
                                                    <a href="{{ route('alumnos.edit', $alumno->AlumnoId) }}" class="btn btn-link p-0 m-0 align-baseline">editar</a>
                                                    | 
                                                    <form method="POST" action="{{ route('lista.destroy', $alumno->AlumnoId) }}" style="display:inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="btn btn-link p-0 m-0 align-baseline"
                                                                onclick="return confirm('¿Deseas borrar?')">
                                                            eliminar
                                                        </button>
                                                    </form>

                                                </td> 
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                    </div>
            </div>
        </div>
    </div>
</body>
</html>
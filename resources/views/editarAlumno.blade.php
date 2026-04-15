<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Alumno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2 class="mb-4 text-center">Editar Alumno</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('alumnos.update', $alumno->AlumnoId) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="AlumnoId" class="form-label">ID del Alumno *</label>
                        <input type="number" class="form-control @error('AlumnoId') is-invalid @enderror" id="AlumnoId" name="AlumnoId" value="{{ old('AlumnoId', $alumno->AlumnoId) }}" required>
                        @error('AlumnoId')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Nombre" class="form-label">Nombre *</label>
                        <input type="text" class="form-control @error('Nombre') is-invalid @enderror" id="Nombre" name="Nombre" value="{{ old('Nombre', $alumno->Nombre) }}" required>
                        @error('Nombre')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $alumno->email) }}" required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Dirección" class="form-label">Dirección</label>
                        <input type="text" class="form-control @error('Dirección') is-invalid @enderror" id="Dirección" name="Dirección" value="{{ old('Dirección', $alumno->Dirección) }}">
                        @error('Dirección')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Cuidad" class="form-label">Ciudad</label>
                        <input type="text" class="form-control @error('Cuidad') is-invalid @enderror" id="Cuidad" name="Cuidad" value="{{ old('Cuidad', $alumno->Cuidad) }}">
                        @error('Cuidad')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Estado" class="form-label">Estado</label>
                        <input type="text" class="form-control @error('Estado') is-invalid @enderror" id="Estado" name="Estado" value="{{ old('Estado', $alumno->Estado) }}">
                        @error('Estado')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="CodPos" class="form-label">Código Postal</label>
                        <input type="text" class="form-control @error('CodPos') is-invalid @enderror" id="CodPos" name="CodPos" value="{{ old('CodPos', $alumno->CodPos) }}">
                        @error('CodPos')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('vistaAlumnos') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Actualizar Alumno</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
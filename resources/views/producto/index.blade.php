@extends('producto.layout')

@section('content')
<div class="container">
    <h2 class="text-center mt-5 mb-3">Administrador de productos</h2>

    <div class="card">

        <div class="card-body">
            @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    <b>{{ $message }}</b>
                </div>
            @endif

            <table class="table table-bordered">
                <tr>
                    <th>Nserie</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                </tr>

                @foreach ($productos as $producto)
                    <tr>
                        <td>{{ $producto->Nserie }}</td>
                        <td>{{ $producto->Nombre }}</td>
                        <td>{{ $producto->Descripcion }}</td>
                        <td>{{ $producto->Precio }}</td>
                        <td>{{ $producto->Stock }}</td>
                        <td>
                            <form action="{{ route('productos.destroy', $producto->id) }}" method="POST">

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
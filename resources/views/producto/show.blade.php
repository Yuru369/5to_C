@extends('producto.layout') 
@section('content')
    <div class="container">
        <h2 class="text-center mt-5 mb-3">Lista de Productos</h2>
        <div class="card">
            <div class="card-header">
                <a class="btn btn-outline-info float-right" href="{{ route('productos.index') }}"> 
                    Ver todos los productos
                </a>
            </div>
            <div class="card-body">
                <b class="text-muted">Nserie:</b>
               <p>{{$producto->Nserie}}</p>
               <b class="text-muted">Nombre:</b>
               <p>{{$producto->Nombre}}</p>
               <b class="text-muted">Descripción:</b>
               <p>{{$producto->Descripcion}}</p>
               <b class="text-muted">Precio:</b>
               <p>{{$producto->Precio}}</p>
               <b class="text-muted">Stock:</b>
               <p>{{$producto->Stock}}</p>
            </div>
        </div>
    </div>
@endsection
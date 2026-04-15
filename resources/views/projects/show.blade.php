@extends('projects.layout') 
@section('content')
    <div class="container">
        <h2 class="text-center mt-5 mb-3">Lista de Proyectos</h2>
        <div class="card">
            <div class="card-header">
                <a class="btn btn-outline-info float-right" href="{{ route('projects.index') }}"> 
                    Ver todos los proyectos
                </a>
            </div>
            <div class="card-body">
               <b class="text-muted">Nombre:</b>
               <p>{{$project->name}}</p>
               <b class="text-muted">Descripción:</b>
               <p>{{$project->description}}</p>
            </div>
        </div>
    </div>
@endsection
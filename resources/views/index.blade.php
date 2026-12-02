@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Biblioteca de barrio — Minibiblioteca</div>
            <div class="card-body">
                <p class="lead">Bienvenido a la biblioteca de barrio. Consulta y gestiona el catálogo local de autores y libros.</p>

                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.index') }}" class="btn btn-primary">Ir al panel de administración</a>
                    @else
                        <p class="text-muted mb-0">Has iniciado sesión como {{ auth()->user()->name }}.</p>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Iniciar sesión</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
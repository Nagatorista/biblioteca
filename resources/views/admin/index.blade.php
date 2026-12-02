@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Panel de administración</div>
            <div class="card-body">
                <p>Resumen actual del catálogo:</p>
                <ul>
                    <li><strong>Autores registrados:</strong> {{ $totalAutores }}</li>
                    <li><strong>Libros registrados:</strong> {{ $totalLibros }}</li>
                </ul>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('autor.index') }}" class="btn btn-primary">Ver autores</a>
                    <a href="{{ route('autor.create') }}" class="btn btn-outline-primary">Nuevo autor</a>
                    <a href="{{ route('libro.index') }}" class="btn btn-secondary">Ver libros</a>
                    <a href="{{ route('libro.create') }}" class="btn btn-outline-secondary">Nuevo libro</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
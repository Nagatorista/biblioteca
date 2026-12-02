@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Libros</h1>
    <a href="{{ route('libro.create') }}" class="btn btn-primary">Nuevo libro</a>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>ISBN</th>
                    <th>Año</th>
                    <th>Páginas</th>
                    <th>Sinopsis</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($libros as $libro)
                    <tr>
                        <td>{{ $libro->titulo }}</td>
                        <td>{{ $libro->autor->nombre . ' ' . $libro->autor->apellidos }}</td>
                        <td>{{ $libro->isbn }}</td>
                        <td>{{ $libro->anio_publicacion }}</td>
                        <td>{{ $libro->paginas ?? '—' }}</td>
                        <td>{{ $libro->sinopsis ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No hay libros registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Nuevo libro</div>
            <div class="card-body">
                @if ($autores->isEmpty())
                    <div class="alert alert-warning">
                        No hay autores registrados todavía. Debes dar de alta un autor antes de registrar un libro.
                    </div>
                    <a href="{{ route('autor.create') }}" class="btn btn-primary">Dar de alta un autor</a>
                @else
                    <form action="{{ route('libro.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="autor_id" class="form-label">Autor *</label>
                            <select name="autor_id" id="autor_id" class="form-select @error('autor_id') is-invalid @enderror">
                                <option value="">Selecciona un autor</option>
                                @foreach ($autores as $autor)
                                    <option value="{{ $autor->id }}" @selected(old('autor_id') == $autor->id)>
                                        {{ $autor->apellidos }}, {{ $autor->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('autor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="titulo" class="form-label">Título *</label>
                            <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}"
                                   class="form-control @error('titulo') is-invalid @enderror">
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="isbn" class="form-label">ISBN (10 o 13 dígitos sin guiones) *</label>
                            <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}"
                                   class="form-control @error('isbn') is-invalid @enderror">
                            @error('isbn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="anio_publicacion" class="form-label">Año de publicación *</label>
                            <input type="number" name="anio_publicacion" id="anio_publicacion" value="{{ old('anio_publicacion') }}"
                                   class="form-control @error('anio_publicacion') is-invalid @enderror">
                            @error('anio_publicacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="paginas" class="form-label">Páginas</label>
                            <input type="number" name="paginas" id="paginas" value="{{ old('paginas') }}"
                                   class="form-control @error('paginas') is-invalid @enderror">
                            @error('paginas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="sinopsis" class="form-label">Sinopsis</label>
                            <textarea name="sinopsis" id="sinopsis" rows="4"
                                      class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>
                            @error('sinopsis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar libro</button>
                        <a href="{{ route('libro.index') }}" class="btn btn-link">Volver al listado</a>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
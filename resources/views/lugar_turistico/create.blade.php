@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Nuevo Lugar Turístico</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('lugar_turistico.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre_lugar" class="form-label">Nombre del Lugar</label>
            <input type="text" name="nombre_lugar" id="nombre_lugar" class="form-control" value="{{ old('nombre_lugar') }}" required>
        </div>

        <div class="mb-3">
            <label for="id_provincia" class="form-label">Provincia</label>
            <select name="id_provincia" id="id_provincia" class="form-select" required>
                <option value="">Seleccione una provincia</option>
                @foreach($provincias as $provincia)
                    <option value="{{ $provincia->id_provincia }}" {{ old('id_provincia') == $provincia->id_provincia ? 'selected' : '' }}>
                        {{ $provincia->nombre_provincia }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="id_tipo" class="form-label">Tipo de Atracción</label>
            <select name="id_tipo" id="id_tipo" class="form-select" required>
                <option value="">Seleccione un tipo</option>
                @foreach($tipos as $tipo)
                    <option value="{{ $tipo->id_tipo }}" {{ old('id_tipo') == $tipo->id_tipo ? 'selected' : '' }}>
                        {{ $tipo->nombre_tipo }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="latitud" class="form-label">Latitud</label>
            <input type="text" name="latitud" id="latitud" class="form-control" value="{{ old('latitud') }}" required>
        </div>

        <div class="mb-3">
            <label for="longitud" class="form-label">Longitud</label>
            <input type="text" name="longitud" id="longitud" class="form-control" value="{{ old('longitud') }}" required>
        </div>

        <div class="mb-3">
            <label for="anio_creacion" class="form-label">Año de Creación</label>
            <input type="text" name="anio_creacion" id="anio_creacion" class="form-control" value="{{ old('anio_creacion') }}">
        </div>

        <div class="mb-3">
            <label for="accesibilidad" class="form-label">Accesibilidad</label>
            <input type="text" name="accesibilidad" id="accesibilidad" class="form-control" value="{{ old('accesibilidad') }}">
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control">{{ old('descripcion') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('lugar_turistico.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection

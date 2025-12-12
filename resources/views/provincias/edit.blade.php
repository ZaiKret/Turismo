@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Provincia</h1>

    <a href="{{ route('provincias.index') }}" class="btn btn-secondary mb-3">Volver</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('provincias.update', $provincia->id_provincia) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nombre_provincia" class="form-label">Nombre Provincia</label>
            <input type="text" name="nombre_provincia" class="form-control" id="nombre_provincia" 
                value="{{ old('nombre_provincia', $provincia->nombre_provincia) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection

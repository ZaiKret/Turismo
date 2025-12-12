@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nuevo Tipo de Atracción</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tipo_atraccion.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nombre_tipo" class="form-label">Nombre del Tipo</label>
            <input type="text" name="nombre_tipo" class="form-control" value="{{ old('nombre_tipo') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('tipo_atraccion.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Tipo de Atracción</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tipo_atraccion.update', $tipo->id_tipo) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nombre_tipo" class="form-label">Nombre del Tipo</label>
            <input type="text" name="nombre_tipo" class="form-control" value="{{ old('nombre_tipo', $tipo->nombre_tipo) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('tipo_atraccion.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection

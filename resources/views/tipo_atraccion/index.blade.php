@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tipos de Atracción</h1>
    <a href="{{ route('tipo_atraccion.create') }}" class="btn btn-primary mb-3">Nuevo Tipo</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Tipo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tipos as $tipo)
            <tr>
                <td>{{ $tipo->id_tipo }}</td>
                <td>{{ $tipo->nombre_tipo }}</td>
                <td>
                    <a href="{{ route('tipo_atraccion.edit', $tipo->id_tipo) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('tipo_atraccion.destroy', $tipo->id_tipo) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Desea eliminar este tipo?')" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">No hay tipos de atracción registrados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

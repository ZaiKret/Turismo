@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Lugares Turísticos</h1>
    <a href="{{ route('lugar_turistico.create') }}" class="btn btn-primary mb-3">Nuevo Lugar Turístico</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Lugar</th>
                <th>Provincia</th>
                <th>Tipo de Atracción</th>
                <th>Latitud</th>
                <th>Longitud</th>
                <th>Año de Creación</th>
                <th>Accesibilidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lugares as $lugar)
            <tr>
                <td>{{ $lugar->id_lugar }}</td>
                <td>{{ $lugar->nombre_lugar }}</td>
                <td>{{ $lugar->provincia->nombre_provincia ?? 'N/A' }}</td>
                <td>{{ $lugar->tipo->nombre_tipo ?? 'N/A' }}</td>
                <td>{{ $lugar->latitud }}</td>
                <td>{{ $lugar->longitud }}</td>
                <td>{{ $lugar->anio_creacion }}</td>
                <td>{{ $lugar->accesibilidad }}</td>
                <td>
                    <a href="{{ route('lugar_turistico.edit', $lugar->id_lugar) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('lugar_turistico.destroy', $lugar->id_lugar) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Desea eliminar este lugar turístico?')" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">No hay lugares turísticos registrados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

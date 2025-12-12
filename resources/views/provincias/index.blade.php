@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white mb-0">
                <i class="fa fa-flag"></i> Provincias
            </h2>

            <a href="{{ route('provincias.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Nueva Provincia
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-striped table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Provincia</th>
                        <th style="width: 180px;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($provincias as $provincia)
                    <tr>
                        <td>{{ $provincia->id_provincia }}</td>
                        <td>{{ $provincia->nombre_provincia }}</td>
                        <td>
                            <a href="{{ route('provincias.edit', $provincia->id_provincia) }}"
                               class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i> Editar
                            </a>

                            <form action="{{ route('provincias.destroy', $provincia->id_provincia) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar esta provincia?')" class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-muted py-3">No hay provincias registradas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection

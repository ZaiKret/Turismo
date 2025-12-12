@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Provincia: {{ $provincia->nombre_provincia }}</h1>
    <p>ID: {{ $provincia->id_provincia }}</p>
    <a href="{{ route('provincias.index') }}" class="btn btn-primary">Volver al listado</a>
</div>
@endsection

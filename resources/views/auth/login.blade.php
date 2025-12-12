@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Iniciar Sesión</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="formLogin" action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Ingresar</button>

        <p class="mt-3">
            ¿No tienes cuenta? 
            <a href="{{ route('register') }}">Regístrate aquí</a>
        </p>
    </form>
</div>

{{-- VALIDACIÓN --}}
<script>
$(document).ready(function () {

    $("#formLogin").validate({
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true
            }
        },
        messages: {
            email: {
                required: "El correo es obligatorio.",
                email: "Debe ser un correo válido."
            },
            password: {
                required: "La contraseña es obligatoria."
            }
        },
        errorClass: "text-danger",
        errorElement: "small"
    });

});
</script>
@endsection

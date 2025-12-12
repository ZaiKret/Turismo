@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Registro de Usuario</h1>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Mensajes de error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form id="formRegister" action="{{ route('register') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Confirmar Contraseña</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Registrarse</button>
        <a href="{{ route('login') }}" class="btn btn-link">Ya tengo cuenta</a>
    </form>
</div>

{{-- VALIDACIÓN --}}
<script>
$(document).ready(function () {

    $("#formRegister").validate({
        rules: {
            name: {
                required: true,
                minlength: 3
            },
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 5
            },
            password_confirmation: {
                required: true,
                equalTo: "input[name='password']"
            }
        },
        messages: {
            name: {
                required: "El nombre es obligatorio.",
                minlength: "Debe tener al menos 3 caracteres."
            },
            email: {
                required: "El correo es obligatorio.",
                email: "Introduce un correo válido."
            },
            password: {
                required: "La contraseña es obligatoria.",
                minlength: "Debe tener al menos 5 caracteres."
            },
            password_confirmation: {
                required: "Debes confirmar la contraseña.",
                equalTo: "Las contraseñas no coinciden."
            }
        },
        errorClass: "text-danger",
        errorElement: "small",
    });

});
</script>
@endsection

@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')

<style>
    body {
        background-color: #f3f4f6;
    }

    .card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        max-width: 450px;
        margin: 40px auto;
    }

    .titulo {
        text-align: center;
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 25px;
        color: #1f2937;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .label {
        display: block;
        font-size: 14px;
        margin-bottom: 6px;
        color: #374151;
        font-weight: 500;
    }

    .input-custom {
        width: 100%;
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        outline: none;
        transition: 0.3s;
    }

    .input-custom:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(96,165,250,0.2);
    }

    .btn-azul {
        background-color: #60a5fa;
        color: white;
        padding: 10px 22px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-azul:hover {
        background-color: #3b82f6;
    }

    .link-azul {
        color: #3b82f6;
        text-decoration: none;
        font-size: 14px;
    }

    .link-azul:hover {
        text-decoration: underline;
    }

    .error {
        color: #ef4444;
        font-size: 13px;
        margin-top: 5px;
    }

    .acciones {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 25px;
    }

    .status {
        background-color: #d1fae5;
        color: #065f46;
        padding: 10px;
        border-radius: 6px;
        font-size: 14px;
        margin-bottom: 15px;
    }
</style>

<div class="card">
    
    <div class="titulo">
        Iniciar Sesión
    </div>

    {{-- Mensaje de estado --}}
    @if (session('status'))
        <div class="status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="form-group">
            <label class="label">Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   class="input-custom">

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Contraseña -->
        <div class="form-group">
            <label class="label">Contraseña</label>
            <input type="password"
                   name="password"
                   required
                   class="input-custom">

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Recordarme -->
        <div style="margin-top: 10px;">
            <label style="font-size: 14px; color: #374151;">
                <input type="checkbox" name="remember">
                Recordarme
            </label>
        </div>

        <!-- Acciones -->
        <div class="acciones">
            
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="link-azul">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif

            <button type="submit" class="btn-azul">
                Ingresar
            </button>
        </div>

        <!-- Registro -->
        <div style="text-align:center; margin-top:20px;">
            <a href="{{ route('register') }}" class="link-azul">
                ¿No tienes cuenta? Crear una
            </a>
        </div>

    </form>
</div>

@endsection
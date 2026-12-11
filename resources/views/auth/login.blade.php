@extends('layouts.guest')

@section('title', 'Iniciar sesión')
@section('heading', 'Bienvenido de nuevo')
@section('subheading', 'Inicia sesión para entrar a tu panel de control')

@section('content')
  <form method="POST" action="{{ route('login.post') }}" novalidate>
    @csrf

    <div class="mb-3">
      <label for="email" class="form-label small fw-medium">Correo electrónico</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" id="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               placeholder="nombre@correo.com" autocomplete="email" required autofocus>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label small fw-medium">Contraseña</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="••••••••" autocomplete="current-password" required>
        <button type="button" class="btn btn-outline-secondary" data-toggle-password="#password" aria-label="Mostrar contraseña">
          <i class="bi bi-eye"></i>
        </button>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label small" for="remember">Recordarme</label>
      </div>
      <a href="#" class="small text-decoration-none">¿Olvidaste tu contraseña?</a>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">Iniciar sesión</button>

    <p class="text-center small text-body-secondary mt-4 mb-0">
      ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-decoration-none fw-medium">Regístrate</a>
    </p>
  </form>
@endsection

@extends('layouts.guest')

@section('title', 'Registrarse')
@section('heading', 'Crea tu cuenta')
@section('subheading', 'Empieza a usar tu panel de control en minutos')

@section('content')
  <form method="POST" action="{{ route('register.post') }}" novalidate>
    @csrf

    <div class="mb-3">
      <label for="name" class="form-label small fw-medium">Nombre completo</label>
      <input type="text" id="name" name="name" value="{{ old('name') }}"
             class="form-control @error('name') is-invalid @enderror" autocomplete="name" required autofocus>
      @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label for="email" class="form-label small fw-medium">Correo electrónico</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}"
             class="form-control @error('email') is-invalid @enderror" autocomplete="email" required>
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label for="password" class="form-label small fw-medium">Contraseña</label>
      <div class="input-group">
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
        <button type="button" class="btn btn-outline-secondary" data-toggle-password="#password" aria-label="Mostrar contraseña">
          <i class="bi bi-eye"></i>
        </button>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="form-text">Mínimo 8 caracteres.</div>
    </div>

    <div class="mb-4">
      <label for="password_confirmation" class="form-label small fw-medium">Confirmar contraseña</label>
      <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">Registrarse</button>

    <p class="text-center small text-body-secondary mt-4 mb-0">
      ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-decoration-none fw-medium">Inicia sesión</a>
    </p>
  </form>
@endsection

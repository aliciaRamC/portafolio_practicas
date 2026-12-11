<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Panel de control') · {{ config('app.name', 'Violeta Admin') }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/violeta.css') }}" rel="stylesheet">
  @stack('styles')
</head>
<body>
  @include('partials.sidebar')

  <div class="main">
    @include('partials.topbar')

    <div class="content">
      <div class="page-header mb-4">
        <h5>@yield('page-title', 'Predeterminado')</h5>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
            @yield('breadcrumb')
          </ol>
        </nav>
      </div>

      @if (session('status'))
        <div class="alert alert-primary alert-dismissible fade show" role="alert">
          {{ session('status') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
      @endif

      @yield('content')
    </div>

    <footer class="footer">
      <span>{{ config('app.name', 'Violeta Admin') }}, creado con <i class="bi bi-heart-fill text-violet"></i> para una presencia web más fluida.</span>
      <span>Hecho con Laravel y Bootstrap 5</span>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/dashboard.js') }}"></script>
  @stack('scripts')
</body>
</html>

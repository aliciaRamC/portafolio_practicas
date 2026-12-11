<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title') · {{ config('app.name', 'Violeta Admin') }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/violeta.css') }}" rel="stylesheet">
</head>
<body>
  <main class="auth-wrap">
    <div class="card auth-card">
      <div class="text-center mb-4">
        <div class="brand-logo mx-auto mb-3 d-grid" style="width:52px;height:52px;border-radius:14px;place-items:center;background:linear-gradient(135deg,var(--violet-400),var(--accent-teal));color:#fff;font-size:1.6rem">
          <i class="bi bi-graph-up-arrow"></i>
        </div>
        <h4 class="mb-1">@yield('heading')</h4>
        <p class="text-body-secondary small mb-0">@yield('subheading')</p>
      </div>
      @yield('content')
    </div>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>

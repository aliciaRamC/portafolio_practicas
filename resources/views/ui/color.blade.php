@extends('layouts.app')
@section('title', 'Color')
@section('page-title', 'Color')
@section('breadcrumb')
  <li class="breadcrumb-item">Componentes</li>
  <li class="breadcrumb-item active">Color</li>
@endsection

@section('content')
{{-- 🎨 Paleta de Colores --}}
<div class="card mb-4 border-0 shadow-sm">
  <div class="card-header bg-white border-bottom py-3">
    <h6 class="mb-0 fw-semibold">🎨 Paleta de Colores — Violeta</h6>
  </div>
  <div class="card-body">
    <div class="row g-3">
      @foreach ([50,100,200,300,400,500,600,700,800,900] as $n)
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
          <div class="rounded-3 shadow-sm mb-2" style="height: 80px; background: var(--violet-{{ $n }});"></div>
          <div class="d-flex justify-content-between align-items-center">
            <span class="small fw-semibold">violet-{{ $n }}</span>
            <span class="small text-muted" style="font-size: 0.7rem;">var(--violet-{{ $n }})</span>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>

<div class="row g-4">
  {{-- 🔘 Botones --}}
  <div class="col-lg-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-semibold">🔘 Botones</h6>
      </div>
      <div class="card-body">
        <h6 class="fw-semibold mb-3 small text-muted">Botones sólidos</h6>
        <div class="d-flex flex-wrap gap-2 mb-4">
          <button class="btn btn-primary">Primario</button>
          <button class="btn btn-secondary">Secundario</button>
          <button class="btn btn-success">Éxito</button>
          <button class="btn btn-info">Información</button>
          <button class="btn btn-warning">Advertencia</button>
          <button class="btn btn-danger">Peligro</button>
          <button class="btn btn-dark">Oscuro</button>
        </div>

        <h6 class="fw-semibold mb-3 small text-muted">Botones con contorno</h6>
        <div class="d-flex flex-wrap gap-2 mb-4">
          <button class="btn btn-outline-primary">Primario</button>
          <button class="btn btn-outline-secondary">Secundario</button>
          <button class="btn btn-outline-success">Éxito</button>
          <button class="btn btn-outline-info">Información</button>
          <button class="btn btn-outline-warning">Advertencia</button>
          <button class="btn btn-outline-danger">Peligro</button>
          <button class="btn btn-outline-dark">Oscuro</button>
        </div>

        <h6 class="fw-semibold mb-3 small text-muted">Botones de tamaño</h6>
        <div class="d-flex flex-wrap gap-2 align-items-center">
          <button class="btn btn-primary btn-sm">Pequeño</button>
          <button class="btn btn-primary">Normal</button>
          <button class="btn btn-primary btn-lg">Grande</button>
        </div>
      </div>
    </div>
  </div>

  {{-- ⚠️ Alertas --}}
  <div class="col-lg-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-semibold">⚠️ Alertas</h6>
      </div>
      <div class="card-body">
        <div class="alert alert-primary mb-2">
          <strong>ℹ️ Información:</strong> Esta es una alerta de información.
        </div>
        <div class="alert alert-success mb-2">
          <strong>✅ Éxito:</strong> La operación se completó correctamente.
        </div>
        <div class="alert alert-warning mb-2">
          <strong>⚠️ Advertencia:</strong> Revisa los datos antes de continuar.
        </div>
        <div class="alert alert-danger mb-0">
          <strong>❌ Error:</strong> Ocurrió un problema al procesar tu solicitud.
        </div>
      </div>
    </div>
  </div>

  {{-- 🏷️ Etiquetas / Badges --}}
  <div class="col-lg-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-semibold">🏷️ Etiquetas — Badges</h6>
      </div>
      <div class="card-body">
        <h6 class="fw-semibold mb-3 small text-muted">Estándar</h6>
        <div class="d-flex flex-wrap gap-2 mb-4">
          <span class="badge bg-primary">Primario</span>
          <span class="badge bg-secondary">Secundario</span>
          <span class="badge bg-success">Éxito</span>
          <span class="badge bg-info">Info</span>
          <span class="badge bg-warning text-dark">Advertencia</span>
          <span class="badge bg-danger">Peligro</span>
          <span class="badge bg-dark">Oscuro</span>
        </div>

        <h6 class="fw-semibold mb-3 small text-muted">Con contorno</h6>
        <div class="d-flex flex-wrap gap-2 mb-4">
          <span class="badge rounded-pill bg-light border text-primary border-primary">Primario</span>
          <span class="badge rounded-pill bg-light border text-success border-success">Éxito</span>
          <span class="badge rounded-pill bg-light border text-warning border-warning">Advertencia</span>
          <span class="badge rounded-pill bg-light border text-danger border-danger">Peligro</span>
        </div>

        <h6 class="fw-semibold mb-3 small text-muted">Forma de píldora</h6>
        <div class="d-flex flex-wrap gap-2">
          <span class="badge rounded-pill bg-primary">1</span>
          <span class="badge rounded-pill bg-secondary">5</span>
          <span class="badge rounded-pill bg-success">9+</span>
          <span class="badge rounded-pill bg-danger">3</span>
          <span class="badge rounded-pill" style="background: var(--violet-600);">Nuevo</span>
        </div>
      </div>
    </div>
  </div>

  {{-- 📦 Colores de Fondo Utilitarios --}}
  <div class="col-lg-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-semibold">📦 Colores de Fondo</h6>
      </div>
      <div class="card-body">
        <div class="row g-2">
          <div class="col-6">
            <div class="p-3 rounded-3 text-white text-center" style="background: var(--violet-600);">violet-600</div>
          </div>
          <div class="col-6">
            <div class="p-3 rounded-3 text-white text-center bg-primary">primary</div>
          </div>
          <div class="col-6">
            <div class="p-3 rounded-3 text-dark text-center bg-light border">light</div>
          </div>
          <div class="col-6">
            <div class="p-3 rounded-3 text-white text-center bg-dark">dark</div>
          </div>
          <div class="col-6">
            <div class="p-3 rounded-3 text-center" style="background: var(--violet-50);">violet-50</div>
          </div>
          <div class="col-6">
            <div class="p-3 rounded-3 text-center" style="background: var(--violet-100);">violet-100</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


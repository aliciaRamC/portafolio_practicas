@extends('layouts.app')
@section('title', 'Tipografía')
@section('page-title', 'Tipografía')
@section('breadcrumb')
  <li class="breadcrumb-item">Componentes</li>
  <li class="breadcrumb-item active">Tipografía</li>
@endsection

@section('content')
<div class="row g-4">
  {{-- 📝 Encabezados --}}
  <div class="col-lg-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-semibold">📝 Encabezados</h6>
      </div>
      <div class="card-body">
        <div class="border-bottom pb-2 mb-3">
          <h1 class="mb-1">Encabezado H1 <small class="text-muted fs-6">· 2.5rem</small></h1>
        </div>
        <div class="border-bottom pb-2 mb-3">
          <h2 class="mb-1">Encabezado H2 <small class="text-muted fs-6">· 2rem</small></h2>
        </div>
        <div class="border-bottom pb-2 mb-3">
          <h3 class="mb-1">Encabezado H3 <small class="text-muted fs-6">· 1.75rem</small></h3>
        </div>
        <div class="border-bottom pb-2 mb-3">
          <h4 class="mb-1">Encabezado H4 <small class="text-muted fs-6">· 1.5rem</small></h4>
        </div>
        <div class="border-bottom pb-2 mb-3">
          <h5 class="mb-1">Encabezado H5 <small class="text-muted fs-6">· 1.25rem</small></h5>
        </div>
        <h6 class="mb-0">Encabezado H6 <small class="text-muted">· 1rem</small></h6>
      </div>
    </div>
  </div>

  {{-- ✏️ Estilos de Texto --}}
  <div class="col-lg-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-semibold">✏️ Estilos de Texto</h6>
      </div>
      <div class="card-body">
        <p class="lead mb-3">Este es un párrafo destacado usando la clase <code>.lead</code> para mayor énfasis.</p>

        <p class="mb-2">Texto normal con <strong>negrita</strong>, <em>cursiva</em>, <u>subrayado</u>, <mark>resaltado</mark> y <a href="#" class="text-decoration-none border-bottom border-violet-primary">enlace</a>.</p>

        <p class="text-body-secondary mb-3">Texto secundario con menor contraste para información complementaria.</p>

        <blockquote class="blockquote border-start border-4 border-violet-primary ps-3 py-1 mb-3 rounded-end">
          <p class="mb-1 fst-italic">"La educación es el arma más poderosa para cambiar el mundo."</p>
          <footer class="blockquote-footer mb-0">Nelson Mandela</footer>
        </blockquote>

        <hr class="my-3" style="border-color: var(--violet-100);">

        <h6 class="fw-semibold mb-2">Pesos de fuente</h6>
        <p class="mb-1 fw-light">Peso ligero (300)</p>
        <p class="mb-1 fw-normal">Peso normal (400)</p>
        <p class="mb-1 fw-medium">Peso medio (500)</p>
        <p class="mb-1 fw-semibold">Seminegrita (600)</p>
        <p class="mb-0 fw-bold">Negrita (700)</p>
      </div>
    </div>
  </div>

  {{-- 🔤 Alineación y Transformación --}}
  <div class="col-lg-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-semibold">🔤 Alineación y Transformación</h6>
      </div>
      <div class="card-body">
        <h6 class="fw-semibold mb-2">Alineación</h6>
        <p class="text-start border-bottom pb-2 mb-2 text-sm">Texto a la izquierda (predeterminado)</p>
        <p class="text-center border-bottom pb-2 mb-2">Texto centrado</p>
        <p class="text-end border-bottom pb-2 mb-2">Texto a la derecha</p>

        <h6 class="fw-semibold mb-2 mt-4">Transformación</h6>
        <p class="text-lowercase mb-1">Todo en minúsculas</p>
        <p class="text-uppercase mb-1">todo en mayúsculas</p>
        <p class="text-capitalize mb-0">primera letra de cada palabra en mayúscula</p>
      </div>
    </div>
  </div>

  {{-- 🎨 Colores de Texto --}}
  <div class="col-lg-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-semibold">🎨 Colores de Texto</h6>
      </div>
      <div class="card-body">
        <p class="text-primary mb-1">Texto principal — <code>.text-primary</code></p>
        <p class="text-secondary mb-1">Texto secundario — <code>.text-secondary</code></p>
        <p class="text-success mb-1">Texto éxito — <code>.text-success</code></p>
        <p class="text-info mb-1">Texto información — <code>.text-info</code></p>
        <p class="text-warning mb-1">Texto advertencia — <code>.text-warning</code></p>
        <p class="text-danger mb-1">Texto peligro — <code>.text-danger</code></p>
        <p class="text-dark mb-1">Texto oscuro — <code>.text-dark</code></p>
        <p class="text-muted mb-0">Texto atenuado — <code>.text-muted</code></p>
      </div>
    </div>
  </div>

  {{-- 📏 Tamaños de Texto --}}
  <div class="col-lg-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-semibold">📏 Tamaños de Texto</h6>
      </div>
      <div class="card-body">
        <p class="fs-1 mb-1">fs-1 · Muy grande</p>
        <p class="fs-2 mb-1">fs-2 · Extra grande</p>
        <p class="fs-3 mb-1">fs-3 · Grande</p>
        <p class="fs-4 mb-1">fs-4 · Mediano</p>
        <p class="fs-5 mb-1">fs-5 · Normal</p>
        <p class="fs-6 mb-3">fs-6 · Pequeño</p>

        <h6 class="fw-semibold mb-2">Tamaños pequeños</h6>
        <p class="small mb-1">Texto pequeño — <code>.small</code></p>
        <p class="x-small mb-0" style="font-size: 0.7rem;">Texto muy pequeño</p>
      </div>
    </div>
  </div>

  {{-- ⚡ Listas y Código --}}
  <div class="col-lg-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-semibold">⚡ Listas y Código</h6>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-sm-6">
            <h6 class="fw-semibold mb-2">Lista ordenada</h6>
            <ol class="ps-3 mb-3">
              <li>Primer elemento</li>
              <li>Segundo elemento</li>
              <li>Tercer elemento</li>
            </ol>
          </div>
          <div class="col-sm-6">
            <h6 class="fw-semibold mb-2">Lista sin orden</h6>
            <ul class="ps-3 mb-3">
              <li>Elemento uno</li>
              <li>Elemento dos</li>
              <li>Elemento tres</li>
            </ul>
          </div>
        </div>

        <h6 class="fw-semibold mb-2">Código</h6>
        <p class="mb-1">Código en línea: <code>const x = 10;</code></p>
        <pre class="bg-light p-3 rounded small mb-0" style="border-left: 3px solid var(--violet-600);">// Bloque de código
function saludo() {
  return "¡Hola, mundo!";
}</pre>
      </div>
    </div>
  </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Página de ejemplo')
@section('page-title', 'Página de ejemplo')
@section('breadcrumb')
  <li class="breadcrumb-item active">Página de ejemplo</li>
@endsection

@section('content')
<div class="card">
  <div class="card-header">Formulario de ejemplo</div>
  <div class="card-body">
    <form class="row g-3">
      <div class="col-md-6"><label class="form-label small">Nombre</label><input class="form-control"></div>
      <div class="col-md-6"><label class="form-label small">Correo</label><input type="email" class="form-control"></div>
      <div class="col-md-4">
        <label class="form-label small">País</label>
        <select class="form-select"><option>México</option><option>Colombia</option><option>España</option></select>
      </div>
      <div class="col-12">
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="sw" checked><label class="form-check-label" for="sw">Recibir notificaciones</label></div>
      </div>
      <div class="col-12"><button class="btn btn-primary">Guardar</button> <button type="reset" class="btn btn-light">Cancelar</button></div>
    </form>
  </div>
</div>
@endsection

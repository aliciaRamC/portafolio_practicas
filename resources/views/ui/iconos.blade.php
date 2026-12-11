@extends('layouts.app')
@section('title', 'Iconos')
@section('page-title', 'Iconos')
@section('breadcrumb')
  <li class="breadcrumb-item">Componentes</li>
  <li class="breadcrumb-item active">Iconos</li>
@endsection

@section('content')
@php
  $iconos = [
    // 🏠 Navegación y Generales
    'house-door', 'house', 'window', 'layout-sidebar', 'layout-text-sidebar-reverse', 'grid', 'grid-3x3', 'list', 'list-ul', 'list-ol', 'menu-app', 'three-dots', 'three-dots-vertical', 'arrow-left', 'arrow-right', 'arrow-up', 'arrow-down', 'chevron-left', 'chevron-right', 'chevron-up', 'chevron-down', 'escape', 'back', 'forward',

    // 👤 Usuarios y Perfiles
    'person', 'person-fill', 'people', 'people-fill', 'person-add', 'person-check', 'person-x', 'person-lines-fill', 'person-badge', 'person-exclamation', 'shield-person',

    // 🔒 Seguridad y Configuración
    'gear', 'gear-fill', 'gear-wide-connected', 'sliders', 'sliders2', 'lock', 'lock-fill', 'unlock', 'unlock-fill', 'shield-check', 'shield-exclamation', 'shield-x', 'shield-lock', 'key', 'key-fill', 'fingerprint', 'eye', 'eye-slash',

    // 🔔 Notificaciones y Comunicación
    'bell', 'bell-fill', 'bell-ring', 'envelope', 'envelope-fill', 'envelope-open', 'chat-dots', 'chat', 'chat-quote', 'send', 'inbox', 'inbox-fill', 'megaphone', 'mic', 'mic-mute', 'volume-up', 'volume-mute',

    // 🔍 Búsqueda y Elementos Básicos
    'search', 'search-heart', 'x-circle', 'x-circle-fill', 'check-circle', 'check-circle-fill', 'info-circle', 'exclamation-circle', 'question-circle', 'plus-circle', 'dash-circle', 'plus', 'dash', 'x', 'check',

    // 📊 Gráficas y Estadísticas
    'graph-up', 'graph-down', 'bar-chart', 'bar-chart-fill', 'pie-chart', 'pie-chart-fill', 'activity', 'clock-history', 'clock', 'alarm', 'calendar', 'calendar-event', 'calendar-check', 'calendar-x',

    // 📁 Archivos, Documentos y Medios
    'folder', 'folder-fill', 'folder-plus', 'folder-open', 'file-earmark-text', 'file-earmark-image', 'file-earmark-pdf', 'file-earmark-code', 'file-earmark-zip', 'file-earmark', 'files', 'file-text', 'file-image', 'file-pdf', 'file-code', 'download', 'download-fill', 'upload', 'upload-fill', 'cloud', 'cloud-arrow-up', 'cloud-arrow-down', 'cloud-check', 'cloud-x',

    // 🖼️ Imágenes, Diseño y Multimedia
    'image', 'image-fill', 'images', 'camera', 'camera-fill', 'camera-reels', 'play-circle', 'play-btn', 'pause-circle', 'skip-start', 'skip-end', 'fullscreen', 'aspect-ratio', 'palette', 'brush', 'pencil', 'pencil-fill', 'pen', 'eraser',

    // ❤️ Interacción y Favoritos
    'heart', 'heart-fill', 'heart-half', 'star', 'star-fill', 'star-half', 'bookmark', 'bookmark-fill', 'bookmark-star', 'flag', 'flag-fill', 'tag', 'tags', 'ticket', 'gift', 'gift-fill',

    // 🛒 Comercio y Dinero
    'cart', 'cart-fill', 'cart-plus', 'bag', 'bag-fill', 'credit-card', 'credit-card-2-front', 'cash', 'coin', 'currency-dollar', 'currency-euro', 'currency-pound', 'receipt', 'receipt-cut',

    // 📍 Ubicación y Redes
    'geo-alt', 'geo-alt-fill', 'map', 'map-fill', 'compass', 'compass-fill', 'globe', 'globe2', 'wifi', 'wifi-1', 'wifi-off', 'phone', 'phone-fill', 'telephone', 'link', 'link-45deg', 'share', 'share-fill',

    // ⚡ Acciones y Utilidades
    'trash', 'trash-fill', 'pencil-square', 'pencil-square-fill', 'box-arrow-in-right', 'box-arrow-right', 'box-arrow-left', 'arrow-counterclockwise', 'arrow-clockwise', 'recycle', 'printer', 'print', 'floppy', 'floppy-fill', 'power', 'power-fill', 'sun', 'sun-fill', 'moon', 'moon-fill', 'lightning', 'lightning-fill', 'fire', 'fire-fill', 'bug', 'terminal', 'code-slash', 'braces', 'braces-asterisk', 'github', 'git', 'git-branch', 'git-commit', 'git-pull-request',

    // 📋 Extras útiles
    'book', 'book-fill', 'book-half', 'journal', 'journal-bookmark', 'newspaper', 'newspaper-fill', 'journal-text', 'building', 'building-fill', 'briefcase', 'briefcase-fill', 'bus-front', 'car', 'car-fill', 'bicycle', 'rocket', 'rocket-fill', 'tools', 'tools-fill', 'wrench', 'wrench-adjustable', 'clipboard', 'clipboard-check', 'clipboard-data', 'clipboard-pulse', 'sticky', 'sticky-fill', 'paperclip', 'paperclip-fill', 'justify-left', 'justify-center', 'justify-right', 'type', 'bold', 'italic', 'underline', 'list-task', 'ui-checks', 'ui-checks-grid'
  ];
@endphp

<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <strong>Bootstrap Icons</strong>
    <small class="text-body-secondary">Usa: &lt;i class="bi bi-nombre"&gt;&lt;/i&gt; • Total: {{ count($iconos) }} iconos</small>
  </div>
  <div class="card-body">
    <div class="row g-3 text-center">
      @foreach ($iconos as $i)
        <div class="col-4 col-sm-3 col-md-2 col-xl-1">
          <div class="border rounded-3 py-3 h-100 bg-white hover-bg-light transition-all">
            <i class="bi bi-{{ $i }} fs-4 text-violet-primary"></i>
            <div class="small text-body-secondary mt-2 text-truncate" style="font-size:.68rem">{{ $i }}</div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endsection


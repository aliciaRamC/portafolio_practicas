@extends('layouts.app')

@section('title', 'Panel de control')
@section('page-title', 'Temario Completo')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Panel de control</a></li>
  <li class="breadcrumb-item active" aria-current="page">Temario Completo</li>
@endsection

@section('content')
<style>
    :root {
        --violet-50: #f5f3ff;
        --violet-100: #ede9fe;
        --violet-200: #ddd6fe;
        --violet-300: #c4b5fd;
        --violet-400: #a78bfa;
        --violet-500: #8b5cf6;
        --violet-600: #7c3aed;
        --violet-700: #6d28d9;
        --violet-800: #5b21b6;
        --violet-900: #4c1d95;
        --violet-gradient: linear-gradient(90deg, #7c3aed 0%, #a855f7 100%);
        --teal: #14b8a6;
        --amber: #f59e0b;
        --rose: #ec4899;
    }

    body {
        background-color: var(--violet-50);
        min-height: 100vh;
    }

    .card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 2px 8px rgba(124, 58, 237, 0.06);
        transition: all 0.3s ease;
        overflow: hidden;
        background: #ffffff;
        height: 100%;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(124, 58, 237, 0.12);
    }

    .card-body {
        padding: 1.5rem;
    }

    .text-violet-primary {
        color: var(--violet-600) !important;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .progress {
        height: 8px;
        border-radius: 999px;
        background: var(--violet-100);
        overflow: hidden;
        margin-top: 0.75rem;
    }

    .progress-bar {
        background: var(--violet-gradient);
        border-radius: 999px;
        transition: width 0.6s ease;
    }

    h6 {
        color: var(--violet-900);
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    ul {
        padding-left: 1.25rem;
        margin-bottom: 0;
    }

    ul li {
        font-size: 0.8125rem;
        color: #6b7280;
        line-height: 1.7;
        margin-bottom: 0.25rem;
    }

    .percentage {
        font-size: 0.875rem;
        color: #9ca3af;
        font-weight: 500;
    }

    .breadcrumb-item a {
        color: var(--violet-600);
        text-decoration: none;
    }
    .breadcrumb-item a:hover {
        color: var(--violet-800);
        text-decoration: underline;
    }

    .section-divider {
        margin: 2rem 0 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid var(--violet-100);
    }

    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--violet-700);
    }

    .temario-item {
        transition: all 0.25s ease;
    }
    .temario-item:hover {
        background-color: var(--violet-50) !important;
    }

    /* Responsivo */
    .row.g-4 {
        --bs-gutter-x: 1.25rem;
        --bs-gutter-y: 1.25rem;
    }

    @media (max-width: 576px) {
        .card-body { padding: 1.25rem; }
    }
</style>

{{-- 📚 UNIDADES DEL PORTAFOLIO --}}
<h5 class="section-title section-divider">📚 Unidades del Portafolio</h5>
<div class="row g-4">
    {{-- Unidad 1 --}}
    <div class="col-md-6 col-xl-4">
        <a href="{{ route('unidad.show', 1) }}" class="text-decoration-none">
            <div class="card h-100">
                <div class="card-body">
                    <h6>📚 Unidad 1</h6>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-violet-primary">Fundamentos</span>
                        <span class="percentage">100%</span>
                    </div>
                    <ul>
                        <li>Conocimientos previos: PHP, HTML, CSS, JS, SQL</li>
                        <li>Instalación de Composer y Laravel</li>
                        <li>Estructura de carpetas y archivo .env</li>
                        <li>Git y GitHub: Primer repositorio creado</li>
                    </ul>
                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </a>
    </div>

   {{-- Unidad 2 --}}
<div class="col-md-6 col-xl-4">
    <a href="{{ route('unidad.show', 2) }}" class="text-decoration-none">
        <div class="card h-100 index-card">
            <div class="card-body">
                <h6 class="fw-bold mb-2">📚 Unidad 2</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-primary fw-medium">Laravel Básico</span>
                    <span class="percentage fw-bold text-primary">100%</span>
                </div>
                <ul class="text-muted small mb-3">
                    <li class="mb-1">Rutas: GET, POST, parámetros y grupos</li>
                    <li class="mb-1">Controladores y lógica de negocio</li>
                    <li class="mb-1">Vistas con Blade: Herencia y componentes</li>
                    <li class="mb-1">Eloquent ORM y migraciones a base de datos</li>
                </ul>
                <div class="progress">
                    <div class="progress-bar" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </a>
</div>

   {{-- Unidad 3 --}}
<div class="col-md-6 col-xl-4">
    <a href="{{ route('unidad.3') }}" class="text-decoration-none">
        <div class="card h-100">
            <div class="card-body">
                <h6>📚 Unidad 3</h6>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-violet-primary">CRUD</span>
                    <span class="percentage">100%</span>
                </div>
                <ul>
                    <li>Crear: Formulario y validación de datos</li>
                    <li>Leer: Listado y vista detallada</li>
                    <li>Actualizar: Edición de proyectos del portafolio</li>
                    <li>Eliminar y uso de rutas de recurso</li>
                </ul>
                <div class="progress" style="height: 8px; border-radius: 999px;">
                    <div class="progress-bar bg-violet" style="width: 100%; background: var(--violet-500);"></div>
                </div>
            </div>
        </div>
    </a>
</div>

{{-- 📘 UNIDADES DEL PORTAFOLIO --}}
<h5 class="section-title section-divider">📘 Unidades del Proyecto</h5>
<div class="row g-4">
    {{-- Unidad 4 --}}
    <div class="col-md-6 col-xl-4">
        <a href="{{ route('unidad.4') }}" class="text-decoration-none">
            <div class="card h-100">
                <div class="card-body">
                    <h6>📚 Unidad 4</h6>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-violet-primary">Diseño y Funcionalidades</span>
                        <span class="percentage">100%</span>
                    </div>
                    <ul>
                        <li>Tailwind CSS: Diseño totalmente responsivo</li>
                        <li>Subida de imágenes y archivos al servidor</li>
                        <li>Autenticación: Inicio y cierre de sesión</li>
                        <li>Secciones: Sobre mí, contacto, habilidades</li>
                    </ul>
                    <div class="progress" style="height: 8px; border-radius: 999px;">
                        <div class="progress-bar" style="width: 100%; background: var(--violet-500);"></div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Unidad 5 --}}
    <div class="col-md-6 col-xl-4">
        <a href="{{ route('unidad.5') }}" class="text-decoration-none">
            <div class="card h-100">
                <div class="card-body">
                    <h6>📚 Unidad 5</h6>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-violet-primary">Buenas Prácticas</span>
                        <span class="percentage">100%</span>
                    </div>
                    <ul>
                        <li>📝 Documentación con README.md</li>
                        <li>🐙 Control de versiones con GitHub</li>
                        <li>🚀 Opciones de despliegue en la nube</li>
                        <li>✅ Código limpio y mantenible</li>
                    </ul>
                    <div class="progress" style="height: 8px; border-radius: 999px;">
                        <div class="progress-bar" style="width: 100%; background: var(--violet-500);"></div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

{{-- 🌐 MÓDULOS DE API CON LARAVEL --}}
@php
    $modulosApi = [
        [
            'numero'   => '1',
            'titulo'   => '🟢 Módulo 1 — Fundamentos API',
            'subtitulo'=> 'Conceptos REST',
            'progreso' => 100,
            'temas'    => [
                '¿Qué es una API? REST, JSON-RPC, GraphQL',
                'Métodos HTTP: GET, POST, PUT, PATCH, DELETE',
                'Códigos de estado HTTP (2xx, 3xx, 4xx, 5xx)',
                'Instalación de Laravel y configuración inicial',
            ],
        ],
        [
            'numero'   => '2',
            'titulo'   => '🟡 Módulo 2 — Base de Datos',
            'subtitulo'=> 'Eloquent ORM',
            'progreso' => 100,
            'temas'    => [
                'Migraciones: crear y estructurar tablas',
                'Modelos y uso de Eloquent ORM',
                'Relaciones: 1:1, 1:N y N:N',
                'Seeders y Factories: generar datos de prueba',
            ],
        ],
        [
            'numero'   => '3',
            'titulo'   => '🟠 Módulo 3 — Construcción API',
            'subtitulo'=> 'Endpoints REST',
            'progreso' => 100,
            'temas'    => [
                'Rutas API: Uso de routes/api.php',
                'Controladores de Recurso (--api)',
                'Métodos: index, show, store, update, destroy',
                'Respuestas JSON con códigos de estado',
            ],
        ],
        [
            'numero'   => '4',
            'titulo'   => '🔐 Módulo 4 — Seguridad API',
            'subtitulo'=> 'Laravel Sanctum',
            'progreso' => 100,
            'temas'    => [
                'Validación de datos y Form Request',
                'Recursos: formatear respuestas JSON',
                'Laravel Sanctum: autenticación con tokens',
                'Políticas y control de acceso a endpoints',
            ],
        ],
        [
            'numero'   => '5',
            'titulo'   => '🟣 Módulo 5 — API Avanzada',
            'subtitulo'=> 'Optimización',
            'progreso' => 100,
            'temas'    => [
                'Paginación, búsqueda y filtros',
                'Manejo de errores y excepciones',
                'Relaciones y carga eficiente con with()',
                'Estrategias de versionamiento de API',
            ],
        ],
        [
            'numero'   => '6-7',
            'titulo'   => '🔵 Módulos 6 & 7 — Calidad API',
            'subtitulo'=> 'Pruebas y Documentación',
            'progreso' => 100,
            'temas'    => [
                '🧪 Postman / Insomnia: probar endpoints',
                '📖 Swagger / OpenAPI con L5-Swagger',
                'Documentar rutas, parámetros y respuestas',
                'Buenas prácticas y despliegue en producción',
            ],
        ],
    ];
@endphp

<h5 class="section-title section-divider">🌐 Módulos de API con Laravel</h5>

<div class="row g-4">
    @foreach ($modulosApi as $modulo)
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('modulo.api.show', ['numero' => $modulo['numero']]) }}" class="text-decoration-none">
                <div class="card h-100">
                    <div class="card-body">
                        <h6>{{ $modulo['titulo'] }}</h6>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-violet-primary">{{ $modulo['subtitulo'] }}</span>
                            <span class="percentage">{{ $modulo['progreso'] }}%</span>
                        </div>

                        <ul>
                            @foreach ($modulo['temas'] as $tema)
                                <li>{{ $tema }}</li>
                            @endforeach
                        </ul>

                        <div class="progress" style="height: 8px; border-radius: 999px;">
                            <div class="progress-bar"
                                 style="width: {{ $modulo['progreso'] }}%; background: var(--violet-500);"></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>


{{-- 📖 Resumen del Programa y Temario Completo --}}
<div class="row g-4 mt-2">
    {{-- 📖 Resumen del Programa --}}
    <div class="col-xl-4 col-lg-5">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h5 class="mb-0 fw-semibold fs-6">📖 Resumen del Programa</h5>
            </div>
            <div class="card-body p-4">
                {{-- Progreso General --}}
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-medium text-muted">Progreso General</span>
                        <span class="small fw-bold text-violet-primary">100%</span>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 999px;">
                        <div class="progress-bar" style="width: 100%; border-radius: 999px;"></div>
                    </div>
                </div>

                <p class="small text-muted mb-4">5 unidades + 7 módulos API • 3 niveles de complejidad progresiva</p>

                {{-- Niveles --}}
                <div class="d-flex flex-column gap-3">
                    {{-- Nivel 1 --}}
                    <div class="p-3 rounded-3" style="background-color: rgba(20, 184, 166, 0.04);">
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; background-color: rgba(20, 184, 166, 0.1);">🟢</span>
                            <div class="flex-grow-1">
                                <h6 class="fw-semibold mb-1 small" style="color: #0d9488;">Nivel 1 — Fundamentos</h6>
                                <p class="small text-muted mb-0">Entorno de desarrollo, rutas, controladores y vistas</p>
                            </div>
                        </div>
                    </div>

                    {{-- Nivel 2 --}}
                    <div class="p-3 rounded-3" style="background-color: rgba(245, 158, 11, 0.04);">
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; background-color: rgba(245, 158, 11, 0.1);">🟡</span>
                            <div class="flex-grow-1">
                                <h6 class="fw-semibold mb-1 small" style="color: #d97706;">Nivel 2 — Estructura</h6>
                                <p class="small text-muted mb-0">Modelos, base de datos, autenticación y CRUD</p>
                            </div>
                        </div>
                    </div>

                    {{-- Nivel 3 --}}
                    <div class="p-3 rounded-3" style="background-color: rgba(124, 58, 237, 0.04);">
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; background-color: rgba(124, 58, 237, 0.1);">🟣</span>
                            <div class="flex-grow-1">
                                <h6 class="fw-semibold mb-1 small" style="color: var(--violet-600);">Nivel 3 — Profesional</h6>
                                <p class="small text-muted mb-0">APIs REST, pruebas, documentación y despliegue</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 📋 Temario Completo --}}
    <div class="col-xl-8 col-lg-7">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                <h5 class="mb-0 fw-semibold fs-6">📋 Temario Completo</h5>
                <span class="badge rounded-pill text-white" style="background-color: var(--violet-600);">12 Temas</span>
            </div>
            <div class="card-body p-4" style="max-height: 480px; overflow-y: auto;">

                {{-- Sección: Portafolio --}}
                <h6 class="fw-semibold text-violet-primary mb-3">📚 Unidades del Portafolio</h6>

                <div class="mb-3 p-3 rounded-3 temario-item" style="background-color: rgba(20, 184, 166, 0.04); border-left: 3px solid #14b8a6;">
                    <h6 class="fw-semibold mb-2 small" style="color: #0d9488;">Unidad 1 — Preparación del Entorno</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>PHP, HTML, CSS, JS, SQL • Instalación de Composer y Laravel</li>
                        <li>Estructura de carpetas • Git y GitHub</li>
                    </ul>
                </div>

                <div class="mb-3 p-3 rounded-3 temario-item" style="background-color: rgba(124, 58, 237, 0.04); border-left: 3px solid var(--violet-600);">
                    <h6 class="fw-semibold text-violet-primary mb-2 small">Unidad 2 — Fundamentos de Laravel</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Rutas y controladores • Vistas con Blade • Eloquent ORM y migraciones</li>
                    </ul>
                </div>

                <div class="mb-3 p-3 rounded-3 temario-item" style="background-color: rgba(99, 102, 241, 0.04); border-left: 3px solid #6366f1;">
                    <h6 class="fw-semibold mb-2 small" style="color: #6366f1;">Unidad 3 — CRUD del Portafolio</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li><strong>Crear • Leer • Actualizar • Eliminar</strong> proyectos del portafolio</li>
                        <li>Validación de formularios • Rutas de recurso</li>
                    </ul>
                </div>

                <div class="mb-3 p-3 rounded-3 temario-item" style="background-color: rgba(236, 72, 153, 0.04); border-left: 3px solid #ec4899;">
                    <h6 class="fw-semibold mb-2 small" style="color: #ec4899;">Unidad 4 — Diseño y Funcionalidades</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Tailwind CSS • Subida de imágenes • Autenticación</li>
                        <li>Sobre mí • Contacto • Habilidades • Currículum</li>
                    </ul>
                </div>

                <div class="mb-4 p-3 rounded-3 temario-item" style="background-color: rgba(245, 158, 11, 0.04); border-left: 3px solid #f59e0b;">
                    <h6 class="fw-semibold mb-2 small" style="color: #d97706;">Unidad 5 — Buenas Prácticas y Despliegue</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>README.md • GitHub • Despliegue en la nube • Código limpio</li>
                    </ul>
                </div>

                <hr style="border-color: var(--violet-100); margin: 1rem 0;">

                {{-- Sección: API --}}
                <h6 class="fw-semibold text-violet-primary mb-3">🌐 Módulos de API con Laravel</h6>

                <div class="mb-3 p-3 rounded-3 temario-item" style="background-color: rgba(16, 185, 129, 0.04); border-left: 3px solid #10b981;">
                    <h6 class="fw-semibold mb-2 small" style="color: #059669;">Módulo 1 — Fundamentos API</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Conceptos REST • Métodos HTTP • Códigos de estado</li>
                    </ul>
                </div>

                <div class="mb-3 p-3 rounded-3 temario-item" style="background-color: rgba(245, 158, 11, 0.04); border-left: 3px solid #f59e0b;">
                    <h6 class="fw-semibold mb-2 small" style="color: #d97706;">Módulo 2 — Base de Datos</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Migraciones • Modelos y Eloquent • Relaciones • Seeders</li>
                    </ul>
                </div>

                <div class="mb-3 p-3 rounded-3 temario-item" style="background-color: rgba(249, 115, 22, 0.04); border-left: 3px solid #f97316;">
                    <h6 class="fw-semibold mb-2 small" style="color: #ea580c;">Módulo 3 — Construcción API</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Rutas API • Controladores de recurso • Respuestas JSON</li>
                    </ul>
                </div>

                <div class="mb-3 p-3 rounded-3 temario-item" style="background-color: rgba(139, 92, 246, 0.04); border-left: 3px solid #8b5cf6;">
                    <h6 class="fw-semibold text-violet-primary mb-2 small">Módulo 4 — Seguridad API</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Validación • Laravel Sanctum • Autenticación por tokens • Políticas</li>
                    </ul>
                </div>

                <div class="mb-3 p-3 rounded-3 temario-item" style="background-color: rgba(99, 102, 241, 0.04); border-left: 3px solid #6366f1;">
                    <h6 class="fw-semibold mb-2 small" style="color: #4f46e5;">Módulo 5 — API Avanzada</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Paginación, búsqueda y filtros • Manejo de errores • Optimización de consultas</li>
                    </ul>
                </div>

                <div class="mb-4 p-3 rounded-3 temario-item" style="background-color: rgba(59, 130, 246, 0.04); border-left: 3px solid #3b82f6;">
                    <h6 class="fw-semibold mb-2 small" style="color: #2563eb;">Módulos 6 & 7 — Calidad API</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Pruebas con Postman • Documentación con Swagger • Despliegue a producción</li>
                    </ul>
                </div>

                <hr style="border-color: var(--violet-100); margin: 1rem 0;">

                {{-- Resultado Final --}}
                <div class="p-3 rounded-3" style="background: linear-gradient(135deg, rgba(124, 58, 237, 0.04), rgba(20, 184, 166, 0.04)); border: 1px solid var(--violet-100);">
                    <h6 class="fw-semibold mb-2 small" style="color: var(--violet-700);">🎯 Resultado Final</h6>
                    <p class="small text-muted mb-3">Al completar este programa habrás construido:</p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge rounded-pill" style="background-color: var(--violet-100); color: var(--violet-700); font-size: 0.7rem;">CRUD Completo</span>
                        <span class="badge rounded-pill" style="background-color: var(--violet-100); color: var(--violet-700); font-size: 0.7rem;">APIs REST</span>
                        <span class="badge rounded-pill" style="background-color: var(--violet-100); color: var(--violet-700); font-size: 0.7rem;">Autenticación</span>
                        <span class="badge rounded-pill" style="background-color: var(--violet-100); color: var(--violet-700); font-size: 0.7rem;">Documentación</span>
                        <span class="badge rounded-pill" style="background-color: var(--violet-100); color: var(--violet-700); font-size: 0.7rem;">GitHub</span>
                        <span class="badge rounded-pill" style="background-color: var(--violet-100); color: var(--violet-700); font-size: 0.7rem;">Despliegue</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


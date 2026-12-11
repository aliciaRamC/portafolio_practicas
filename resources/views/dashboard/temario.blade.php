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
        --violet-gradient: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
    }

    .card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 1px 3px rgba(107, 70, 193, 0.08),
                    0 4px 12px rgba(124, 58, 237, 0.06);
        transition: all 0.3s ease;
        overflow: hidden;
        background: #fff;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(124, 58, 237, 0.15);
    }

    .card-header {
        background: var(--violet-50);
        color: var(--violet-800);
        font-weight: 600;
        border-bottom: 1px solid var(--violet-100);
    }

    .text-violet-primary { color: var(--violet-600) !important; }
    .text-violet-secondary { color: var(--violet-500) !important; }
    .bg-violet-gradient { background: var(--violet-gradient); }

    .progress {
        height: 10px;
        border-radius: 999px;
        background: var(--violet-100);
        overflow: hidden;
    }

    .progress-bar {
        background: var(--violet-gradient);
        border-radius: 999px;
        transition: width 0.6s ease;
    }

    .progress-bar-teal { background: linear-gradient(90deg, #14b8a6, #2dd4bf); }
    .progress-bar-violet { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }
    .progress-bar-indigo { background: linear-gradient(90deg, #6366f1, #818cf8); }
    .progress-bar-pink { background: linear-gradient(90deg, #ec4899, #f472b6); }
    .progress-bar-orange { background: linear-gradient(90deg, #f97316, #fb923c); }
    .progress-bar-purple { background: linear-gradient(90deg, #a855f7, #c084fc); }
    .progress-bar-cyan { background: linear-gradient(90deg, #06b6d4, #22d3ee); }

    h6 { color: var(--violet-900); }

    .stat-value {
        font-weight: 600;
        color: var(--violet-800);
    }

    ul.small { line-height: 1.8; }

    .breadcrumb-item a {
        color: var(--violet-600);
        text-decoration: none;
    }
    .breadcrumb-item a:hover {
        color: var(--violet-800);
        text-decoration: underline;
    }

    /* Responsivo */
    @media (max-width: 768px) {
        .card-body { padding: 1rem; }
        .row.g-4 { --bs-gutter-x: 1rem; --bs-gutter-y: 1rem; }
    }

    /* Scroll personalizado */
    .card-body::-webkit-scrollbar {
        width: 6px;
    }
    .card-body::-webkit-scrollbar-thumb {
        background: var(--violet-300);
        border-radius: 3px;
    }
    .card-body::-webkit-scrollbar-track {
        background: var(--violet-50);
    }
</style>

<div class="row g-4">

    {{-- 📚 UNIDADES DEL PORTAFOLIO --}}
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-3 fw-medium small">📚 Unidad 1</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-value d-flex align-items-center gap-2">
                        <span class="text-violet-primary">Fundamentos</span>
                    </div>
                    <span class="small text-body-secondary">100%</span>
                </div>
                <ul class="small text-body-secondary mb-3">
                    <li>Conocimientos previos: PHP, HTML, CSS, JS, SQL</li>
                    <li>Instalación de Composer y Laravel</li>
                    <li>Estructura de carpetas y archivo .env</li>
                    <li>Git y GitHub: Primer repositorio creado</li>
                </ul>
                <div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-teal" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-3 fw-medium small">📚 Unidad 2</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-value d-flex align-items-center gap-2">
                        <span class="text-violet-primary">Laravel Básico</span>
                    </div>
                    <span class="small text-body-secondary">100%</span>
                </div>
                <ul class="small text-body-secondary mb-3">
                    <li>Rutas: GET, POST, parámetros y grupos</li>
                    <li>Controladores y lógica de negocio</li>
                    <li>Vistas con Blade: Herencia y componentes</li>
                    <li>Eloquent ORM y migraciones a base de datos</li>
                </ul>
                <div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-violet" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-3 fw-medium small">📚 Unidad 3</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-value d-flex align-items-center gap-2">
                        <span class="text-violet-primary">CRUD</span>
                    </div>
                    <span class="small text-body-secondary">100%</span>
                </div>
                <ul class="small text-body-secondary mb-3">
                    <li>Crear: Formulario y validación de datos</li>
                    <li>Leer: Listado y vista detallada</li>
                    <li>Actualizar: Edición de proyectos del portafolio</li>
                    <li>Eliminar y uso de rutas de recurso</li>
                </ul>
                <div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-indigo" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-3 fw-medium small">📚 Unidad 4</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-value d-flex align-items-center gap-2">
                        <span class="text-violet-primary">Diseño y Funcionalidades</span>
                    </div>
                    <span class="small text-body-secondary">100%</span>
                </div>
                <ul class="small text-body-secondary mb-3">
                    <li>Tailwind CSS: Diseño totalmente responsivo</li>
                    <li>Subida de imágenes y archivos al servidor</li>
                    <li>Autenticación: Inicio y cierre de sesión</li>
                    <li>Secciones: Sobre mí, contacto, habilidades</li>
                </ul>
                <div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-pink" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-3 fw-medium small">📚 Unidad 5</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-value d-flex align-items-center gap-2">
                        <span class="text-violet-primary">Buenas Prácticas</span>
                    </div>
                    <span class="small text-body-secondary">100%</span>
                </div>
                <ul class="small text-body-secondary mb-3">
                    <li>📝 Documentación con README.md</li>
                    <li>🐙 Control de versiones con GitHub</li>
                    <li>🚀 Opciones de despliegue en la nube</li>
                    <li>✅ Código limpio y mantenible</li>
                </ul>
                <div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-orange" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- 🟢 MÓDULOS DE APIs con Laravel --}}
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-3 fw-medium small">🟢 Módulo 1 — Fundamentos API</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-value d-flex align-items-center gap-2">
                        <span class="text-violet-primary">Conceptos REST</span>
                    </div>
                    <span class="small text-body-secondary">100%</span>
                </div>
                <ul class="small text-body-secondary mb-3">
                    <li>¿Qué es una API? REST, JSON-RPC, GraphQL</li>
                    <li>Métodos HTTP: GET, POST, PUT, PATCH, DELETE</li>
                    <li>Códigos de estado HTTP (2xx, 3xx, 4xx, 5xx)</li>
                    <li>Instalación de Laravel y configuración inicial</li>
                </ul>
                <div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-teal" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-3 fw-medium small">🟡 Módulo 2 — Base de Datos</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-value d-flex align-items-center gap-2">
                        <span class="text-violet-primary">Eloquent ORM</span>
                    </div>
                    <span class="small text-body-secondary">100%</span>
                </div>
                <ul class="small text-body-secondary mb-3">
                    <li>Migraciones: crear y estructurar tablas</li>
                    <li>Modelos y uso de Eloquent ORM</li>
                    <li>Relaciones: 1:1, 1:N y N:N</li>
                    <li>Seeders y Factories: generar datos de prueba</li>
                </ul>
                <div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-violet" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-3 fw-medium small">🟠 Módulo 3 — Construcción API</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-value d-flex align-items-center gap-2">
                        <span class="text-violet-primary">Endpoints REST</span>
                    </div>
                    <span class="small text-body-secondary">100%</span>
                </div>
                <ul class="small text-body-secondary mb-3">
                    <li>Rutas API: Uso de routes/api.php</li>
                    <li>Controladores de Recurso (--api)</li>
                    <li>Métodos: index, show, store, update, destroy</li>
                    <li>Respuestas JSON con códigos de estado</li>
                </ul>
                <div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-orange" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-3 fw-medium small">🔐 Módulo 4 — Seguridad API</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-value d-flex align-items-center gap-2">
                        <span class="text-violet-primary">Laravel Sanctum</span>
                    </div>
                    <span class="small text-body-secondary">100%</span>
                </div>
                <ul class="small text-body-secondary mb-3">
                    <li>Validación de datos y Form Request</li>
                    <li>Recursos: formatear respuestas JSON</li>
                    <li>Laravel Sanctum: autenticación con tokens</li>
                    <li>Políticas y control de acceso a endpoints</li>
                </ul>
                <div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-pink" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-3 fw-medium small">🟣 Módulo 5 — API Avanzada</h6>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-value d-flex align-items-center gap-2">
                        <span class="text-violet-primary">Optimización</span>
                    </div>
                    <span class="small text-body-secondary">100%</span>
                </div>
                <ul class="small text-body-secondary mb-3">
                    <li>Paginación, búsqueda y filtros</li>
                    <li>Manejo de errores y excepciones</li>
                    <li>Relaciones y carga eficiente con with()</li>
                    <li>Estrategias de versionamiento de API</li>
                </ul>

                    <div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar progress-bar-purple" style="width: 100%"></div>

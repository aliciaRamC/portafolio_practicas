@extends('layouts.app')

@section('title', 'Unidad 3 — CRUD y API REST en Laravel · Panel de Control')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('temario') }}">Temario Completo</a></li>
    <li class="breadcrumb-item active" aria-current="page">Unidad 3 — CRUD y API REST</li>
@endsection

@section('content')
<style>
    :root {
        --violet-50: #faf7ff;
        --violet-100: #f3e8ff;
        --violet-200: #e9d5ff;
        --violet-300: #d8b4fe;
        --violet-400: #c084fc;
        --violet-500: #a855f7;
        --violet-600: #9333ea;
        --violet-700: #7e22ce;
        --violet-800: #6b21a8;
        --violet-900: #581c87;
        --violet-gradient: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
        --green-50: #f0fdf4;
        --green-600: #16a34a;
        --red-50: #fef2f2;
        --red-600: #dc2626;
        --blue-50: #eff6ff;
        --blue-600: #2563eb;
        --yellow-50: #fefce8;
        --yellow-600: #ca8a04;

        --bg-body: var(--violet-50);
        --bg-card: #ffffff;
        --text-main: #1f2937;
        --text-muted: #6b7280;
        --border-color: var(--violet-100);
        --code-inline-bg: #f3e8ff;
        --code-inline-text: var(--violet-700);
        --code-block-bg: #1e1b4b;
        --code-block-text: #a7f3d0;
        --table-header-bg: var(--violet-50);
        --table-border: var(--violet-100);
        --table-row-even: #fbf8ff;
        --kbd-bg: #1e293b;
        --kbd-text: #ffffff;
        --section-green-bg: var(--green-50);
        --section-red-bg: var(--red-50);
        --section-blue-bg: var(--blue-50);
        --text-on-light: #166534;
        --text-on-red-light: #991b1b;
        --text-on-yellow: #854d0e;
    }

    @media (prefers-color-scheme: dark) {
        :root {
            --bg-body: #1a1625;
            --bg-card: #2a2438;
            --text-main: #e9d5ff;
            --text-muted: #b4add6;
            --border-color: #44405c;
            --code-inline-bg: #3b3256;
            --code-inline-text: #e9d5ff;
            --code-block-bg: #0f0f23;
            --code-block-text: #bbf7d0;
            --table-header-bg: #3b3256;
            --table-border: #44405c;
            --table-row-even: #2f2940;
            --kbd-bg: #44405c;
            --kbd-text: #f8fafc;
            --section-green-bg: #1a2f1f;
            --section-red-bg: #2f1a1a;
            --section-blue-bg: #17243d;
            --text-on-light: #bbf7d0;
            --text-on-red-light: #fecaca;
            --text-on-yellow: #fde68a;
            --yellow-50: #2f2a14;
            --green-50: #1a2f1f;
            --red-50: #2f1a1a;
        }
    }

    html { scroll-behavior: smooth; }

    body {
        background-color: var(--bg-body);
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        color: var(--text-main);
        transition: background-color 0.3s ease, color 0.3s ease;
        line-height: 1.6;
    }

    /* El layout (layouts.app) ya reserva el espacio del sidebar,
       así que aquí NO se vuelve a aplicar margin-left ni width calc. */
    .main-content {
        padding: 0;
        background-color: transparent;
        width: 100%;
        max-width: none !important;
        margin: 0 !important;
        transition: all 0.3s ease;
        height: auto;
        overflow-x: hidden;
    }

    .card {
        border: 1px solid var(--border-color);
        border-radius: 1rem;
        box-shadow: 0 1px 4px rgba(124, 58, 237, 0.04);
        background: var(--bg-card);
        margin-bottom: 1.25rem;
        height: auto !important;
        min-height: unset !important;
        width: 100%;
        transition: background-color 0.3s ease, border-color 0.3s ease;
        overflow: visible;
    }
    .card:hover { box-shadow: 0 4px 12px rgba(124, 58, 237, 0.05); }
    .card-body { padding: 1.5rem 2rem; color: var(--text-main); height: auto; overflow: visible; }
    .card-header {
        background: transparent;
        border-bottom: 1px solid var(--border-color);
        padding: 1.25rem 2rem 0.75rem;
    }

    .text-primary { color: var(--violet-600) !important; }
    @media (prefers-color-scheme: dark) { .text-primary { color: var(--violet-400) !important; } }
    .text-muted { color: var(--text-muted) !important; }
    .text-success { color: var(--text-on-light) !important; }
    .text-danger { color: var(--text-on-red-light) !important; }

    .btn-primary { background: var(--violet-gradient); border: none; padding: 0.5rem 1.5rem; font-weight: 500; }
    .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25); }
    .btn-light {
        border: 1px solid var(--violet-200) !important;
        background: var(--bg-card);
        color: var(--text-main);
        padding: 0.5rem 1.5rem;
    }
    .btn-light:hover { background-color: var(--violet-50); border-color: var(--violet-300); }

    .section-card {
        border-left: 3px solid;
        border-radius: 0.6rem;
        transition: background-color 0.3s ease;
        padding: 1rem 1.25rem !important;
        margin: 1rem 0;
        background-color: transparent;
    }
    .section-card.bg-green { background-color: var(--section-green-bg) !important; border-color: var(--green-600); }
    .section-card.bg-red { background-color: var(--section-red-bg) !important; border-color: var(--red-600); }
    .section-card.bg-blue { background-color: var(--section-blue-bg) !important; border-color: var(--blue-600); }
    .section-card h6 { margin-top: 0; font-weight: 600; }
    .section-card p { margin-bottom: 0.5rem; }

    .index-card {
        border: 2px solid transparent;
        padding: 1.25rem !important;
        height: auto;
        min-height: 100px;
        background: var(--bg-card) !important;
        transition: all 0.25s ease;
    }
    .index-card:hover { border-color: var(--violet-300); background-color: var(--violet-50) !important; }
    .index-card span { color: var(--text-main); }

    code {
        background-color: var(--code-inline-bg);
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 0.875rem;
        color: var(--code-inline-text);
        font-family: Consolas, Monaco, monospace;
        transition: background-color 0.3s ease, color 0.3s ease;
        word-wrap: break-word;
    }
    pre { margin: 1rem 0; overflow-x: auto; border-radius: 0.5rem; }
    pre code {
        display: block;
        padding: 1.25rem;
        background-color: var(--code-block-bg);
        color: var(--code-block-text);
        font-size: 0.85rem;
        line-height: 1.6;
        white-space: pre;
    }

    .breadcrumb-item a { color: var(--violet-600); text-decoration: none; }
    .breadcrumb-item.active { color: var(--violet-500); }

    h2 { font-size: 1.75rem; margin-bottom: 0.5rem; }
    h3 { font-size: 1.45rem; margin-bottom: 0.5rem; }
    h4 { font-size: 1.25rem; margin-bottom: 0.5rem; }
    h5 { font-size: 1.1rem; margin-bottom: 0.5rem; }
    h6 { font-size: 1rem; margin-bottom: 0.5rem; }
    h2, h3, h4, h5, h6 { color: var(--violet-900); font-weight: 700; line-height: 1.3; }
    @media (prefers-color-scheme: dark) { h2, h3, h4, h5, h6 { color: var(--violet-300); } }

    .lead { font-size: 1rem; }

    table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
    table th, table td {
        border: 1px solid var(--table-border);
        padding: 0.75rem 1rem;
        text-align: left;
        color: var(--text-main);
    }
    table th { background-color: var(--table-header-bg); font-weight: 600; color: var(--violet-800); }
    @media (prefers-color-scheme: dark) { table th { color: var(--violet-200); } }
    table tr:nth-child(even) { background-color: var(--table-row-even); }

    kbd {
        background-color: var(--kbd-bg);
        color: var(--kbd-text);
        padding: 0.4rem 0.8rem;
        border-radius: 0.375rem;
        font-family: Consolas, monospace;
        font-size: 0.875rem;
        display: inline-block;
        margin: 0.25rem 0;
        transition: background-color 0.3s ease;
    }

    p, li { color: var(--text-main); line-height: 1.7; margin-bottom: 0.75rem; }
    small, .small { color: var(--text-muted); }

    .alert-custom { border-radius: 0.5rem; padding: 1rem 1.25rem; margin: 1rem 0; }
    .alert-warning-custom { background-color: var(--yellow-50); border-left: 3px solid var(--yellow-600); color: var(--text-on-yellow); }
    .alert-success-custom { background-color: var(--green-50); border-left: 3px solid var(--green-600); color: var(--text-on-light); }
    .alert-danger-custom { background-color: var(--red-50); border-left: 3px solid var(--red-600); color: var(--text-on-red-light); }

    @media (max-width: 992px) {
        .card-body { padding: 1.25rem; }
        .card-header { padding: 1rem 1.25rem 0.5rem; }
        table { display: block; overflow-x: auto; }
        pre code { font-size: 0.8rem; }
    }
    @media (max-width: 576px) {
        .card-body { padding: 1rem; }
        h2 { font-size: 1.4rem; }
        pre code { padding: 1rem; font-size: 0.75rem; }
    }

    @media print {
        .btn { display: none !important; }
        .main-content { width: 100%; margin-left: 0; }
        pre code { white-space: pre-wrap; }
    }
</style>

<div class="main-content">

    {{-- 📌 Encabezado --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">📘 Unidad 3 — CRUD y API REST en Laravel</h2>
            <p class="text-muted mb-0 small">Crear · Leer · Actualizar · Eliminar · Form Requests · Endpoints REST · Respuestas JSON</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('temario') }}" class="btn btn-light shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            <button class="btn btn-primary shadow-sm" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Imprimir
            </button>
        </div>
    </div>

    {{-- 📋 Índice --}}
    <div class="card">
        <div class="card-body">
            <h5 class="fw-semibold mb-3">📋 Temario de la unidad</h5>
            <div class="row g-3">
                @php
                    $indice = [
                        1 => '¿Qué es un CRUD?',
                        2 => 'Crear: Formulario y Validación',
                        3 => 'Leer: Listado, Paginación y Detalle',
                        4 => 'Actualizar: Edición',
                        5 => 'Eliminar y Rutas de Recurso',
                        6 => 'Form Requests (Validación avanzada)',
                        7 => 'Construcción de API REST',
                        8 => 'Errores comunes y buenas prácticas',
                        9 => 'Resumen de la Unidad',
                    ];
                @endphp
                @foreach($indice as $num => $titulo)
                    <div class="col-6 col-md-4">
                        <a href="#seccion{{ $num }}" class="d-block p-4 rounded-3 text-decoration-none text-center index-card">
                            <span class="fw-bold text-primary d-block mb-2 h4">{{ $num }}</span>
                            <span>{{ $titulo }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-12 p-0">

        {{-- ============================================================ --}}
        {{-- 1️⃣ ¿Qué es un CRUD? --}}
        {{-- ============================================================ --}}
        <div id="seccion1" class="card">
            <div class="card-header">
                <h4 class="fw-bold text-primary mb-1">1️⃣ ¿Qué es un CRUD?</h4>
            </div>
            <div class="card-body">
                <h6 class="fw-semibold mb-2">📍 Definición</h6>
                <p class="mb-3"><strong>CRUD</strong> son las 4 operaciones básicas que se realizan sobre cualquier información en una aplicación: <strong>C</strong>reate, <strong>R</strong>ead, <strong>U</strong>pdate y <strong>D</strong>elete. Es el estándar para construir cualquier sistema que gestiona datos.</p>

                <h6 class="fw-semibold mb-2">📋 Las 4 Operaciones</h6>
                <table>
                    <thead>
                        <tr>
                            <th>Letra</th>
                            <th>Acción</th>
                            <th>Descripción</th>
                            <th>Método HTTP</th>
                            <th>SQL equivalente</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong style="color: var(--green-600);">C</strong></td>
                            <td>Create</td>
                            <td>Crear / guardar un nuevo registro</td>
                            <td><code>POST</code></td>
                            <td><code>INSERT</code></td>
                        </tr>
                        <tr>
                            <td><strong style="color: var(--blue-600);">R</strong></td>
                            <td>Read</td>
                            <td>Leer / mostrar información</td>
                            <td><code>GET</code></td>
                            <td><code>SELECT</code></td>
                        </tr>
                        <tr>
                            <td><strong style="color: var(--yellow-600);">U</strong></td>
                            <td>Update</td>
                            <td>Actualizar un registro existente</td>
                            <td><code>PUT / PATCH</code></td>
                            <td><code>UPDATE</code></td>
                        </tr>
                        <tr>
                            <td><strong style="color: var(--red-600);">D</strong></td>
                            <td>Delete</td>
                            <td>Eliminar un registro</td>
                            <td><code>DELETE</code></td>
                            <td><code>DELETE</code></td>
                        </tr>
                    </tbody>
                </table>

                <h6 class="fw-semibold mt-4 mb-2">🔄 Ciclo de una petición en Laravel</h6>
@verbatim
<pre><code>Navegador  →  routes/web.php  →  Controlador  →  Modelo (Eloquent)  →  Base de datos
                                      │
                                      └──→  Vista Blade  →  HTML  →  Navegador</code></pre>
@endverbatim

                <p>Cada vez que el usuario hace algo (abrir una página, enviar un formulario, pulsar "Eliminar"), la <strong>ruta</strong> decide qué <strong>método del controlador</strong> se ejecuta; el controlador usa el <strong>modelo</strong> para hablar con la base de datos y devuelve una <strong>vista</strong> (o JSON, en una API).</p>

                <p class="mt-3">🏗️ <strong>En esta unidad construiremos un CRUD completo de Proyectos de Portafolio</strong> y después expondremos esos mismos datos como una <strong>API REST</strong> en formato JSON.</p>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 2️⃣ Crear --}}
        {{-- ============================================================ --}}
        <div id="seccion2" class="card">
            <div class="card-header">
                <h4 class="fw-bold text-primary mb-1">2️⃣ Crear: Formulario y Validación de Datos</h4>
            </div>
            <div class="card-body">
                <h6 class="fw-semibold mb-2">📍 Flujo completo de "Crear"</h6>
                <ol class="mb-3">
                    <li>El usuario visita la página → se muestra el formulario vacío (<code>create</code>)</li>
                    <li>El usuario llena y envía el formulario (<code>POST</code>)</li>
                    <li>El servidor valida que los datos sean correctos</li>
                    <li>Si hay errores → vuelve al formulario con mensajes y con los datos que escribió</li>
                    <li>Si todo está bien → guarda en la base de datos y redirige con mensaje de éxito (<code>store</code>)</li>
                </ol>

                <h6 class="fw-semibold mt-4 mb-2">🧪 Paso a paso — Crear Proyecto</h6>

                <div class="section-card bg-green">
                    <h6>✅ Paso 1: Modelo y migración</h6>
                    <kbd>php artisan make:model Proyecto -m</kbd>
                    <p class="small mt-2">Crea <code>app/Models/Proyecto.php</code> y la migración en <code>database/migrations/</code>.</p>

                    <p class="mt-2">Edita la migración:</p>
@verbatim
<pre><code>public function up(): void
{
    Schema::create('proyectos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->text('descripcion');
        $table->string('imagen')->nullable();
        $table->string('enlace')->nullable();
        $table->timestamps();
    });
}</code></pre>
@endverbatim

                    <p class="mt-2">Ejecuta la migración:</p>
                    <kbd>php artisan migrate</kbd>

                    <p class="mt-3">Edita el modelo <code>app/Models/Proyecto.php</code>:</p>
@verbatim
<pre><code>&lt;?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    // Campos que se pueden asignar de forma masiva (create / update)
    protected $fillable = ['nombre', 'descripcion', 'imagen', 'enlace'];
}</code></pre>
@endverbatim
                    <p class="small">⚠️ Sin <code>$fillable</code>, Laravel lanza <code>MassAssignmentException</code> al usar <code>Proyecto::create([...])</code>. Es una protección para que nadie modifique columnas que no debe.</p>
                </div>

                <div class="section-card bg-green mt-4">
                    <h6>✅ Paso 2: Enlace simbólico para las imágenes</h6>
                    <p>Los archivos subidos se guardan en <code>storage/app/public</code>, que no es accesible desde el navegador. Este comando crea un acceso directo en <code>public/storage</code>:</p>
                    <kbd>php artisan storage:link</kbd>
                    <p class="small mt-2">Sin este paso, las imágenes se guardan bien pero aparecen rotas (error 404). Solo se ejecuta una vez por proyecto.</p>
                </div>

                <div class="section-card bg-green mt-4">
                    <h6>✅ Paso 3: Controlador de recurso</h6>
                    <kbd>php artisan make:controller ProyectoController --resource --model=Proyecto</kbd>
                    <p class="small mt-2"><code>--resource</code> genera los 7 métodos del CRUD; <code>--model=Proyecto</code> deja listos los parámetros tipados (<code>Proyecto $proyecto</code>).</p>
                </div>

                <div class="section-card bg-green mt-4">
                    <h6>✅ Paso 4: Ruta de recurso</h6>
                    <p>En <code>routes/web.php</code>:</p>
@verbatim
<pre><code>use App\Http\Controllers\ProyectoController;

Route::resource('proyectos', ProyectoController::class);</code></pre>
@endverbatim
                    <p class="mt-2">✅ Una sola línea genera TODAS las rutas del CRUD (las veremos en la sección 5).</p>
                </div>

                <div class="section-card bg-green mt-4">
                    <h6>✅ Paso 5: Métodos <code>create()</code> y <code>store()</code></h6>
                    <p>Al inicio del controlador importa las clases que vamos a usar:</p>
@verbatim
<pre><code>&lt;?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProyectoController extends Controller
{
    // ...</code></pre>
@endverbatim

                    <p class="mt-2"><strong><code>create()</code></strong> — muestra el formulario:</p>
@verbatim
<pre><code>public function create()
{
    return view('proyectos.create');
}</code></pre>
@endverbatim

                    <p class="mt-2"><strong><code>store()</code></strong> — valida y guarda:</p>
@verbatim
<pre><code>public function store(Request $request)
{
    // 🔒 VALIDACIÓN: si falla, Laravel redirige solo al formulario con los errores
    $validated = $request->validate([
        'nombre'      => 'required|string|max:255',
        'descripcion' => 'required|string|min:10',
        'imagen'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'enlace'      => 'nullable|url',
    ]);

    // 📁 Subir imagen si se seleccionó (guarda la RUTA, no el archivo)
    if ($request->hasFile('imagen')) {
        $validated['imagen'] = $request->file('imagen')->store('proyectos', 'public');
    }

    // 💾 Crear el registro
    Proyecto::create($validated);

    // ✅ Redirigir con mensaje flash
    return redirect()->route('proyectos.index')
                     ->with('exito', '¡Proyecto creado correctamente!');
}</code></pre>
@endverbatim
                    <p class="small">💡 Usar <code>$validated</code> en lugar de <code>$request->all()</code> garantiza que solo se guarden los campos que pasaron la validación.</p>
                </div>

                <div class="section-card bg-green mt-4">
                    <h6>✅ Paso 6: Vistas del formulario</h6>
                    <p>Para no repetir el formulario en <em>crear</em> y <em>editar</em>, lo escribimos una sola vez como <strong>parcial</strong>: <code>resources/views/proyectos/_form.blade.php</code></p>
@verbatim
<pre><code>@csrf

<div class="mb-3">
    <label class="form-label fw-semibold">Nombre del proyecto</label>
    <input type="text" name="nombre"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $proyecto->nombre ?? '') }}">
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Descripción</label>
    <textarea name="descripcion" rows="5"
              class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $proyecto->descripcion ?? '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Imagen</label>
    @isset($proyecto->imagen)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $proyecto->imagen) }}" alt="" style="max-width:150px">
            <small class="d-block text-muted">Sube otra solo si quieres reemplazarla.</small>
        </div>
    @endisset
    <input type="file" name="imagen"
           class="form-control @error('imagen') is-invalid @enderror">
    @error('imagen')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Enlace</label>
    <input type="url" name="enlace"
           class="form-control @error('enlace') is-invalid @enderror"
           value="{{ old('enlace', $proyecto->enlace ?? '') }}">
    @error('enlace')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div></code></pre>
@endverbatim

                    <p class="mt-2">Vista <code>resources/views/proyectos/create.blade.php</code>:</p>
@verbatim
<pre><code>@extends('layouts.app')

@section('title', 'Nuevo Proyecto')

@section('content')
    <h1>➕ Nuevo Proyecto</h1>

    <form action="{{ route('proyectos.store') }}" method="POST" enctype="multipart/form-data">
        @include('proyectos._form')
        <button type="submit" class="btn btn-primary">💾 Guardar Proyecto</button>
        <a href="{{ route('proyectos.index') }}" class="btn btn-light">Cancelar</a>
    </form>
@endsection</code></pre>
@endverbatim
                    <p class="small">⚠️ <code>enctype="multipart/form-data"</code> es obligatorio en cualquier formulario que suba archivos; sin él, <code>$request->file()</code> llega vacío. <code>@@csrf</code> protege contra ataques CSRF: sin él Laravel responde <strong>419 Page Expired</strong>.</p>
                </div>

                <h6 class="fw-semibold mt-4 mb-2">🔍 Profundización: reglas de validación más usadas</h6>
                <table>
                    <thead>
                        <tr><th>Regla</th><th>¿Qué hace?</th><th>Ejemplo</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><code>required</code></td><td>El campo no puede estar vacío</td><td><code>'nombre' => 'required'</code></td></tr>
                        <tr><td><code>nullable</code></td><td>Puede venir vacío</td><td><code>'enlace' => 'nullable|url'</code></td></tr>
                        <tr><td><code>string</code></td><td>Debe ser texto</td><td><code>'nombre' => 'string'</code></td></tr>
                        <tr><td><code>integer / numeric</code></td><td>Número entero / cualquier número</td><td><code>'edad' => 'integer'</code></td></tr>
                        <tr><td><code>min:n / max:n</code></td><td>Longitud (texto) o valor (número); en archivos, tamaño en KB</td><td><code>'descripcion' => 'min:10'</code></td></tr>
                        <tr><td><code>email</code></td><td>Formato de correo válido</td><td><code>'correo' => 'email'</code></td></tr>
                        <tr><td><code>url</code></td><td>Formato de enlace válido</td><td><code>'enlace' => 'url'</code></td></tr>
                        <tr><td><code>image</code></td><td>El archivo debe ser una imagen</td><td><code>'imagen' => 'image'</code></td></tr>
                        <tr><td><code>mimes:jpg,png</code></td><td>Solo esas extensiones</td><td><code>'imagen' => 'mimes:jpg,png'</code></td></tr>
                        <tr><td><code>unique:tabla,columna</code></td><td>No puede repetirse en la BD</td><td><code>'nombre' => 'unique:proyectos,nombre'</code></td></tr>
                        <tr><td><code>exists:tabla,columna</code></td><td>Debe existir en la BD</td><td><code>'categoria_id' => 'exists:categorias,id'</code></td></tr>
                        <tr><td><code>in:a,b,c</code></td><td>Solo valores permitidos</td><td><code>'estado' => 'in:activo,borrador'</code></td></tr>
                        <tr><td><code>confirmed</code></td><td>Requiere campo <code>_confirmation</code></td><td><code>'password' => 'confirmed'</code></td></tr>
                    </tbody>
                </table>

                <p class="mt-3"><strong>Mensajes personalizados en español</strong> (segundo argumento de <code>validate()</code>):</p>
@verbatim
<pre><code>$request->validate([
    'nombre' => 'required|max:255',
], [
    'nombre.required' => 'Escribe el nombre del proyecto.',
    'nombre.max'      => 'El nombre no puede pasar de 255 caracteres.',
]);</code></pre>
@endverbatim

                <div class="alert-custom alert-success-custom mt-3">
                    <strong>💡 Función <code>old()</code>:</strong> si la validación falla, Laravel regresa al formulario y conserva lo que el usuario escribió. <code>old('nombre')</code> lo muestra automáticamente; el segundo parámetro (<code>old('nombre', $proyecto->nombre)</code>) es el valor por defecto, útil al editar.
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 3️⃣ Leer --}}
        {{-- ============================================================ --}}
        <div id="seccion3" class="card">
            <div class="card-header">
                <h4 class="fw-bold text-primary mb-1">3️⃣ Leer: Listado, Paginación y Vista Detallada</h4>
            </div>
            <div class="card-body">
                <h6 class="fw-semibold mb-2">📍 Dos formas de "Leer"</h6>
                <ul class="mb-3">
                    <li><strong>index</strong> → muestra TODOS los registros (lista general)</li>
                    <li><strong>show</strong> → muestra UN SOLO registro con más detalle</li>
                </ul>

                <div class="section-card bg-green">
                    <h6>✅ Método <code>index()</code> — Listado con paginación</h6>
@verbatim
<pre><code>public function index()
{
    // Más recientes primero, 6 por página
    $proyectos = Proyecto::latest()->paginate(6);

    return view('proyectos.index', compact('proyectos'));
}</code></pre>
@endverbatim

                    <table>
                        <thead><tr><th>Método</th><th>Devuelve</th><th>Cuándo usarlo</th></tr></thead>
                        <tbody>
                            <tr><td><code>get()</code></td><td>Todos los registros</td><td>Tablas pequeñas</td></tr>
                            <tr><td><code>paginate(n)</code></td><td>n registros + enlaces de páginas</td><td>Listados grandes (recomendado)</td></tr>
                            <tr><td><code>first()</code></td><td>El primer registro o <code>null</code></td><td>Buscar uno por condición</td></tr>
                            <tr><td><code>find($id)</code></td><td>Un registro por ID o <code>null</code></td><td>Buscar por clave primaria</td></tr>
                            <tr><td><code>findOrFail($id)</code></td><td>Un registro o error 404</td><td>Cuando debe existir</td></tr>
                        </tbody>
                    </table>

                    <p class="mt-2">Vista <code>resources/views/proyectos/index.blade.php</code>:</p>
@verbatim
<pre><code>@extends('layouts.app')

@section('title', 'Portafolio de Proyectos')

@section('content')
    <h1>🚀 Mi Portafolio</h1>

    @if(session('exito'))
        <div class="alert alert-success">{{ session('exito') }}</div>
    @endif

    <a href="{{ route('proyectos.create') }}" class="btn btn-success mb-3">➕ Nuevo Proyecto</a>

    @forelse($proyectos as $proyecto)
        <div class="card mb-3">
            <div class="card-body">
                <h3>{{ $proyecto->nombre }}</h3>

                @if($proyecto->imagen)
                    <img src="{{ asset('storage/' . $proyecto->imagen) }}"
                         alt="{{ $proyecto->nombre }}" style="max-width:200px">
                @endif

                <p>{{ Str::limit($proyecto->descripcion, 100) }}</p>
                <a href="{{ route('proyectos.show', $proyecto) }}">Ver detalles →</a>
            </div>
        </div>
    @empty
        <p class="text-muted fst-italic">Aún no hay proyectos. ¡Crea el primero!</p>
    @endforelse

    {{-- Enlaces de paginación --}}
    {{ $proyectos->links() }}
@endsection</code></pre>
@endverbatim
                    <p class="small">💡 <code>@@forelse ... @@empty</code> reemplaza al <code>@@if(isEmpty())</code> + <code>@@foreach</code> en una sola estructura. Si <code>links()</code> se ve sin estilo, agrega <code>Paginator::useBootstrapFive();</code> en <code>AppServiceProvider::boot()</code>.</p>
                </div>

                <div class="section-card bg-green mt-4">
                    <h6>✅ Método <code>show()</code> — Vista detallada</h6>
@verbatim
<pre><code>public function show(Proyecto $proyecto)
{
    // Laravel ejecuta automáticamente: SELECT * FROM proyectos WHERE id = ?
    // Si el ID no existe, responde con un 404

    return view('proyectos.show', compact('proyecto'));
}</code></pre>
@endverbatim

                    <div class="alert-custom alert-success-custom mt-2">
                        <strong>💡 Inyección implícita de modelo (Route Model Binding):</strong> si el parámetro de la ruta (<code>{proyecto}</code>) coincide con el nombre de la variable tipada (<code>Proyecto $proyecto</code>), Laravel busca el registro por ti. Ya no escribes <code>Proyecto::findOrFail($id)</code>.
                    </div>

                    <p class="mt-2">Vista <code>resources/views/proyectos/show.blade.php</code>:</p>
@verbatim
<pre><code>@extends('layouts.app')

@section('title', $proyecto->nombre)

@section('content')
    <a href="{{ route('proyectos.index') }}">← Volver al portafolio</a>

    @if(session('exito'))
        <div class="alert alert-success mt-3">{{ session('exito') }}</div>
    @endif

    <h1 class="mt-3">{{ $proyecto->nombre }}</h1>

    @if($proyecto->imagen)
        <img src="{{ asset('storage/' . $proyecto->imagen) }}"
             alt="{{ $proyecto->nombre }}" class="img-fluid rounded my-3">
    @endif

    <p>{{ $proyecto->descripcion }}</p>

    @if($proyecto->enlace)
        <a href="{{ $proyecto->enlace }}" target="_blank" rel="noopener" class="btn btn-primary">
            🔗 Ver proyecto en vivo
        </a>
    @endif

    <p class="text-muted small mt-3">Creado el {{ $proyecto->created_at->format('d/m/Y') }}</p>

    <hr>

    <div class="d-flex gap-2">
        <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-warning">✏️ Editar</a>

        <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST"
              onsubmit="return confirm('¿Eliminar este proyecto? No se puede deshacer.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑️ Eliminar</button>
        </form>
    </div>
@endsection</code></pre>
@endverbatim
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 4️⃣ Actualizar --}}
        {{-- ============================================================ --}}
        <div id="seccion4" class="card">
            <div class="card-header">
                <h4 class="fw-bold text-primary mb-1">4️⃣ Actualizar: Edición de Proyectos</h4>
            </div>
            <div class="card-body">
                <h6 class="fw-semibold mb-2">📍 Flujo de "Editar"</h6>
                <ol class="mb-3">
                    <li>El usuario pulsa "Editar" → se muestra el formulario CON los datos cargados (<code>edit</code>)</li>
                    <li>Modifica lo necesario y envía (<code>PUT</code>)</li>
                    <li>Se validan los cambios</li>
                    <li>Se actualiza la base de datos (<code>update</code>)</li>
                    <li>Redirige con mensaje de confirmación</li>
                </ol>

                <div class="section-card bg-green">
                    <h6>✅ Método <code>edit()</code></h6>
@verbatim
<pre><code>public function edit(Proyecto $proyecto)
{
    return view('proyectos.edit', compact('proyecto'));
}</code></pre>
@endverbatim
                </div>

                <div class="section-card bg-green mt-4">
                    <h6>✅ Método <code>update()</code></h6>
@verbatim
<pre><code>public function update(Request $request, Proyecto $proyecto)
{
    $validated = $request->validate([
        'nombre'      => 'required|string|max:255',
        'descripcion' => 'required|string|min:10',
        'imagen'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'enlace'      => 'nullable|url',
    ]);

    // 📁 Si sube una imagen nueva: borrar la anterior y guardar la nueva
    if ($request->hasFile('imagen')) {
        if ($proyecto->imagen) {
            Storage::disk('public')->delete($proyecto->imagen);
        }
        $validated['imagen'] = $request->file('imagen')->store('proyectos', 'public');
    } else {
        // Si no subió nada, no tocar la imagen actual
        unset($validated['imagen']);
    }

    $proyecto->update($validated);

    return redirect()->route('proyectos.show', $proyecto)
                     ->with('exito', '¡Proyecto actualizado correctamente!');
}</code></pre>
@endverbatim
                    <p class="small">💡 <code>update($array)</code> asigna y guarda en un solo paso (también requiere <code>$fillable</code>). Si el usuario no sube imagen, quitamos la clave para no sobrescribir la existente con <code>null</code>.</p>
                </div>

                <div class="section-card bg-green mt-4">
                    <h6>✅ Vista <code>resources/views/proyectos/edit.blade.php</code></h6>
@verbatim
<pre><code>@extends('layouts.app')

@section('title', 'Editar: ' . $proyecto->nombre)

@section('content')
    <h1>✏️ Editar Proyecto</h1>

    <form action="{{ route('proyectos.update', $proyecto) }}" method="POST" enctype="multipart/form-data">
        @method('PUT') {{-- HTML solo soporta GET y POST: así simulamos PUT --}}
        @include('proyectos._form')

        <button type="submit" class="btn btn-warning">💾 Actualizar Proyecto</button>
        <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-light">Cancelar</a>
    </form>
@endsection</code></pre>
@endverbatim
                    <p class="small">El parcial <code>_form</code> ya detecta <code>$proyecto</code> y precarga los valores con <code>old('campo', $proyecto->campo)</code>.</p>
                </div>

                <div class="alert-custom alert-warning-custom">
                    <strong>⚠️ PUT vs PATCH:</strong> <code>PUT</code> reemplaza el recurso completo; <code>PATCH</code> modifica solo algunos campos. Laravel acepta ambos en <code>update()</code>. En formularios HTML se simulan con <code>@@method('PUT')</code> o <code>@@method('PATCH')</code>.
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 5️⃣ Eliminar y Rutas de Recurso --}}
        {{-- ============================================================ --}}
        <div id="seccion5" class="card">
            <div class="card-header">
                <h4 class="fw-bold text-primary mb-1">5️⃣ Eliminar y Uso de Rutas de Recurso</h4>
            </div>
            <div class="card-body">
                <h6 class="fw-semibold mb-2">📍 Método <code>destroy()</code></h6>
@verbatim
<pre><code>public function destroy(Proyecto $proyecto)
{
    // Borrar también el archivo físico para no dejar basura en el disco
    if ($proyecto->imagen) {
        Storage::disk('public')->delete($proyecto->imagen);
    }

    $proyecto->delete();

    return redirect()->route('proyectos.index')
                     ->with('exito', '¡Proyecto eliminado correctamente!');
}</code></pre>
@endverbatim

                <div class="alert-custom alert-danger-custom mt-3">
                    <strong>⚠️ Buenas prácticas al eliminar:</strong> pide siempre confirmación (<code>onsubmit="return confirm('...')"</code>), usa el método <code>DELETE</code> (nunca un enlace <code>GET</code>, porque un buscador o prefetch podría borrar datos) y elimina también los archivos asociados.
                </div>

                <h6 class="fw-semibold mt-4 mb-2">🗂️ Borrado lógico (SoftDeletes) — opcional</h6>
                <p>En lugar de borrar la fila, la marca como eliminada con una fecha (<code>deleted_at</code>), de modo que se puede recuperar.</p>
@verbatim
<pre><code>// 1. En la migración
$table->softDeletes();

// 2. En el modelo
use Illuminate\Database\Eloquent\SoftDeletes;

class Proyecto extends Model
{
    use SoftDeletes;
}

// 3. Uso
$proyecto->delete();                       // marca deleted_at (no borra)
Proyecto::withTrashed()->get();            // incluye eliminados
Proyecto::onlyTrashed()->get();            // solo eliminados
$proyecto->restore();                      // recupera
$proyecto->forceDelete();                  // borra de verdad</code></pre>
@endverbatim

                <h6 class="fw-semibold mt-4 mb-2">🏷️ Rutas de recurso — una sola línea lo hace todo</h6>
                <p class="mb-3">Con <code>Route::resource('proyectos', ProyectoController::class);</code> Laravel genera estas 7 rutas:</p>

                <table>
                    <thead>
                        <tr><th>URL</th><th>Método</th><th>Controlador</th><th>Nombre de ruta</th><th>Propósito</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><code>/proyectos</code></td><td>GET</td><td>index()</td><td><code>proyectos.index</code></td><td>Listar</td></tr>
                        <tr><td><code>/proyectos/create</code></td><td>GET</td><td>create()</td><td><code>proyectos.create</code></td><td>Formulario de creación</td></tr>
                        <tr><td><code>/proyectos</code></td><td>POST</td><td>store()</td><td><code>proyectos.store</code></td><td>Guardar nuevo</td></tr>
                        <tr><td><code>/proyectos/{proyecto}</code></td><td>GET</td><td>show()</td><td><code>proyectos.show</code></td><td>Ver uno</td></tr>
                        <tr><td><code>/proyectos/{proyecto}/edit</code></td><td>GET</td><td>edit()</td><td><code>proyectos.edit</code></td><td>Formulario de edición</td></tr>
                        <tr><td><code>/proyectos/{proyecto}</code></td><td>PUT/PATCH</td><td>update()</td><td><code>proyectos.update</code></td><td>Guardar cambios</td></tr>
                        <tr><td><code>/proyectos/{proyecto}</code></td><td>DELETE</td><td>destroy()</td><td><code>proyectos.destroy</code></td><td>Eliminar</td></tr>
                    </tbody>
                </table>

                <p class="mt-3">Ver todas las rutas registradas:</p>
                <kbd>php artisan route:list --name=proyectos</kbd>

                <p class="mt-3"><strong>Variantes útiles:</strong></p>
@verbatim
<pre><code>// Solo algunas acciones
Route::resource('proyectos', ProyectoController::class)->only(['index', 'show']);

// Todas menos algunas
Route::resource('proyectos', ProyectoController::class)->except(['destroy']);

// Proteger con autenticación
Route::middleware('auth')->group(function () {
    Route::resource('proyectos', ProyectoController::class);
});</code></pre>
@endverbatim
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 6️⃣ Form Requests --}}
        {{-- ============================================================ --}}
        <div id="seccion6" class="card">
            <div class="card-header">
                <h4 class="fw-bold text-primary mb-1">6️⃣ Form Requests: validación avanzada y reutilizable</h4>
            </div>
            <div class="card-body">
                <p>Notaste que las reglas de validación se repiten en <code>store()</code> y <code>update()</code>. Un <strong>Form Request</strong> mueve la validación a su propia clase: controladores más limpios y reglas reutilizables (también las usaremos en la API).</p>

                <div class="section-card bg-blue">
                    <h6>🔷 Crear el Form Request</h6>
                    <kbd>php artisan make:request ProyectoRequest</kbd>
@verbatim
<pre><code>&lt;?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProyectoRequest extends FormRequest
{
    // ¿Este usuario puede hacer esta acción? (true = todos; luego se afina con roles)
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string|min:10',
            'imagen'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'enlace'      => 'nullable|url',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'      => 'El nombre del proyecto es obligatorio.',
            'descripcion.min'      => 'La descripción debe tener al menos :min caracteres.',
            'imagen.max'           => 'La imagen no puede pesar más de 2 MB.',
            'enlace.url'           => 'Escribe un enlace válido (https://...).',
        ];
    }
}</code></pre>
@endverbatim
                </div>

                <div class="section-card bg-blue mt-4">
                    <h6>🔷 Usarlo en el controlador</h6>
@verbatim
<pre><code>use App\Http\Requests\ProyectoRequest;

public function store(ProyectoRequest $request)
{
    // Si llega aquí, los datos YA fueron validados
    $data = $request->validated();

    if ($request->hasFile('imagen')) {
        $data['imagen'] = $request->file('imagen')->store('proyectos', 'public');
    }

    Proyecto::create($data);

    return redirect()->route('proyectos.index')->with('exito', '¡Proyecto creado!');
}

public function update(ProyectoRequest $request, Proyecto $proyecto)
{
    $data = $request->validated();
    // ... mismo manejo de imagen que en la sección 4
    $proyecto->update($data);

    return redirect()->route('proyectos.show', $proyecto)->with('exito', '¡Proyecto actualizado!');
}</code></pre>
@endverbatim
                </div>

                <div class="alert-custom alert-success-custom">
                    <strong>💡 Reglas distintas según la acción:</strong> dentro de <code>rules()</code> puedes preguntar <code>$this->isMethod('post')</code> o usar <code>$this->route('proyecto')</code> para ignorar el registro actual en reglas <code>unique</code>:
                    <code>Rule::unique('proyectos', 'nombre')->ignore($this->route('proyecto'))</code>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 7️⃣ Construcción de API REST --}}
        {{-- ============================================================ --}}
        <div id="seccion7" class="card">
            <div class="card-header">
                <h4 class="fw-bold text-primary mb-1">7️⃣ Módulo 3 — Construcción de API: Endpoints REST</h4>
                <p class="text-muted small mb-1">Rutas API · Controladores de recurso (--api) · Métodos · Respuestas JSON con códigos de estado</p>
            </div>
            <div class="card-body">

                <h6 class="fw-semibold mb-2">📍 7.1 ¿Qué es una API REST?</h6>
                <p>Una <strong>API</strong> permite que otras aplicaciones (una app móvil, un frontend en React/Vue, otro servidor) usen tus datos. <strong>REST</strong> es un estilo de diseño: cada <em>recurso</em> (proyectos) tiene una URL, y el <em>verbo HTTP</em> indica la acción. En lugar de HTML, la API responde <strong>JSON</strong>.</p>

                <table>
                    <thead>
                        <tr><th>Aspecto</th><th>CRUD web (Blade)</th><th>API REST</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Respuesta</td><td>HTML (vistas Blade)</td><td>JSON</td></tr>
                        <tr><td>Archivo de rutas</td><td><code>routes/web.php</code></td><td><code>routes/api.php</code></td></tr>
                        <tr><td>Prefijo de URL</td><td>ninguno</td><td><code>/api</code></td></tr>
                        <tr><td>Estado entre peticiones</td><td>Sesión + cookies</td><td>Sin estado (token en cada petición)</td></tr>
                        <tr><td>CSRF</td><td>Sí (<code>@@csrf</code>)</td><td>No aplica</td></tr>
                        <tr><td>Rutas de recurso</td><td><code>Route::resource</code> (7 rutas)</td><td><code>Route::apiResource</code> (5 rutas)</td></tr>
                        <tr><td>Errores de validación</td><td>Redirección con <code>$errors</code></td><td>JSON con código <code>422</code></td></tr>
                    </tbody>
                </table>

                <h6 class="fw-semibold mt-4 mb-2">📍 7.2 Rutas API: uso de <code>routes/api.php</code></h6>
                <p>En Laravel 11 y 12, el archivo <code>routes/api.php</code> no existe por defecto; se activa con:</p>
                <kbd>php artisan install:api</kbd>
                <p class="small mt-2">Esto crea <code>routes/api.php</code>, instala Laravel Sanctum (autenticación por tokens) y añade la migración de tokens. En Laravel 10 o anterior el archivo ya existe. Todas las rutas de este archivo reciben automáticamente el prefijo <code>/api</code>.</p>

                <div class="section-card bg-blue">
                    <h6>🔷 Ruta de ejemplo mínima</h6>
@verbatim
<pre><code>// routes/api.php
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json(['mensaje' => 'API funcionando', 'version' => 1]);
});

// URL final: http://localhost:8000/api/ping</code></pre>
@endverbatim
                    <p class="small">Prueba abriendo esa URL en el navegador o con <code>curl http://localhost:8000/api/ping</code>.</p>
                </div>

                <h6 class="fw-semibold mt-4 mb-2">📍 7.3 Controladores de recurso para API (<code>--api</code>)</h6>
                <p>Las APIs no necesitan los métodos <code>create()</code> ni <code>edit()</code> (no hay formularios). La bandera <code>--api</code> genera solo los 5 métodos útiles:</p>
                <kbd>php artisan make:controller Api/ProyectoController --api --model=Proyecto</kbd>
                <p class="small mt-2">Se crea en <code>app/Http/Controllers/Api/ProyectoController.php</code>. Guardarlo en la subcarpeta <code>Api</code> evita confundirlo con el controlador web.</p>

                <p class="mt-3">Registro de rutas con <code>apiResource</code>:</p>
@verbatim
<pre><code>// routes/api.php
use App\Http\Controllers\Api\ProyectoController;

Route::apiResource('proyectos', ProyectoController::class);</code></pre>
@endverbatim
                <kbd>php artisan route:list --path=api</kbd>

                <table>
                    <thead>
                        <tr><th>Verbo</th><th>Endpoint</th><th>Método</th><th>Acción</th><th>Código de éxito</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><code>GET</code></td><td><code>/api/proyectos</code></td><td>index()</td><td>Listar todos</td><td><code>200 OK</code></td></tr>
                        <tr><td><code>POST</code></td><td><code>/api/proyectos</code></td><td>store()</td><td>Crear uno</td><td><code>201 Created</code></td></tr>
                        <tr><td><code>GET</code></td><td><code>/api/proyectos/{proyecto}</code></td><td>show()</td><td>Ver uno</td><td><code>200 OK</code></td></tr>
                        <tr><td><code>PUT/PATCH</code></td><td><code>/api/proyectos/{proyecto}</code></td><td>update()</td><td>Actualizar</td><td><code>200 OK</code></td></tr>
                        <tr><td><code>DELETE</code></td><td><code>/api/proyectos/{proyecto}</code></td><td>destroy()</td><td>Eliminar</td><td><code>204 No Content</code></td></tr>
                    </tbody>
                </table>

                <h6 class="fw-semibold mt-4 mb-2">📍 7.4 API Resources: controlar qué JSON se devuelve</h6>
                <p>Devolver el modelo directamente expone todas sus columnas. Un <strong>API Resource</strong> es una capa de transformación que decide exactamente qué campos y con qué formato se envían.</p>
                <kbd>php artisan make:resource ProyectoResource</kbd>
@verbatim
<pre><code>&lt;?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProyectoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'nombre'      => $this->nombre,
            'descripcion' => $this->descripcion,
            'imagen_url'  => $this->imagen ? asset('storage/' . $this->imagen) : null,
            'enlace'      => $this->enlace,
            'creado_en'   => $this->created_at->toDateTimeString(),
        ];
    }
}</code></pre>
@endverbatim

                <h6 class="fw-semibold mt-4 mb-2">📍 7.5 Métodos del controlador API (completo)</h6>
                <div class="section-card bg-blue">
                    <h6>🔷 <code>app/Http/Controllers/Api/ProyectoController.php</code></h6>
@verbatim
<pre><code>&lt;?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProyectoRequest;
use App\Http\Resources\ProyectoResource;
use App\Models\Proyecto;
use Illuminate\Support\Facades\Storage;

class ProyectoController extends Controller
{
    // GET /api/proyectos  → 200
    public function index()
    {
        $proyectos = Proyecto::latest()->paginate(10);

        return ProyectoResource::collection($proyectos);
    }

    // POST /api/proyectos  → 201
    public function store(ProyectoRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('proyectos', 'public');
        }

        $proyecto = Proyecto::create($data);

        return (new ProyectoResource($proyecto))
            ->response()
            ->setStatusCode(201);
    }

    // GET /api/proyectos/{proyecto}  → 200 (o 404 automático)
    public function show(Proyecto $proyecto)
    {
        return new ProyectoResource($proyecto);
    }

    // PUT|PATCH /api/proyectos/{proyecto}  → 200
    public function update(ProyectoRequest $request, Proyecto $proyecto)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            if ($proyecto->imagen) {
                Storage::disk('public')->delete($proyecto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('proyectos', 'public');
        } else {
            unset($data['imagen']);
        }

        $proyecto->update($data);

        return new ProyectoResource($proyecto);
    }

    // DELETE /api/proyectos/{proyecto}  → 204 (sin cuerpo)
    public function destroy(Proyecto $proyecto)
    {
        if ($proyecto->imagen) {
            Storage::disk('public')->delete($proyecto->imagen);
        }

        $proyecto->delete();

        return response()->noContent();
    }
}</code></pre>
@endverbatim
                    <p class="small">✅ Reutilizamos <code>ProyectoRequest</code> de la sección 6. Si la validación falla y el cliente envía el encabezado <code>Accept: application/json</code>, Laravel responde automáticamente con JSON y código <code>422</code> (no redirige).</p>
                </div>

                <h6 class="fw-semibold mt-4 mb-2">📍 7.6 Respuestas JSON con códigos de estado</h6>
                <p>El <strong>código de estado HTTP</strong> le dice al cliente qué pasó, sin tener que leer el cuerpo de la respuesta.</p>
                <table>
                    <thead>
                        <tr><th>Código</th><th>Nombre</th><th>Cuándo usarlo</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><code>200</code></td><td>OK</td><td>Lectura o actualización exitosa</td></tr>
                        <tr><td><code>201</code></td><td>Created</td><td>Recurso creado correctamente (<code>POST</code>)</td></tr>
                        <tr><td><code>204</code></td><td>No Content</td><td>Eliminado correctamente, sin cuerpo en la respuesta</td></tr>
                        <tr><td><code>400</code></td><td>Bad Request</td><td>Petición mal formada</td></tr>
                        <tr><td><code>401</code></td><td>Unauthorized</td><td>No autenticado (falta o es inválido el token)</td></tr>
                        <tr><td><code>403</code></td><td>Forbidden</td><td>Autenticado, pero sin permiso</td></tr>
                        <tr><td><code>404</code></td><td>Not Found</td><td>El recurso no existe</td></tr>
                        <tr><td><code>422</code></td><td>Unprocessable Entity</td><td>Falló la validación de datos</td></tr>
                        <tr><td><code>429</code></td><td>Too Many Requests</td><td>Se superó el límite de peticiones</td></tr>
                        <tr><td><code>500</code></td><td>Server Error</td><td>Error inesperado del servidor</td></tr>
                    </tbody>
                </table>

                <p class="mt-3"><strong>Ejemplos de respuestas reales:</strong></p>

                <p class="mb-1"><code>GET /api/proyectos/1</code> → <strong>200 OK</strong></p>
@verbatim
<pre><code>{
    "data": {
        "id": 1,
        "nombre": "Mi Tienda en Línea",
        "descripcion": "E-commerce hecho con Laravel y Bootstrap",
        "imagen_url": "http://localhost:8000/storage/proyectos/tienda.png",
        "enlace": "https://mitienda.test",
        "creado_en": "2026-11-10 14:32:05"
    }
}</code></pre>
@endverbatim

                <p class="mb-1"><code>POST /api/proyectos</code> con datos inválidos → <strong>422 Unprocessable Entity</strong></p>
@verbatim
<pre><code>{
    "message": "El nombre del proyecto es obligatorio. (and 1 more error)",
    "errors": {
        "nombre": ["El nombre del proyecto es obligatorio."],
        "descripcion": ["La descripción debe tener al menos 10 caracteres."]
    }
}</code></pre>
@endverbatim

                <p class="mb-1"><code>GET /api/proyectos/999</code> → <strong>404 Not Found</strong></p>
@verbatim
<pre><code>{
    "message": "No query results for model [App\\Models\\Proyecto] 999"
}</code></pre>
@endverbatim

                <p class="mt-3"><strong>Respuestas JSON manuales</strong> (para casos personalizados):</p>
@verbatim
<pre><code>return response()->json(['mensaje' => 'Proyecto no encontrado'], 404);

return response()->json([
    'ok'   => true,
    'data' => $proyecto,
], 201);

return response()->noContent();   // 204</code></pre>
@endverbatim

                <h6 class="fw-semibold mt-4 mb-2">📍 7.7 Probar los endpoints</h6>
                <p>Herramientas: <strong>Postman</strong>, <strong>Insomnia</strong>, <strong>Thunder Client</strong> (extensión de VS Code) o <code>curl</code> en terminal. <strong>Siempre envía</strong> <code>Accept: application/json</code>.</p>
@verbatim
<pre><code># Listar
curl -H "Accept: application/json" http://localhost:8000/api/proyectos

# Ver uno
curl -H "Accept: application/json" http://localhost:8000/api/proyectos/1

# Crear (JSON)
curl -X POST http://localhost:8000/api/proyectos \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"nombre":"Blog personal","descripcion":"Blog hecho con Laravel 12","enlace":"https://blog.test"}'

# Actualizar
curl -X PUT http://localhost:8000/api/proyectos/1 \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"nombre":"Blog v2","descripcion":"Blog rediseñado con Laravel 12"}'

# Eliminar
curl -X DELETE -H "Accept: application/json" http://localhost:8000/api/proyectos/1 -i</code></pre>
@endverbatim

                <div class="alert-custom alert-warning-custom">
                    <strong>⚠️ Subir archivos en <code>PUT</code>:</strong> PHP no lee archivos de peticiones <code>PUT</code> con <code>multipart/form-data</code>. Para actualizar con imagen, envía un <code>POST</code> con el campo extra <code>_method=PUT</code> (form-data en Postman), o crea un endpoint aparte para la imagen.
                </div>

                <h6 class="fw-semibold mt-4 mb-2">📍 7.8 Proteger la API con Sanctum (tokens)</h6>
                <p>Hasta ahora cualquiera puede borrar proyectos. Con <strong>Sanctum</strong> exigimos un token para las acciones que modifican datos.</p>
@verbatim
<pre><code>// routes/api.php
use App\Http\Controllers\Api\ProyectoController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Pública: login que devuelve un token
Route::post('/login', function (Request $request) {
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Credenciales incorrectas'], 401);
    }

    return response()->json([
        'token' => $user->createToken('api')->plainTextToken,
    ]);
});

// Lectura pública
Route::apiResource('proyectos', ProyectoController::class)->only(['index', 'show']);

// Escritura protegida
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('proyectos', ProyectoController::class)->only(['store', 'update', 'destroy']);
});</code></pre>
@endverbatim
                <p>El modelo <code>User</code> debe usar el trait <code>HasApiTokens</code> (<code>use Laravel\Sanctum\HasApiTokens;</code>). El cliente envía el token en cada petición:</p>
@verbatim
<pre><code>curl -X DELETE http://localhost:8000/api/proyectos/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|abcDEF123tokenGenerado"</code></pre>
@endverbatim
                <p class="small">Sin token válido la API responde <code>401 Unauthorized</code>.</p>

                <h6 class="fw-semibold mt-4 mb-2">📍 7.9 Versionado y buenas prácticas REST</h6>
                <ul>
                    <li><strong>Sustantivos en plural</strong> y en minúsculas: <code>/api/proyectos</code>, no <code>/api/obtenerProyectos</code>.</li>
                    <li><strong>El verbo HTTP es la acción</strong>: no uses <code>/api/proyectos/eliminar/1</code>; usa <code>DELETE /api/proyectos/1</code>.</li>
                    <li><strong>Versiona tu API</strong> para poder cambiarla sin romper clientes: <code>Route::prefix('v1')->group(...)</code> → <code>/api/v1/proyectos</code>.</li>
                    <li><strong>Pagina siempre</strong> las colecciones (<code>paginate()</code>); nunca devuelvas miles de filas.</li>
                    <li><strong>Usa códigos de estado correctos</strong>; no devuelvas <code>200</code> con un mensaje de error en el cuerpo.</li>
                    <li><strong>Nunca expongas</strong> columnas sensibles (<code>password</code>, tokens): por eso usamos API Resources.</li>
                    <li><strong>Limita peticiones</strong> con el middleware <code>throttle:60,1</code> (60 por minuto).</li>
                </ul>

                <h6 class="fw-semibold mt-4 mb-2">📍 7.10 Pruebas automáticas del endpoint</h6>
                <kbd>php artisan make:test ProyectoApiTest</kbd>
@verbatim
<pre><code>&lt;?php

namespace Tests\Feature;

use App\Models\Proyecto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProyectoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_lista_proyectos(): void
    {
        Proyecto::create(['nombre' => 'Demo', 'descripcion' => 'Descripción de prueba']);

        $this->getJson('/api/proyectos')
             ->assertOk()
             ->assertJsonCount(1, 'data');
    }

    public function test_crea_proyecto_y_devuelve_201(): void
    {
        $this->postJson('/api/proyectos', [
            'nombre'      => 'Nuevo',
            'descripcion' => 'Descripción suficientemente larga',
        ])->assertCreated()
          ->assertJsonPath('data.nombre', 'Nuevo');

        $this->assertDatabaseHas('proyectos', ['nombre' => 'Nuevo']);
    }

    public function test_valida_datos_con_422(): void
    {
        $this->postJson('/api/proyectos', [])
             ->assertStatus(422)
             ->assertJsonValidationErrors(['nombre', 'descripcion']);
    }

    public function test_404_si_no_existe(): void
    {
        $this->getJson('/api/proyectos/999')->assertNotFound();
    }
}</code></pre>
@endverbatim
                <kbd>php artisan test</kbd>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 8️⃣ Errores comunes --}}
        {{-- ============================================================ --}}
        <div id="seccion8" class="card">
            <div class="card-header">
                <h4 class="fw-bold text-primary mb-1">8️⃣ Errores comunes y cómo resolverlos</h4>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr><th>Síntoma</th><th>Causa probable</th><th>Solución</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>419 Page Expired</code></td>
                            <td>Falta <code>@@csrf</code> en el formulario</td>
                            <td>Agregar <code>@@csrf</code> dentro del <code>&lt;form&gt;</code></td>
                        </tr>
                        <tr>
                            <td><code>405 Method Not Allowed</code></td>
                            <td>Falta <code>@@method('PUT')</code> o <code>@@method('DELETE')</code></td>
                            <td>Formulario con <code>method="POST"</code> + <code>@@method</code></td>
                        </tr>
                        <tr>
                            <td><code>MassAssignmentException</code></td>
                            <td>El campo no está en <code>$fillable</code></td>
                            <td>Agregar la columna a <code>$fillable</code> del modelo</td>
                        </tr>
                        <tr>
                            <td>La imagen se guarda pero no se ve</td>
                            <td>No existe el enlace simbólico</td>
                            <td><code>php artisan storage:link</code></td>
                        </tr>
                        <tr>
                            <td><code>$request->file()</code> llega vacío</td>
                            <td>Falta <code>enctype="multipart/form-data"</code></td>
                            <td>Agregar el atributo al <code>&lt;form&gt;</code></td>
                        </tr>
                        <tr>
                            <td>La API redirige a <code>/login</code> o a una página HTML</td>
                            <td>Falta el encabezado <code>Accept: application/json</code></td>
                            <td>Enviar siempre ese encabezado en Postman/curl</td>
                        </tr>
                        <tr>
                            <td><code>Class "Str" not found</code> en un controlador</td>
                            <td>Falta el <code>use</code></td>
                            <td><code>use Illuminate\Support\Str;</code> (en Blade ya está disponible)</td>
                        </tr>
                        <tr>
                            <td><code>Route [proyectos.index] not defined</code></td>
                            <td>No se registró <code>Route::resource</code></td>
                            <td>Revisar con <code>php artisan route:list</code></td>
                        </tr>
                        <tr>
                            <td><code>Undefined variable $proyecto</code></td>
                            <td>No se pasó con <code>compact()</code></td>
                            <td><code>return view('...', compact('proyecto'));</code></td>
                        </tr>
                        <tr>
                            <td>Cambios en rutas no se reflejan</td>
                            <td>Caché de rutas o de configuración</td>
                            <td><code>php artisan optimize:clear</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 9️⃣ Resumen --}}
        {{-- ============================================================ --}}
        <div id="seccion9" class="card">
            <div class="card-header">
                <h4 class="fw-bold text-primary mb-1">📝 Resumen — Lo que debes dominar al finalizar la Unidad 3</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr><th>Tema</th><th>¿Qué debes saber hacer? ✅</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Create</strong></td>
                                <td>Crear modelo y migración, definir <code>$fillable</code>, validar en el controlador, subir imágenes, guardar con <code>create()</code>, mostrar errores y mensajes de éxito, usar <code>old()</code></td>
                            </tr>
                            <tr>
                                <td><strong>Read</strong></td>
                                <td>Listar con <code>paginate()</code>, mostrar un registro con <code>show()</code>, usar Route Model Binding, manejar listas vacías con <code>@@forelse</code></td>
                            </tr>
                            <tr>
                                <td><strong>Update</strong></td>
                                <td>Precargar datos en el formulario de edición, usar <code>@@method('PUT')</code>, reemplazar imágenes eliminando la anterior, actualizar con <code>update()</code></td>
                            </tr>
                            <tr>
                                <td><strong>Delete</strong></td>
                                <td>Confirmar antes de borrar, eliminar archivos asociados, redirigir con mensaje, conocer SoftDeletes</td>
                            </tr>
                            <tr>
                                <td><strong>Rutas de recurso</strong></td>
                                <td>Generar las 7 rutas con <code>Route::resource</code>, usar <code>only()</code>/<code>except()</code>, listar con <code>route:list</code></td>
                            </tr>
                            <tr>
                                <td><strong>Form Requests</strong></td>
                                <td>Crear con <code>make:request</code>, definir <code>rules()</code> y <code>messages()</code>, reutilizar en <code>store</code> y <code>update</code></td>
                            </tr>
                            <tr>
                                <td><strong>API REST</strong></td>
                                <td>Activar <code>routes/api.php</code>, crear controladores <code>--api</code>, registrar con <code>apiResource</code>, devolver JSON con API Resources, usar códigos <code>200/201/204/401/404/422</code>, probar con Postman/curl y proteger con Sanctum</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h6 class="fw-semibold mt-4 mb-2">🧰 Comandos de la unidad</h6>
                <table>
                    <thead><tr><th>Comando</th><th>Para qué sirve</th></tr></thead>
                    <tbody>
                        <tr><td><code>php artisan make:model Proyecto -m</code></td><td>Modelo + migración</td></tr>
                        <tr><td><code>php artisan migrate</code></td><td>Crear las tablas</td></tr>
                        <tr><td><code>php artisan storage:link</code></td><td>Hacer públicas las imágenes subidas</td></tr>
                        <tr><td><code>php artisan make:controller ProyectoController --resource --model=Proyecto</code></td><td>Controlador CRUD web</td></tr>
                        <tr><td><code>php artisan make:request ProyectoRequest</code></td><td>Validación reutilizable</td></tr>
                        <tr><td><code>php artisan install:api</code></td><td>Activar API y Sanctum</td></tr>
                        <tr><td><code>php artisan make:controller Api/ProyectoController --api --model=Proyecto</code></td><td>Controlador de API</td></tr>
                        <tr><td><code>php artisan make:resource ProyectoResource</code></td><td>Transformar modelo a JSON</td></tr>
                        <tr><td><code>php artisan route:list</code></td><td>Ver todas las rutas</td></tr>
                        <tr><td><code>php artisan test</code></td><td>Ejecutar pruebas</td></tr>
                    </tbody>
                </table>

                <h6 class="fw-semibold mt-4 mb-2">🏋️ Ejercicios propuestos</h6>
                <ol>
                    <li>Agrega el campo <code>tecnologias</code> (texto) a Proyecto: nueva migración, formulario, validación y mostrarlo en <code>show</code>.</li>
                    <li>Añade un buscador en <code>index()</code> con <code>Proyecto::where('nombre', 'like', "%{$request->q}%")</code>.</li>
                    <li>Implementa SoftDeletes y una vista de "Papelera" con opción de restaurar.</li>
                    <li>Agrega <code>GET /api/proyectos?q=laravel</code> para filtrar en la API.</li>
                    <li>Escribe una prueba que verifique que <code>DELETE /api/proyectos/1</code> sin token devuelve <code>401</code>.</li>
                </ol>

                <div class="alert-custom alert-success-custom mt-4 mb-0">
                    <strong>🎉 ¡Felicidades!</strong> Con esta unidad ya puedes construir tanto aplicaciones web completas como APIs REST con Laravel. Un CRUD es el corazón de casi cualquier sistema: practica con tus propios proyectos y experimenta con nuevas funcionalidades. 💪😊
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

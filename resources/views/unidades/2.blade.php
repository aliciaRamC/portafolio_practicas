@extends('layouts.app')

@section('title', 'Unidad 2 — Laravel Básico · Panel de Control')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('temario') }}">Temario Completo</a></li>
    <li class="breadcrumb-item active" aria-current="page">Unidad 2 — Laravel Básico</li>
@endsection

@section('content')
<style>
    /* Todo el CSS está limitado a .u2 para no romper el resto del dashboard */
    .u2 {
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

        --bg-card: #ffffff;
        --text-main: #1f2937;
        --text-muted: #6b7280;
        --border-color: var(--violet-100);
        --heading: var(--violet-900);
        --accent: var(--violet-600);
        --code-inline-bg: #f3e8ff;
        --code-inline-text: var(--violet-700);
        --code-block-bg: #1e1b4b;
        --code-block-text: #a7f3d0;
        --table-header-bg: var(--violet-50);
        --table-header-text: var(--violet-800);
        --table-border: var(--violet-100);
        --table-row-even: #fbf8ff;
        --kbd-bg: #1e293b;
        --kbd-text: #ffffff;
        --green-bg: #f0fdf4;   --green-line: #16a34a; --green-text: #166534;
        --red-bg: #fef2f2;     --red-line: #dc2626;   --red-text: #991b1b;
        --yellow-bg: #fefce8;  --yellow-line: #ca8a04; --yellow-text: #854d0e;
        --blue-bg: #eff6ff;    --blue-line: #2563eb;  --blue-text: #1e40af;

        color: var(--text-main);
        line-height: 1.7;
    }

    @media (prefers-color-scheme: dark) {
        .u2 {
            --bg-card: #2a2438;
            --text-main: #e9d5ff;
            --text-muted: #b4add6;
            --border-color: #44405c;
            --heading: var(--violet-300);
            --accent: var(--violet-400);
            --code-inline-bg: #3b3256;
            --code-inline-text: #e9d5ff;
            --code-block-bg: #0f0f23;
            --code-block-text: #bbf7d0;
            --table-header-bg: #3b3256;
            --table-header-text: var(--violet-200);
            --table-border: #44405c;
            --table-row-even: #2f2940;
            --kbd-bg: #44405c;
            --kbd-text: #f8fafc;
            --green-bg: #1a2f1f;  --green-text: #bbf7d0;
            --red-bg: #2f1a1a;    --red-text: #fecaca;
            --yellow-bg: #2f2a14; --yellow-text: #fde68a;
            --blue-bg: #172036;   --blue-text: #bfdbfe;
        }
    }

    .u2 .card {
        border: 1px solid var(--border-color);
        border-radius: 1rem;
        background: var(--bg-card);
        box-shadow: 0 1px 4px rgba(124, 58, 237, 0.04);
        margin-bottom: 1.25rem;
    }
    .u2 .card-header {
        background: transparent;
        border-bottom: 1px solid var(--border-color);
        padding: 1.25rem 2rem 0.75rem;
    }
    .u2 .card-body { padding: 1.5rem 2rem; color: var(--text-main); }

    .u2 h2, .u2 h4, .u2 h5, .u2 h6 { color: var(--heading); font-weight: 700; line-height: 1.3; }
    .u2 h2 { font-size: 1.75rem; }
    .u2 h4 { font-size: 1.25rem; }
    .u2 h5 { font-size: 1.1rem; }
    .u2 h6 { font-size: 1rem; margin-bottom: 0.5rem; }
    .u2 .text-primary { color: var(--accent) !important; }
    .u2 .text-muted { color: var(--text-muted) !important; }
    .u2 p, .u2 li { color: var(--text-main); margin-bottom: 0.6rem; }
    .u2 ul, .u2 ol { padding-left: 1.4rem; }

    .u2 .btn-primary { background: var(--violet-gradient); border: none; font-weight: 500; }
    .u2 .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(124, 58, 237, .25); }
    .u2 .btn-light { border: 1px solid var(--violet-200); background: var(--bg-card); color: var(--text-main); }
    .u2 .btn-light:hover { background: var(--violet-50); border-color: var(--violet-300); color: #1f2937; }

    /* Índice */
    .u2 .index-card {
        display: block; padding: 1.25rem; border-radius: 1rem; text-align: center;
        text-decoration: none; border: 2px solid transparent; background: var(--bg-card);
        transition: all .25s ease; height: 100%;
    }
    .u2 .index-card:hover { border-color: var(--violet-300); transform: translateY(-2px); }
    .u2 .index-card .num { display: block; font-size: 1.6rem; font-weight: 700; color: var(--accent); }
    .u2 .index-card span.t { color: var(--text-main); font-weight: 500; }

    /* Anclas con la cabecera fija del dashboard */
    .u2 .card[id] { scroll-margin-top: 90px; }

    /* Notas de color */
    .u2 .note {
        border-left: 3px solid; border-radius: .6rem; padding: 1rem 1.25rem; margin: 1rem 0;
    }
    .u2 .note p:last-child { margin-bottom: 0; }
    .u2 .note-green  { background: var(--green-bg);  border-color: var(--green-line);  color: var(--green-text); }
    .u2 .note-red    { background: var(--red-bg);    border-color: var(--red-line);    color: var(--red-text); }
    .u2 .note-yellow { background: var(--yellow-bg); border-color: var(--yellow-line); color: var(--yellow-text); }
    .u2 .note-blue   { background: var(--blue-bg);   border-color: var(--blue-line);   color: var(--blue-text); }
    .u2 .note p, .u2 .note h6, .u2 .note li { color: inherit; }

    /* Código */
    .u2 code {
        background: var(--code-inline-bg); color: var(--code-inline-text);
        padding: 2px 8px; border-radius: 6px; font-size: .875rem;
        font-family: Consolas, Monaco, monospace; word-wrap: break-word;
    }
    .u2 pre { margin: 1rem 0; border-radius: .5rem; overflow-x: auto; }
    .u2 pre code {
        display: block; padding: 1.25rem; background: var(--code-block-bg);
        color: var(--code-block-text); font-size: .85rem; line-height: 1.6; white-space: pre;
    }
    .u2 kbd {
        display: inline-block; background: var(--kbd-bg); color: var(--kbd-text);
        padding: .4rem .8rem; border-radius: .375rem; font-family: Consolas, monospace; font-size: .875rem;
    }

    /* Tablas */
    .u2 table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
    .u2 th, .u2 td { border: 1px solid var(--table-border); padding: .7rem 1rem; text-align: left; color: var(--text-main); }
    .u2 th { background: var(--table-header-bg); color: var(--table-header-text); font-weight: 600; }
    .u2 tbody tr:nth-child(even) { background: var(--table-row-even); }

    @media (max-width: 992px) {
        .u2 .card-body { padding: 1.25rem; }
        .u2 .card-header { padding: 1rem 1.25rem .5rem; }
    }
    @media (max-width: 576px) {
        .u2 .card-body { padding: 1rem; }
        .u2 h2 { font-size: 1.4rem; }
        .u2 pre code { padding: 1rem; font-size: .75rem; }
    }
    @media print {
        .u2 .no-print { display: none !important; }
        .u2 .card { break-inside: avoid; box-shadow: none; }
    }
</style>

<div class="u2">

    {{-- ===== Encabezado ===== --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="mb-1">📘 Unidad 2 — Laravel Básico</h2>
            <p class="text-muted mb-0 small">Rutas · Controladores · Blade · Eloquent ORM · Migraciones</p>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="{{ route('temario') }}" class="btn btn-light shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            <button type="button" class="btn btn-primary shadow-sm" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Imprimir
            </button>
        </div>
    </div>

    {{-- ===== Índice ===== --}}
    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">📋 Temario de la unidad</h5>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a href="#seccion1" class="index-card">
                        <span class="num">1</span>
                        <span class="t">Rutas: GET, POST, parámetros y grupos</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#seccion2" class="index-card">
                        <span class="num">2</span>
                        <span class="t">Controladores y lógica de negocio</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#seccion3" class="index-card">
                        <span class="num">3</span>
                        <span class="t">Vistas con Blade: herencia y componentes</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#seccion4" class="index-card">
                        <span class="num">4</span>
                        <span class="t">Eloquent ORM y migraciones a base de datos</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 1. RUTAS                                              --}}
    {{-- ===================================================== --}}
    <div id="seccion1" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">1️⃣ Rutas: GET, POST, parámetros y grupos</h4>
        </div>
        <div class="card-body">

            <h6>📍 ¿Qué son las rutas?</h6>
            <p>Las rutas definen qué URL puede visitar el usuario y qué código se ejecuta al entrar. Se escriben en <code>routes/web.php</code> (páginas web) o <code>routes/api.php</code> (servicios y APIs).</p>

            <div class="note note-green">
                <h6>🟢 Método GET</h6>
                <p>El más común. Sirve para <strong>pedir y mostrar</strong> información. Los datos viajan en la URL.</p>
@verbatim
<pre><code>use Illuminate\Support\Facades\Route;

Route::get('/saludo', function () {
    return '¡Hola desde Laravel!';
});</code></pre>
@endverbatim
            </div>

            <div class="note note-red">
                <h6>🔴 Método POST</h6>
                <p>Sirve para <strong>enviar datos</strong> al servidor (formularios). Los datos no aparecen en la URL.</p>
                <p><strong>⚠️ Obligatorio:</strong> todo formulario POST debe incluir la directiva <code>@@csrf</code> para protegerse de ataques CSRF; sin ella Laravel responde con error 419.</p>
@verbatim
<pre><code>use Illuminate\Http\Request;

Route::post('/guardar', function (Request $request) {
    return 'Recibido: ' . $request->input('nombre');
})->name('guardar');</code></pre>

<p style="margin-bottom:0">Formulario que la usa:</p>
<pre><code>&lt;form action="{{ route('guardar') }}" method="POST"&gt;
    @csrf
    &lt;input type="text" name="nombre" placeholder="Tu nombre"&gt;
    &lt;button type="submit"&gt;Enviar&lt;/button&gt;
&lt;/form&gt;</code></pre>
@endverbatim
            </div>

            <h6 class="mt-4">🔁 Otros métodos HTTP</h6>
            <p>Además de GET y POST existen <code>put</code>/<code>patch</code> (actualizar), <code>delete</code> (eliminar) y <code>any</code>/<code>match</code> (varios métodos). Los navegadores solo envían GET y POST desde un formulario, por eso Blade usa <code>@@method('PUT')</code> para "simular" los demás.</p>
@verbatim
<pre><code>Route::put('/usuarios/{id}', function ($id) {
    return "Actualizando el usuario $id";
});

Route::delete('/usuarios/{id}', function ($id) {
    return "Eliminando el usuario $id";
});

// Responde a GET y POST en la misma URL
Route::match(['get', 'post'], '/contacto', function () {
    return 'Contacto';
});</code></pre>
@endverbatim

            <h6 class="mt-4">📦 Parámetros en rutas</h6>
            <p>Captura valores de la URL con llaves <code>{ }</code>. Un <code>?</code> los vuelve opcionales (y entonces la función necesita un valor por defecto).</p>
@verbatim
<pre><code>// Obligatorio
Route::get('/usuario/{id}', function ($id) {
    return "Mostrando el usuario con ID: $id";
});

// Opcional
Route::get('/producto/{nombre?}', function ($nombre = 'ninguno') {
    return "Producto: $nombre";
});

// Con validación (solo números)
Route::get('/pedido/{id}', function ($id) {
    return "Pedido #$id";
})->where('id', '[0-9]+');   // atajo: ->whereNumber('id')

// Varios parámetros
Route::get('/categoria/{cat}/producto/{id}', function ($cat, $id) {
    return "Categoría $cat, producto $id";
});</code></pre>
@endverbatim

            <h6 class="mt-4">🏷️ Nombres de rutas</h6>
            <p>Ponerle nombre a una ruta permite generar enlaces sin escribir la URL completa; si la URL cambia, los enlaces siguen funcionando.</p>
@verbatim
<pre><code>Route::get('/perfil', function () {
    return 'Tu perfil';
})->name('perfil');

// En PHP:   route('perfil')
// En Blade: &lt;a href="{{ route('perfil') }}"&gt;Mi perfil&lt;/a&gt;
// Con parámetros: route('usuarios.show', ['id' => 5])</code></pre>
@endverbatim

            <h6 class="mt-4">📂 Grupos de rutas</h6>
            <p>Agrupan rutas con características comunes: prefijo de URL, prefijo de nombre y middleware.</p>
@verbatim
<pre><code>Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')          // solo usuarios con sesión iniciada
    ->group(function () {

        Route::get('/usuarios', function () {
            return 'Panel de usuarios';
        })->name('usuarios');        // nombre final: admin.usuarios

        Route::get('/configuracion', function () {
            return 'Configuración';
        })->name('configuracion');   // nombre final: admin.configuracion
    });

// URLs resultantes: /admin/usuarios  y  /admin/configuracion</code></pre>
@endverbatim

            <h6 class="mt-4">🧭 Rutas útiles extra</h6>
@verbatim
<pre><code>Route::view('/acerca', 'acerca');            // devuelve la vista resources/views/acerca.blade.php
Route::redirect('/inicio', '/');             // redirección 301/302

Route::fallback(function () {                // cuando ninguna ruta coincide
    return response('Página no encontrada', 404);
});</code></pre>
@endverbatim
            <p>Para ver todas las rutas registradas en tu proyecto:</p>
            <kbd>php artisan route:list</kbd>

            <h6 class="mt-4">🧪 Ejercicio práctico — Rutas</h6>
@verbatim
<pre><code>&lt;?php
use Illuminate\Support\Facades\Route;

// 1. Ruta simple con GET
Route::get('/', function () {
    return view('bienvenida');
})->name('inicio');

// 2. Ruta con parámetro en la URL
Route::get('/saludo/{nombre}', function ($nombre) {
    return "¡Hola, {$nombre}! Bienvenido a tu primera ruta con parámetro.";
})->name('saludo');

// 3. Ruta con parámetro OPCIONAL
Route::get('/producto/{nombre?}', function ($nombre = 'Sin nombre') {
    return "Viendo el producto: {$nombre}";
})->name('producto');

// 4. Ruta con validación de parámetros
Route::get('/usuario/{id}', function ($id) {
    return "ID del usuario: {$id}";
})->where('id', '[0-9]+')->name('usuario.detalle');

// 5. Grupo con prefijo
Route::prefix('admin')->group(function () {
    Route::get('/panel', fn () => 'Panel de administración');
});</code></pre>
@endverbatim
            <div class="note note-blue">
                <p><strong>Pruébalo:</strong> inicia el servidor con <code>php artisan serve</code> y visita <code>http://127.0.0.1:8000/saludo/Ana</code>.</p>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 2. CONTROLADORES                                      --}}
    {{-- ===================================================== --}}
    <div id="seccion2" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">2️⃣ Controladores y lógica de negocio</h4>
        </div>
        <div class="card-body">

            <h6>🎯 ¿Qué es un controlador?</h6>
            <p>Es una clase donde agrupas la lógica de tu aplicación. En lugar de escribir todo dentro de <code>routes/web.php</code>, la ruta solo apunta a un método del controlador. Así el código queda ordenado, reutilizable y fácil de mantener.</p>

            <h6>✅ Crear un controlador</h6>
            <kbd>php artisan make:controller UsuarioController</kbd>
            <p class="text-muted small mt-2">Se crea en <code>app/Http/Controllers/UsuarioController.php</code>.</p>
            <p>Con la opción <code>--resource</code> ya incluye los 7 métodos estándar vacíos:</p>
            <kbd>php artisan make:controller UsuarioController --resource</kbd>

            <h6 class="mt-4">📝 Estructura de un controlador (CRUD)</h6>
@verbatim
<pre><code>&lt;?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // GET /usuarios — listado
    public function index()
    {
        $usuarios = [
            ['id' => 1, 'nombre' => 'María López', 'email' => 'maria@ejemplo.com'],
            ['id' => 2, 'nombre' => 'Juan Pérez',  'email' => 'juan@ejemplo.com'],
            ['id' => 3, 'nombre' => 'Ana García',  'email' => 'ana@ejemplo.com'],
        ];

        // Pasa los datos a la vista resources/views/usuarios/index.blade.php
        return view('usuarios.index', compact('usuarios'));
    }

    // GET /usuarios/crear — formulario
    public function create()
    {
        return view('usuarios.create');
    }

    // POST /usuarios — guardar
    public function store(Request $request)
    {
        // 🧠 Lógica de negocio: validar
        $datos = $request->validate([
            'nombre' => 'required|min:3',
            'email'  => 'required|email|unique:usuarios,email',
        ]);

        // Aquí guardarías en la BD (ver sección 4)
        return redirect()->route('usuarios.index')
                         ->with('ok', "Usuario {$datos['nombre']} guardado");
    }

    // GET /usuarios/{id} — detalle
    public function show($id)
    {
        return "Mostrando el usuario con ID: $id";
    }

    // GET /usuarios/{id}/editar — formulario de edición
    public function edit($id)
    {
        return "Editando el usuario con ID: $id";
    }

    // PUT /usuarios/{id} — actualizar
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|min:3',
            'email'  => 'required|email',
        ]);

        return "Usuario $id actualizado: {$request->nombre}";
    }

    // DELETE /usuarios/{id} — eliminar
    public function destroy($id)
    {
        return "Usuario $id eliminado";
    }
}</code></pre>
@endverbatim

            <h6 class="mt-4">🔗 Conectar rutas con el controlador</h6>
@verbatim
<pre><code>use App\Http\Controllers\UsuarioController;

Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/{id}', [UsuarioController::class, 'show'])->name('usuarios.show');
Route::get('/usuarios/{id}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

// ✨ Atajo: crea las 7 rutas de arriba de una sola vez
// Route::resource('usuarios', UsuarioController::class);</code></pre>
@endverbatim
            <div class="note note-yellow">
                <p><strong>⚠️ Ojo con el orden:</strong> <code>/usuarios/crear</code> debe declararse <em>antes</em> que <code>/usuarios/{id}</code>; si no, Laravel interpreta "crear" como un ID. <code>Route::resource</code> ya lo hace bien por ti.</p>
            </div>

            <h6 class="mt-4">📥 Trabajar con la petición (Request)</h6>
@verbatim
<pre><code>$request->input('nombre');          // un campo del formulario
$request->nombre;                   // atajo
$request->all();                    // todos los campos
$request->only(['nombre', 'email']);
$request->has('edad');              // ¿viene el campo?</code></pre>
@endverbatim

            <h6 class="mt-4">✔️ Validación y errores en la vista</h6>
            <p>Si la validación falla, Laravel regresa al formulario y guarda los errores en la variable <code>$errors</code>; la función <code>old()</code> conserva lo que el usuario ya escribió.</p>
@verbatim
<pre><code>&lt;form action="{{ route('usuarios.store') }}" method="POST"&gt;
    @csrf

    &lt;input type="text" name="nombre" value="{{ old('nombre') }}"&gt;
    @error('nombre')
        &lt;small style="color:red"&gt;{{ $message }}&lt;/small&gt;
    @enderror

    &lt;input type="email" name="email" value="{{ old('email') }}"&gt;
    @error('email')
        &lt;small style="color:red"&gt;{{ $message }}&lt;/small&gt;
    @enderror

    &lt;button type="submit"&gt;Guardar&lt;/button&gt;
&lt;/form&gt;</code></pre>
@endverbatim

            <h6 class="mt-4">💡 ¿Qué es la lógica de negocio?</h6>
            <p>Son las reglas que definen cómo funciona tu aplicación. <strong>Nunca</strong> van en las vistas; van en controladores o modelos.</p>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Regla de negocio</th><th>¿Dónde va?</th><th>Código</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>El nombre no puede estar vacío</td>
                            <td>Método <code>store()</code></td>
                            <td><code>'nombre' => 'required|min:3'</code></td>
                        </tr>
                        <tr>
                            <td>El correo debe ser único</td>
                            <td>Método <code>store()</code></td>
                            <td><code>'email' => 'unique:usuarios'</code></td>
                        </tr>
                        <tr>
                            <td>Calcular total con IVA (16 %)</td>
                            <td>Modelo o controlador</td>
                            <td><code>$total = $subtotal * 1.16;</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="note note-yellow">
                <p><strong>⚠️ Regla de oro:</strong> las vistas <em>solo muestran</em> información. Las reglas y los cálculos siempre van en controladores o modelos.</p>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 3. BLADE                                              --}}
    {{-- ===================================================== --}}
    <div id="seccion3" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">3️⃣ Vistas con Blade: herencia y componentes</h4>
        </div>
        <div class="card-body">

            <h6>🎨 ¿Qué es Blade?</h6>
            <p>Es el motor de plantillas de Laravel. Te deja mezclar HTML con directivas limpias en archivos <code>.blade.php</code> dentro de <code>resources/views/</code>. Una vista se devuelve con <code>view('usuarios.index')</code> (el punto equivale a la carpeta).</p>

            <h6>🖋️ Sintaxis básica</h6>
@verbatim
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Blade</th><th>¿Qué hace?</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><code>{{ $nombre }}</code></td><td>Muestra una variable (con escape seguro contra XSS)</td></tr>
                        <tr><td><code>{!! $html !!}</code></td><td>Muestra HTML sin escapar (solo con contenido de confianza)</td></tr>
                        <tr><td><code>{{-- comentario --}}</code></td><td>Comentario que no llega al navegador</td></tr>
                        <tr><td><code>@if / @elseif / @else / @endif</code></td><td>Condicionales</td></tr>
                        <tr><td><code>@foreach ... @endforeach</code></td><td>Recorre listas</td></tr>
                        <tr><td><code>@forelse ... @empty ... @endforelse</code></td><td>Recorre listas y maneja el caso vacío</td></tr>
                        <tr><td><code>@csrf</code></td><td>Token de seguridad en formularios POST</td></tr>
                        <tr><td><code>@method('PUT')</code></td><td>Simula PUT / PATCH / DELETE en formularios</td></tr>
                        <tr><td><code>@include('partes.menu')</code></td><td>Inserta otra vista dentro de ésta</td></tr>
                    </tbody>
                </table>
            </div>
@endverbatim

@verbatim
<pre><code>&lt;h3&gt;Hola, {{ $nombre }}&lt;/h3&gt;

@if ($edad >= 18)
    &lt;p&gt;Eres mayor de edad&lt;/p&gt;
@else
    &lt;p&gt;Eres menor de edad&lt;/p&gt;
@endif

@forelse ($usuarios as $u)
    &lt;li&gt;{{ $u['nombre'] }}&lt;/li&gt;
@empty
    &lt;li&gt;No hay usuarios registrados&lt;/li&gt;
@endforelse</code></pre>
@endverbatim

            <h6 class="mt-4">🏗️ Herencia de plantillas — el concepto clave</h6>
            <p>Creas una plantilla base con la estructura común (menú, estilos, pie de página) y cada página solo aporta su contenido específico.</p>

            <p class="mb-1"><strong>Paso 1 · Diseño principal</strong> — <code>resources/views/layouts/base.blade.php</code></p>
            <div class="note note-blue">
                <p>Lo llamamos <code>base</code> y no <code>app</code> para no chocar con el <code>layouts/app.blade.php</code> de tu dashboard.</p>
            </div>
@verbatim
<pre><code>&lt;!DOCTYPE html&gt;
&lt;html lang="es"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;meta name="viewport" content="width=device-width, initial-scale=1"&gt;
    &lt;title&gt;@yield('titulo') — Mi App&lt;/title&gt;
    &lt;style&gt;
        body { font-family: sans-serif; max-width: 900px; margin: 0 auto; padding: 20px; }
        nav { background: #f3e8ff; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        nav a { margin-right: 15px; text-decoration: none; color: #7e22ce; font-weight: 600; }
    &lt;/style&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;nav&gt;
        &lt;a href="/"&gt;🏠 Inicio&lt;/a&gt;
        &lt;a href="/usuarios"&gt;👥 Usuarios&lt;/a&gt;
    &lt;/nav&gt;

    &lt;main&gt;
        @yield('contenido')
    &lt;/main&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>
@endverbatim

            <p class="mt-3 mb-1"><strong>Paso 2 · Página que hereda</strong> — <code>resources/views/usuarios/index.blade.php</code></p>
@verbatim
<pre><code>@extends('layouts.base')

@section('titulo', 'Lista de usuarios')

@section('contenido')
    &lt;h1&gt;👥 Lista de usuarios&lt;/h1&gt;
    &lt;a href="{{ route('usuarios.create') }}"&gt;➕ Agregar nuevo usuario&lt;/a&gt;
    &lt;hr&gt;

    &lt;ul&gt;
        @forelse ($usuarios as $u)
            &lt;li&gt;
                &lt;strong&gt;{{ $u['nombre'] }}&lt;/strong&gt;&lt;br&gt;
                📧 {{ $u['email'] }}&lt;br&gt;
                &lt;a href="{{ route('usuarios.show', $u['id']) }}"&gt;Ver detalles&lt;/a&gt;
            &lt;/li&gt;
        @empty
            &lt;li&gt;No hay usuarios registrados.&lt;/li&gt;
        @endforelse
    &lt;/ul&gt;
@endsection</code></pre>
@endverbatim
            <p class="text-muted small">Resumen: <code>@@extends</code> indica de quién hereda, <code>@@section</code> rellena un hueco y <code>@@yield</code> (en el layout) define el hueco.</p>

            <h6 class="mt-4">🧩 Componentes: piezas reutilizables</h6>
            <p>Son fragmentos de interfaz (tarjetas, botones, alertas) que usas en cualquier vista con la etiqueta <code>&lt;x-nombre&gt;</code>.</p>

            <p class="mb-1"><strong>Componente anónimo</strong> (solo vista, el más sencillo): <code>resources/views/components/alerta.blade.php</code></p>
@verbatim
<pre><code>@props(['tipo' => 'info'])

&lt;div class="alert alert-{{ $tipo }}"&gt;
    {{ $slot }}   {{-- el contenido que pongas entre las etiquetas --}}
&lt;/div&gt;</code></pre>

<p style="margin-bottom:0">Uso:</p>
<pre><code>&lt;x-alerta tipo="success"&gt;¡Usuario guardado correctamente!&lt;/x-alerta&gt;
&lt;x-alerta&gt;Mensaje informativo por defecto&lt;/x-alerta&gt;</code></pre>
@endverbatim

            <p class="mb-1"><strong>Componente con clase</strong> (cuando necesita lógica PHP):</p>
            <kbd>php artisan make:component Tarjeta</kbd>
            <p class="text-muted small mt-2">Crea <code>app/View/Components/Tarjeta.php</code> (lógica) y <code>resources/views/components/tarjeta.blade.php</code> (HTML).</p>
@verbatim
<pre><code>{{-- resources/views/components/tarjeta.blade.php --}}
&lt;div class="card p-3 my-2"&gt;
    &lt;h5&gt;{{ $titulo }}&lt;/h5&gt;
    &lt;div&gt;{{ $slot }}&lt;/div&gt;
&lt;/div&gt;</code></pre>

<pre><code>{{-- En cualquier vista --}}
&lt;x-tarjeta titulo="Bienvenido"&gt;
    Este es el contenido de la tarjeta. ¡Puede incluir cualquier cosa!
&lt;/x-tarjeta&gt;</code></pre>
@endverbatim
            <p>La clase del componente recibe el atributo <code>titulo</code> en su constructor (<code>public function __construct(public string $titulo) {}</code>) y lo expone a la vista.</p>

            <div class="note note-green">
                <p><strong>¿Cuándo usar cada cosa?</strong> <code>@@extends</code> para el esqueleto de una página, <code>@@include</code> para trozos fijos (menú, pie) y <code>&lt;x-componente&gt;</code> para piezas que cambian según los datos que recibe.</p>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 4. ELOQUENT + MIGRACIONES                             --}}
    {{-- ===================================================== --}}
    <div id="seccion4" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">4️⃣ Eloquent ORM y migraciones a base de datos</h4>
        </div>
        <div class="card-body">

            <h6>⚙️ Configurar la conexión</h6>
            <p>Los datos de la base de datos se definen en el archivo <code>.env</code> de la raíz del proyecto:</p>
@verbatim
<pre><code>DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mi_proyecto
DB_USERNAME=root
DB_PASSWORD=</code></pre>
@endverbatim

            <h6 class="mt-4">🗄️ ¿Qué es una migración?</h6>
            <p>Es como tener <strong>control de versiones para tu base de datos</strong>: creas, modificas o eliminas tablas con código PHP en lugar de SQL, y puedes deshacer los cambios.</p>
            <kbd>php artisan make:migration create_usuarios_table</kbd>
            <p class="text-muted small mt-2">Se genera en <code>database/migrations/</code>.</p>

@verbatim
<pre><code>&lt;?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Se ejecuta con "php artisan migrate"
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();                          // clave primaria autoincremental
            $table->string('nombre');              // texto corto (255)
            $table->string('email')->unique();     // correo único
            $table->integer('edad')->nullable();   // puede quedar vacío
            $table->timestamps();                  // created_at y updated_at
        });
    }

    // Se ejecuta con "php artisan migrate:rollback"
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};</code></pre>
@endverbatim

            <h6 class="mt-4">🧱 Tipos de columna más usados</h6>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Método</th><th>Tipo</th><th>Ejemplo</th></tr></thead>
                    <tbody>
                        <tr><td><code>id()</code></td><td>Clave primaria</td><td><code>$table->id();</code></td></tr>
                        <tr><td><code>string()</code></td><td>Texto corto</td><td><code>$table->string('nombre', 100);</code></td></tr>
                        <tr><td><code>text()</code></td><td>Texto largo</td><td><code>$table->text('descripcion');</code></td></tr>
                        <tr><td><code>integer()</code></td><td>Número entero</td><td><code>$table->integer('stock');</code></td></tr>
                        <tr><td><code>decimal()</code></td><td>Decimal</td><td><code>$table->decimal('precio', 8, 2);</code></td></tr>
                        <tr><td><code>boolean()</code></td><td>Verdadero / falso</td><td><code>$table->boolean('activo')->default(true);</code></td></tr>
                        <tr><td><code>date()</code></td><td>Fecha</td><td><code>$table->date('nacimiento');</code></td></tr>
                        <tr><td><code>foreignId()</code></td><td>Llave foránea</td><td><code>$table->foreignId('rol_id')->constrained();</code></td></tr>
                    </tbody>
                </table>
            </div>
            <p>Modificadores frecuentes: <code>->nullable()</code>, <code>->unique()</code>, <code>->default(valor)</code>, <code>->after('columna')</code>.</p>

            <h6 class="mt-4">▶️ Ejecutar migraciones</h6>
@verbatim
<pre><code># Ejecuta todas las migraciones pendientes
php artisan migrate

# Ver el estado de cada migración
php artisan migrate:status

# Deshace el último lote de migraciones
php artisan migrate:rollback

# ⚠️ Borra TODAS las tablas y las vuelve a crear (¡se pierden los datos!)
php artisan migrate:fresh</code></pre>
@endverbatim

            <h6 class="mt-4">🧠 Eloquent ORM — tu puente con la base de datos</h6>
            <p>ORM = <em>Object-Relational Mapping</em>: trabajas con <strong>objetos de PHP</strong> en lugar de escribir SQL. Cada tabla tiene un <strong>modelo</strong>, que se nombra en singular (<code>Usuario</code> ↔ tabla <code>usuarios</code>).</p>
            <kbd>php artisan make:model Usuario</kbd>
            <p class="mt-2">Atajo útil: crea el modelo <strong>y</strong> su migración a la vez.</p>
            <kbd>php artisan make:model Usuario -m</kbd>
            <p class="text-muted small mt-2">El modelo queda en <code>app/Models/Usuario.php</code>.</p>

@verbatim
<pre><code>&lt;?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    // Campos que SÍ se pueden asignar en masa (con create() o update())
    protected $fillable = ['nombre', 'email', 'edad'];
}</code></pre>
@endverbatim
            <div class="note note-yellow">
                <p><strong>⚠️ Usa <code>$fillable</code> o <code>$guarded</code>, no los dos.</strong> <code>$fillable</code> es una lista blanca (solo esos campos); <code>$guarded</code> es una lista negra (todos menos esos). Mezclarlos genera confusión.</p>
            </div>

            <h6 class="mt-4">🔍 Operaciones básicas (CRUD)</h6>
@verbatim
<pre><code>use App\Models\Usuario;

// 📖 LEER
$todos    = Usuario::all();                                  // todos los registros
$usuario  = Usuario::find(1);                                // por ID (null si no existe)
$usuario  = Usuario::findOrFail(1);                          // por ID (error 404 si no existe)
$porEmail = Usuario::where('email', 'ejemplo@correo.com')->first();
$adultos  = Usuario::where('edad', '>=', 18)->get();

// ➕ CREAR
$nuevo = Usuario::create([
    'nombre' => 'Juan Pérez',
    'email'  => 'juan@correo.com',
    'edad'   => 25,
]);

// ✏️ ACTUALIZAR
$usuario = Usuario::find(1);
$usuario->edad = 26;
$usuario->save();
// o en una sola línea:
Usuario::find(1)->update(['edad' => 26]);

// 🗑️ ELIMINAR
Usuario::find(1)->delete();
Usuario::destroy(1);        // equivalente, directo por ID</code></pre>
@endverbatim

            <h6 class="mt-4">🔎 Consultas más útiles</h6>
@verbatim
<pre><code>Usuario::orderBy('nombre')->get();              // ordenar
Usuario::latest()->take(5)->get();              // los 5 más recientes
Usuario::where('nombre', 'like', '%ana%')->get();
Usuario::count();                               // cuántos hay
Usuario::paginate(10);                          // paginación (10 por página)</code></pre>
@endverbatim

            <h6 class="mt-4">🔗 Relaciones entre modelos (vistazo)</h6>
@verbatim
<pre><code>// Un usuario tiene muchos pedidos
class Usuario extends Model
{
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}

// Un pedido pertenece a un usuario
class Pedido extends Model
{
    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}

// Uso:
$usuario->pedidos;        // colección de pedidos del usuario
$pedido->usuario->nombre; // nombre del dueño del pedido</code></pre>
@endverbatim

            <h6 class="mt-4">🌱 Seeders y Tinker</h6>
            <p>Los <em>seeders</em> llenan la BD con datos de prueba y <em>Tinker</em> es una consola para probar Eloquent sin crear rutas.</p>
@verbatim
<pre><code>php artisan make:seeder UsuarioSeeder
php artisan db:seed --class=UsuarioSeeder
php artisan migrate:fresh --seed     # recrea tablas y las llena

php artisan tinker
>>> App\Models\Usuario::count()
>>> App\Models\Usuario::create(['nombre' => 'Prueba', 'email' => 'p@p.com'])</code></pre>
@endverbatim

            <h6 class="mt-4">🧪 Ejercicio integrador — CRUD de usuarios</h6>
            <ol>
                <li>Crea el modelo y la migración: <code>php artisan make:model Usuario -m</code>.</li>
                <li>Define las columnas en <code>up()</code> y ejecuta <code>php artisan migrate</code>.</li>
                <li>Agrega <code>$fillable</code> al modelo.</li>
                <li>Crea el controlador: <code>php artisan make:controller UsuarioController --resource</code>.</li>
                <li>Registra las rutas con <code>Route::resource('usuarios', UsuarioController::class);</code>.</li>
                <li>Crea las vistas <code>index</code>, <code>create</code> y <code>edit</code> heredando de tu layout.</li>
            </ol>
@verbatim
<pre><code>// UsuarioController — métodos conectados a Eloquent
public function index()
{
    $usuarios = Usuario::latest()->get();
    return view('usuarios.index', compact('usuarios'));
}

public function store(Request $request)
{
    $datos = $request->validate([
        'nombre' => 'required|min:3',
        'email'  => 'required|email|unique:usuarios,email',
        'edad'   => 'nullable|integer|min:0',
    ]);

    Usuario::create($datos);

    return redirect()->route('usuarios.index')->with('ok', 'Usuario creado');
}

public function destroy(Usuario $usuario)   // Laravel busca el registro por ti
{
    $usuario->delete();
    return back()->with('ok', 'Usuario eliminado');
}</code></pre>
@endverbatim
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- RESUMEN                                               --}}
    {{-- ===================================================== --}}
    <div class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">📝 Resumen — lo que debes dominar al finalizar la Unidad 2</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Tema</th><th>Lo que debes saber hacer ✅</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Rutas</strong></td>
                            <td>Definir rutas GET y POST, recibir y validar parámetros, nombrar y agrupar rutas.</td>
                        </tr>
                        <tr>
                            <td><strong>Controladores</strong></td>
                            <td>Crear controladores, definir métodos, conectarlos con rutas y validar datos con reglas.</td>
                        </tr>
                        <tr>
                            <td><strong>Blade</strong></td>
                            <td>Mostrar datos, usar condiciones y ciclos, heredar plantillas y crear componentes reutilizables.</td>
                        </tr>
                        <tr>
                            <td><strong>Base de datos</strong></td>
                            <td>Crear y ejecutar migraciones, definir modelos y realizar el CRUD completo con Eloquent.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="note note-green mb-0">
                <p><strong>💡 Consejo:</strong> la mejor forma de aprender Laravel es <strong>practicando</strong>. Copia cada ejemplo en tu proyecto, modifícalo y observa qué pasa. ¡No tengas miedo de cometer errores! 😊</p>
            </div>
        </div>
    </div>

</div>
@endsection

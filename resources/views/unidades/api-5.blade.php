{{-- resources/views/unidades/api-5.blade.php (se muestra en /modulo/api/5) --}}
@extends('layouts.app')

@section('title', 'API Avanzada y Optimización')

@section('content')

<style>
    .u-card { background:#2a2438; color:#e9e3f7; border-radius:24px; padding:2rem 2.5rem; margin-bottom:1.5rem; }
    .u-card h2 { color:#c084fc; font-size:1.6rem; font-weight:700; margin-bottom:.4rem; }
    .u-card h3 { color:#d8b4fe; font-size:1.15rem; margin:1.4rem 0 .6rem; }
    .u-card p, .u-card li { line-height:1.7; }
    .u-sub { color:#a78bfa; font-size:.95rem; margin-bottom:1rem; }
    .u-title { color:#c084fc; font-weight:800; }
    .u-temario { display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:1.5rem; text-align:center; margin-top:1.5rem; }
    .u-temario .num { display:block; font-size:2rem; font-weight:800; color:#a855f7; }
    .u-progress { height:10px; background:#3b3252; border-radius:10px; overflow:hidden; }
    .u-progress span { display:block; height:100%; width:100%; background:linear-gradient(90deg,#7c3aed,#a855f7); }
    .u-ok { color:#86efac; margin-top:.8rem; }
    .u-tip { background:#1f1a2e; border-left:4px solid #a855f7; padding:1rem 1.25rem; border-radius:12px; margin:1rem 0; }
    .u-card pre { background:#14101f; color:#e9e3f7; padding:1rem 1.25rem; border-radius:14px; overflow-x:auto; font-size:.88rem; margin:.8rem 0; }
    .u-card code { color:#f0abfc; }
    .u-card pre code { color:inherit; }
    .u-table { width:100%; border-collapse:collapse; margin:1rem 0; font-size:.93rem; }
    .u-table th { background:#3b3252; color:#d8b4fe; text-align:left; padding:.7rem 1rem; }
    .u-table td { padding:.7rem 1rem; border-bottom:1px solid #3b3252; vertical-align:top; }
    .u-badge { display:inline-block; padding:.15rem .7rem; border-radius:999px; font-weight:700; font-size:.8rem; }
    .b-get { background:#16a34a; color:#fff; }
    .u-grid2 { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:1rem; }
    .u-mini { background:#1f1a2e; border-radius:16px; padding:1rem 1.25rem; }
    .u-mini strong { color:#d8b4fe; }
    @media print { .no-print { display:none !important; } .u-card { break-inside:avoid; } }
</style>

{{-- ENCABEZADO --}}
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h1 class="u-title">🟣 Módulo 5 — API Avanzada y Optimización</h1>
        <p class="u-sub text-muted">Paginación y filtros · Errores y excepciones · Carga con with() · Versionamiento · PokéAPI</p>
    </div>
    <div class="no-print d-flex gap-2">
        <a href="{{ url()->previous() }}" class="btn btn-dark">← Volver</a>
        <button onclick="window.print()" class="btn btn-primary">🖨 Imprimir</button>
    </div>
</div>

@verbatim

{{-- PROGRESO --}}
<div class="u-card">
    <div class="d-flex justify-content-between mb-2">
        <h2 style="font-size:1.2rem;margin:0">📊 Progreso</h2>
        <strong style="color:#c084fc">100%</strong>
    </div>
    <div class="u-progress"><span></span></div>
    <div class="u-ok">✅ ¡Módulo completado con éxito! ✅</div>
</div>

{{-- TEMARIO --}}
<div class="u-card">
    <h2 style="font-size:1.2rem">📋 Temario del módulo</h2>
    <div class="u-temario">
        <div><span class="num">1</span>Paginación, búsqueda y filtros</div>
        <div><span class="num">2</span>Errores y excepciones</div>
        <div><span class="num">3</span>Carga eficiente con with()</div>
        <div><span class="num">4</span>Versionamiento</div>
        <div><span class="num">5</span>Proyecto: Pokédex optimizada</div>
    </div>
    <div class="u-tip">
        🎯 <strong>Escenario:</strong> optimizamos la Pokédex API de los módulos anteriores (modelos <code>Pokemon</code>, <code>Tipo</code> y <code>User</code>).
        PokéAPI tiene más de 1300 Pokémon: justo el tipo de catálogo que no puedes devolver completo en una sola petición.
    </div>
</div>

{{-- 5.1 PAGINACION, BUSQUEDA, FILTROS --}}
<div class="u-card">
    <h2>1️⃣ Paginación, búsqueda y filtros</h2>
    <p class="u-sub">Entregar solo lo necesario, de forma rápida</p>
    <p>Devolver cientos o miles de registros en una petición es lento, gasta ancho de banda y puede tumbar tu aplicación. La <strong>paginación</strong> divide los resultados en páginas manejables. (PokéAPI hace lo mismo con <code>?limit=20&amp;offset=0</code>.)</p>

    <h3>Paginación básica</h3>
<pre><code>// ❌ NO con muchos registros
$pokemones = Pokemon::all();

// ✅ 10 por página
$pokemones = Pokemon::paginate(10);

// ✅ Con orden
$pokemones = Pokemon::orderBy('pokeapi_id')->paginate(10);

// ✅ Cantidad elegida por el cliente, con tope máximo
$porPagina = min((int) $request->input('por_pagina', 10), 50);
$pokemones = Pokemon::paginate($porPagina);</code></pre>

    <table class="u-table">
        <thead><tr><th>Método</th><th>Devuelve</th><th>Cuándo usarlo</th></tr></thead>
        <tbody>
            <tr><td><code>paginate(10)</code></td><td><code>data</code>, <code>links</code> y <code>meta</code> con total y páginas</td><td>Listados con numeración de páginas</td></tr>
            <tr><td><code>simplePaginate(10)</code></td><td>Solo <code>prev</code> y <code>next</code> (no cuenta el total: más rápido)</td><td>Tablas muy grandes o "cargar más"</td></tr>
            <tr><td><code>cursorPaginate(10)</code></td><td>Paginación por cursor</td><td>Scroll infinito y datos que cambian seguido</td></tr>
        </tbody>
    </table>

    <h3>Estructura de la respuesta paginada</h3>
<pre><code>GET /api/v1/pokemones?page=2&amp;por_pagina=5

{
    "data": [
        { "id": 6, "nombre": "Charmeleon" },
        { "id": 7, "nombre": "Charizard" }
    ],
    "links": {
        "first": "http://127.0.0.1:8000/api/v1/pokemones?page=1",
        "last":  "http://127.0.0.1:8000/api/v1/pokemones?page=4",
        "prev":  "http://127.0.0.1:8000/api/v1/pokemones?page=1",
        "next":  "http://127.0.0.1:8000/api/v1/pokemones?page=3"
    },
    "meta": { "current_page": 2, "from": 6, "last_page": 4, "per_page": 5, "to": 10, "total": 20 }
}</code></pre>
    <div class="u-tip">
        💡 <strong>Importante:</strong> usa <code>paginate(...)->withQueryString()</code> para que los enlaces <code>next</code> y <code>prev</code> conserven los filtros
        (<code>?tipo=fire&amp;buscar=char</code>). Sin eso, al pasar de página se pierden.
    </div>

    <h3>Búsqueda</h3>
<pre><code>// Un campo: ?buscar=char  → charmander, charmeleon, charizard
$query->where('nombre', 'LIKE', "%{$termino}%");

// Varios campos (agrupa con una función para no romper otros filtros)
$query->where(function ($q) use ($termino) {
    $q->where('nombre', 'LIKE', "%{$termino}%")
      ->orWhere('pokeapi_id', $termino);
});

// Búsqueda exacta: ?nombre=pikachu
$query->where('nombre', $request->input('nombre'));</code></pre>
    <p>El <code>%</code> es un comodín: <code>%char%</code> significa "cualquier texto antes o después de <em>char</em>".</p>

    <h3>Filtros reutilizables con Scopes</h3>
    <p>En lugar de llenar el controlador de <code>if</code>, mueve los filtros al modelo con <strong>scopes locales</strong>:</p>
<pre><code>// app/Models/Pokemon.php
public function scopeBuscar($query, ?string $termino)
{
    return $query->when($termino, fn ($q) => $q->where('nombre', 'LIKE', "%{$termino}%"));
}

public function scopeDeTipo($query, ?string $tipo)
{
    return $query->when($tipo, fn ($q) =>
        $q->whereHas('tipos', fn ($t) => $t->where('nombre', $tipo))   // relación N:N
    );
}

public function scopePesoEntre($query, $min, $max)
{
    return $query
        ->when($min !== null, fn ($q) => $q->where('peso', '>=', $min))
        ->when($max !== null, fn ($q) => $q->where('peso', '&lt;=', $max));
}

// Uso (los filtros vacíos se ignoran solos)
Pokemon::buscar($request->buscar)
       ->deTipo($request->tipo)
       ->pesoEntre($request->peso_min, $request->peso_max)
       ->paginate(10);</code></pre>

    <h3>Validar los parámetros de la URL</h3>
    <p>Nunca confíes en lo que llega por la URL. Con una lista blanca en <code>orden</code> evitas que alguien intente ordenar por una columna que no existe (o inyectar SQL).</p>
<pre><code>php artisan make:request IndexPokemonRequest</code></pre>
<pre><code>use Illuminate\Validation\Rule;

public function rules(): array
{
    return [
        'buscar'     => 'nullable|string|max:50',
        'tipo'       => 'nullable|string|exists:tipos,nombre',
        'capturado'  => 'nullable|boolean',
        'peso_min'   => 'nullable|numeric|min:0',
        // "gte" solo si se envió peso_min (con "gt" fallaría cuando falta)
        'peso_max'   => ['nullable', 'numeric', Rule::when($this->filled('peso_min'), ['gte:peso_min'])],
        'orden'      => 'nullable|in:nombre,pokeapi_id,peso,altura,experiencia_base',
        'direccion'  => 'nullable|in:asc,desc',
        'incluir'    => 'nullable|string',
        'por_pagina' => 'nullable|integer|min:5|max:50',
    ];
}</code></pre>

    <h3>🧪 Ejemplos de URLs</h3>
    <table class="u-table">
        <thead><tr><th>URL</th><th>¿Qué hace?</th></tr></thead>
        <tbody>
            <tr><td><code>/api/v1/pokemones</code></td><td>Primera página, orden por defecto</td></tr>
            <tr><td><code>/api/v1/pokemones?buscar=char</code></td><td>Nombres que contienen "char"</td></tr>
            <tr><td><code>/api/v1/pokemones?tipo=fire</code></td><td>Solo tipo fuego</td></tr>
            <tr><td><code>/api/v1/pokemones?peso_min=50&amp;peso_max=200</code></td><td>Peso entre 50 y 200 kg</td></tr>
            <tr><td><code>/api/v1/pokemones?capturado=1&amp;orden=experiencia_base&amp;direccion=desc</code></td><td>Capturados, de mayor a menor experiencia</td></tr>
            <tr><td><code>/api/v1/pokemones?tipo=water&amp;buscar=a&amp;por_pagina=15</code></td><td>Combinar filtros y tamaño de página</td></tr>
        </tbody>
    </table>
</div>

{{-- 5.2 ERRORES --}}
<div class="u-card">
    <h2>2️⃣ Manejo de errores y excepciones</h2>
    <p class="u-sub">Los errores también forman parte del contrato de tu API</p>
    <p>Un buen manejo de errores devuelve el <strong>código HTTP correcto</strong>, explica qué salió mal, <strong>no expone detalles internos</strong> y es <strong>consistente</strong> en toda la API.</p>

    <h3>Dónde se configura</h3>
    <table class="u-table">
        <thead><tr><th>Versión</th><th>Archivo</th><th>Método</th></tr></thead>
        <tbody>
            <tr><td><strong>Laravel 11 o superior</strong></td><td><code>bootstrap/app.php</code></td><td><code>->withExceptions(function (Exceptions $exceptions) { ... })</code></td></tr>
            <tr><td><strong>Laravel 10 o anterior</strong></td><td><code>app/Exceptions/Handler.php</code></td><td><code>register()</code> con <code>$this->renderable(...)</code></td></tr>
        </tbody>
    </table>

    <div class="u-tip">
        ⚠️ <strong>Detalle importante:</strong> antes de ejecutar tus funciones, Laravel convierte <code>ModelNotFoundException</code> en <code>NotFoundHttpException</code>
        y <code>AuthorizationException</code> en <code>AccessDeniedHttpException</code>. Por eso debes capturar <strong>estas últimas</strong>; si capturas las originales, tu mensaje nunca se mostrará.
    </div>

    <h3>Respuestas JSON centralizadas (Laravel 11+)</h3>
<pre><code>// bootstrap/app.php
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

->withExceptions(function (Exceptions $exceptions) {

    // Toda ruta api/* responde JSON, aunque falte el encabezado Accept
    $exceptions->shouldRenderJsonWhen(fn (Request $request, Throwable $e) => $request->is('api/*'));

    // 404 — recurso no encontrado (Pokémon inexistente)
    $exceptions->render(function (NotFoundHttpException $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'exito'   => false,
                'mensaje' => 'El recurso solicitado no existe.',
                'error'   => 'Recurso no encontrado',
            ], 404);
        }
    });

    // 401 — sin token o token inválido
    $exceptions->render(function (AuthenticationException $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'exito'   => false,
                'mensaje' => 'Debes iniciar sesión para acceder a este recurso.',
                'error'   => 'No autenticado',
            ], 401);
        }
    });

    // 403 — la política denegó la acción
    $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'exito'   => false,
                'mensaje' => $e->getMessage() ?: 'No tienes permisos para realizar esta acción.',
                'error'   => 'Acceso denegado',
            ], 403);
        }
    });

    // 429 — demasiadas peticiones
    $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'exito'         => false,
                'mensaje'       => 'Has realizado demasiadas peticiones. Intenta más tarde.',
                'tiempo_espera' => $e->getHeaders()['Retry-After'] ?? 60,
            ], 429);
        }
    });
})</code></pre>
    <p>En <strong>Laravel 10</strong> las mismas funciones van dentro de <code>register()</code> del <code>Handler.php</code>, usando <code>$this->renderable(function (...) { ... });</code>, y el método <code>shouldReturnJson()</code> reemplaza a <code>shouldRenderJsonWhen()</code>.</p>

    <h3>Errores comunes y su respuesta</h3>
    <table class="u-table">
        <thead><tr><th>Código</th><th>Situación con Pokémon</th><th>¿Quién lo genera?</th></tr></thead>
        <tbody>
            <tr><td><strong>404</strong></td><td><code>GET /api/v1/pokemones/9999</code></td><td>Vinculación implícita (automático)</td></tr>
            <tr><td><strong>401</strong></td><td>Petición sin token</td><td><code>auth:sanctum</code></td></tr>
            <tr><td><strong>403</strong></td><td>Editar un Pokémon de otro entrenador</td><td>Política</td></tr>
            <tr><td><strong>422</strong></td><td><code>por_pagina=500</code> o peso negativo</td><td>Form Request (automático)</td></tr>
            <tr><td><strong>429</strong></td><td>Más de 60 peticiones por minuto</td><td>Rate limiting (<code>throttle</code>)</td></tr>
            <tr><td><strong>502 / 503</strong></td><td>PokéAPI caída o lenta</td><td>Tu código (ver abajo)</td></tr>
            <tr><td><strong>500</strong></td><td>Error inesperado</td><td>Laravel (oculta el detalle en producción)</td></tr>
        </tbody>
    </table>

    <div class="u-tip">🔒 <strong>Nunca muestres detalles técnicos en producción.</strong> Con <code>APP_DEBUG=true</code> verás el error completo; con <code>APP_DEBUG=false</code> Laravel devuelve un mensaje genérico.</div>

    <h3>Errores al consumir PokéAPI</h3>
    <p>Las APIs externas fallan. Define un tiempo máximo, reintentos y captura la excepción de conexión.</p>
<pre><code>use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

public function importar(string $nombre)
{
    try {
        $respuesta = Http::timeout(5)            // máximo 5 segundos
                         ->retry(2, 200)         // 2 reintentos, 200 ms entre cada uno
                         ->get('https://pokeapi.co/api/v2/pokemon/' . strtolower($nombre));
    } catch (ConnectionException $e) {
        return response()->json([
            'exito'   => false,
            'mensaje' => 'No se pudo conectar con PokéAPI. Intenta más tarde.',
        ], 503);                                  // Service Unavailable
    }

    if ($respuesta->notFound()) {
        return response()->json(['exito' => false, 'mensaje' => "El Pokémon '{$nombre}' no existe"], 404);
    }

    if ($respuesta->failed()) {
        return response()->json(['exito' => false, 'mensaje' => 'PokéAPI respondió con un error'], 502);
    }

    // ... guardar el Pokémon
}</code></pre>

    <h3>Lanzar errores propios</h3>
<pre><code>// Simple
abort(403, 'No puedes liberar a este Pokémon');

// Excepción personalizada: un entrenador solo puede llevar 6 Pokémon
php artisan make:exception EquipoCompletoException</code></pre>
<pre><code>&lt;?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EquipoCompletoException extends Exception
{
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'exito'   => false,
            'mensaje' => 'Tu equipo ya tiene 6 Pokémon. Libera uno antes de capturar otro.',
            'limite'  => 6,
        ], 422);
    }
}

// Uso en PokemonController@store
use App\Exceptions\EquipoCompletoException;

if ($request->user()->pokemones()->count() >= 6) {
    throw new EquipoCompletoException();
}</code></pre>

    <h3>try / catch en operaciones de base de datos</h3>
<pre><code>use Illuminate\Database\QueryException;

try {
    $pokemon = Pokemon::create($request->validated());
    return new PokemonResource($pokemon);

} catch (QueryException $e) {
    report($e);   // registra el error completo en storage/logs
    return response()->json([
        'exito'   => false,
        'mensaje' => 'Error al guardar en la base de datos.',
        'error'   => config('app.debug') ? $e->getMessage() : 'Error de base de datos',
    ], 500);
}</code></pre>
</div>

{{-- 5.3 WITH --}}
<div class="u-card">
    <h2>3️⃣ Relaciones y carga eficiente con <code>with()</code></h2>

    <h3>❌ El problema N+1</h3>
<pre><code>$pokemones = Pokemon::all();                       // 1 consulta

foreach ($pokemones as $pokemon) {
    echo $pokemon->nombre . ' — ' . $pokemon->entrenador->name;   // +1 consulta POR CADA Pokémon
}</code></pre>
    <p>Con <strong>100 Pokémon</strong> haces <strong>101 consultas</strong>. Con los 1300 de PokéAPI serían 1301.</p>

    <h3>✅ La solución: carga ansiosa</h3>
<pre><code>$pokemones = Pokemon::with('entrenador')->get();   // solo 2 consultas

foreach ($pokemones as $pokemon) {
    echo $pokemon->nombre . ' — ' . $pokemon->entrenador->name;   // sin consultas extra
}</code></pre>

    <table class="u-table">
        <thead><tr><th>Método</th><th>100 Pokémon</th><th>Consultas</th><th>Rendimiento</th></tr></thead>
        <tbody>
            <tr><td>Sin <code>with()</code></td><td>100</td><td>101</td><td>❌ Lento</td></tr>
            <tr><td>Con <code>with()</code></td><td>100</td><td>2</td><td>✅ Rápido</td></tr>
        </tbody>
    </table>

    <h3>Usos avanzados</h3>
<pre><code>// Varias relaciones
Pokemon::with(['tipos', 'entrenador'])->paginate(10);

// Relaciones anidadas: entrenador → sus Pokémon → los tipos de cada uno
User::with('pokemones.tipos')->get();

// Filtrar la relación cargada: solo tipos que empiezan con "f"
Pokemon::with(['tipos' => fn ($q) => $q->where('nombre', 'LIKE', 'f%')->orderBy('nombre')])->get();

// Contar sin cargar: agrega el campo tipos_count
Pokemon::withCount('tipos')->get();   // { "nombre": "charizard", "tipos_count": 2 }

// Seleccionar solo columnas necesarias (incluye siempre la llave foránea)
Pokemon::with('entrenador:id,name')->get();</code></pre>

    <h3>Carga bajo demanda: <code>?incluir=tipos,entrenador</code></h3>
    <p>Deja que el cliente decida qué relaciones necesita, pero <strong>siempre con una lista blanca</strong>:</p>
<pre><code>$permitidas = ['tipos', 'entrenador'];

$relaciones = array_intersect(
    explode(',', $request->input('incluir', '')),
    $permitidas
);

$query = Pokemon::query()->with($relaciones);</code></pre>

    <h3>Cargar después de consultar</h3>
<pre><code>$pokemon = Pokemon::find(1);

$pokemon->load('tipos', 'entrenador');   // carga las relaciones ahora
$pokemon->loadCount('tipos');            // agrega tipos_count
$pokemon->loadMissing('tipos');          // solo si aún no estaban cargadas</code></pre>

    <h3>🕵️ Detectar el problema N+1</h3>
<pre><code>// app/Providers/AppServiceProvider.php → boot()
use Illuminate\Database\Eloquent\Model;

Model::preventLazyLoading(! app()->isProduction());
// En desarrollo, Laravel lanza una excepción si accedes a una relación sin cargarla con with()</code></pre>

<pre><code>// Contar las consultas de una petición
use Illuminate\Support\Facades\DB;

DB::enableQueryLog();
$pokemones = Pokemon::with('tipos')->paginate(10);
dd(count(DB::getQueryLog()));   // debería ser 3: total, pokemones y tipos</code></pre>

    <table class="u-table">
        <thead><tr><th>❌ Evita</th><th>✅ Usa</th></tr></thead>
        <tbody>
            <tr><td>Acceder a relaciones dentro de bucles</td><td><code>Pokemon::with('relacion')->get()</code></td></tr>
            <tr><td>Cargar todas las relaciones siempre</td><td>Solo las que necesitas (o <code>?incluir=</code>)</td></tr>
            <tr><td><code>all()</code> sin paginar</td><td><code>paginate()</code> con filtros</td></tr>
            <tr><td>Aceptar cualquier valor en <code>incluir</code></td><td>Lista blanca de relaciones</td></tr>
        </tbody>
    </table>
</div>

{{-- 5.4 VERSIONAMIENTO --}}
<div class="u-card">
    <h2>4️⃣ Estrategias de versionamiento de API</h2>
    <p>Tu API evoluciona. Si renombras o eliminas un campo, <strong>rompes</strong> las aplicaciones que ya la usan. El versionamiento permite lanzar cambios sin afectar a nadie. PokéAPI lo hace: por eso sus URLs empiezan con <code>/api/<strong>v2</strong>/</code>.</p>

    <table class="u-table">
        <thead><tr><th>Estrategia</th><th>Ejemplo</th><th>Ventajas</th><th>Desventajas</th></tr></thead>
        <tbody>
            <tr><td><strong>En la URL</strong></td><td><code>/api/v1/pokemones</code></td><td>Clara, visible y fácil de probar</td><td>Puede duplicar controladores</td></tr>
            <tr><td><strong>En cabecera</strong></td><td><code>Accept-Version: v1</code></td><td>URL limpia</td><td>No se prueba desde el navegador</td></tr>
            <tr><td><strong>Parámetro</strong></td><td><code>/api/pokemones?version=v1</code></td><td>Muy fácil de implementar</td><td>La versión no es parte del recurso</td></tr>
        </tbody>
    </table>
    <div class="u-tip">🏆 <strong>Recomendación:</strong> versionar en la URL (<code>/v1/...</code>). Es la más usada y la más sencilla de mantener.</div>

    <h3>Ejemplo: misma información, dos estructuras</h3>
    <div class="u-grid2">
        <div class="u-mini">
            <strong>🟢 /api/v1/pokemones/6 (plana)</strong>
<pre><code>{
    "id": 6,
    "nombre": "charizard",
    "altura": 1.7,
    "peso": 90.5,
    "tipos": ["fire", "flying"]
}</code></pre>
        </div>
        <div class="u-mini">
            <strong>🔵 /api/v2/pokemones/6 (estructurada)</strong>
<pre><code>{
    "id": 6,
    "name": "Charizard",
    "medidas": {
        "altura": { "valor": 1.7, "unidad": "m" },
        "peso":   { "valor": 90.5, "unidad": "kg" }
    },
    "tipos": [
        { "slot": 1, "nombre": "fire" },
        { "slot": 2, "nombre": "flying" }
    ],
    "url": "http://127.0.0.1:8000/api/v2/pokemones/6"
}</code></pre>
        </div>
    </div>

    <h3>Estructura de carpetas</h3>
<pre><code>app/Http/
├── Controllers/Api/
│   ├── BasePokemonController.php     ← lógica común
│   ├── V1/PokemonController.php
│   └── V2/PokemonController.php
├── Resources/
│   ├── V1/PokemonResource.php
│   └── V2/PokemonResource.php
└── Middleware/ApiDeprecada.php</code></pre>

    <h3>Compartir lógica: controlador base</h3>
    <p>Las dos versiones comparten la consulta; solo cambia el <strong>Recurso</strong> que da formato a la respuesta.</p>
<pre><code>&lt;?php
// app/Http/Controllers/Api/BasePokemonController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexPokemonRequest;
use App\Models\Pokemon;

abstract class BasePokemonController extends Controller
{
    // Cada versión indica su Recurso
    protected string $resource;

    // Lógica común: filtros, orden, relaciones y paginación
    protected function consulta(IndexPokemonRequest $request)
    {
        $relaciones = array_intersect(
            explode(',', $request->input('incluir', '')),
            ['tipos', 'entrenador']
        );

        return Pokemon::query()
            ->buscar($request->input('buscar'))
            ->deTipo($request->input('tipo'))
            ->pesoEntre($request->input('peso_min'), $request->input('peso_max'))
            ->when($request->filled('capturado'), fn ($q) => $q->where('capturado', $request->boolean('capturado')))
            ->with($relaciones)
            ->orderBy($request->input('orden', 'pokeapi_id'), $request->input('direccion', 'asc'))
            ->paginate((int) $request->input('por_pagina', 10))
            ->withQueryString();
    }
}</code></pre>

<pre><code>&lt;?php
// app/Http/Controllers/Api/V1/PokemonController.php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BasePokemonController;
use App\Http\Requests\IndexPokemonRequest;
use App\Http\Resources\V1\PokemonResource;
use App\Models\Pokemon;

class PokemonController extends BasePokemonController
{
    protected string $resource = PokemonResource::class;

    public function index(IndexPokemonRequest $request)
    {
        return PokemonResource::collection($this->consulta($request));
    }

    public function show(Pokemon $pokemon)
    {
        return new PokemonResource($pokemon->load('tipos'));
    }
}

// V2/PokemonController.php es igual, pero importa App\Http\Resources\V2\PokemonResource
// y solo sobrescribe lo que cambió.</code></pre>

<pre><code>// app/Http/Resources/V1/PokemonResource.php
public function toArray(Request $request): array
{
    return [
        'id'     => $this->pokeapi_id,
        'nombre' => $this->nombre,
        'altura' => (float) $this->altura,
        'peso'   => (float) $this->peso,
        'tipos'  => $this->tipos->pluck('nombre'),
    ];
}

// app/Http/Resources/V2/PokemonResource.php
public function toArray(Request $request): array
{
    return [
        'id'      => $this->pokeapi_id,
        'name'    => ucfirst($this->nombre),
        'medidas' => [
            'altura' => ['valor' => (float) $this->altura, 'unidad' => 'm'],
            'peso'   => ['valor' => (float) $this->peso,   'unidad' => 'kg'],
        ],
        'tipos'   => $this->tipos->values()->map(fn ($t, $i) => ['slot' => $i + 1, 'nombre' => $t->nombre]),
        'url'     => url('/api/v2/pokemones/' . $this->id),
    ];
}</code></pre>

    <h3>Rutas por versión</h3>
<pre><code>&lt;?php
// routes/api.php
use App\Http\Controllers\Api\V1\PokemonController as PokemonV1;
use App\Http\Controllers\Api\V2\PokemonController as PokemonV2;
use App\Http\Middleware\ApiDeprecada;
use Illuminate\Support\Facades\Route;

// 🟢 v1 — se mantiene, pero marcada como obsoleta
Route::prefix('v1')->middleware(ApiDeprecada::class)->group(function () {
    Route::get('/pokemones', [PokemonV1::class, 'index']);
    Route::get('/pokemones/{pokemon}', [PokemonV1::class, 'show']);
});

// 🔵 v2 — estructura mejorada
Route::prefix('v2')->group(function () {
    Route::get('/pokemones', [PokemonV2::class, 'index']);
    Route::get('/pokemones/{pokemon}', [PokemonV2::class, 'show']);
});</code></pre>

    <h3>Avisar que una versión es obsoleta</h3>
<pre><code>php artisan make:middleware ApiDeprecada</code></pre>
<pre><code>public function handle(Request $request, Closure $next)
{
    $response = $next($request);

    $response->headers->set('X-API-Version', 'v1');
    $response->headers->set('X-API-Deprecated', 'true');
    $response->headers->set('Sunset', 'Tue, 01 Jun 2027 00:00:00 GMT');   // fecha de retiro
    $response->headers->set('Link', '&lt;/api/v2/pokemones&gt;; rel="successor-version"');

    return $response;
}</code></pre>

    <div class="u-grid2">
        <div class="u-mini">
            <strong>✅ Crea una versión nueva cuando…</strong>
            <ul class="mb-0">
                <li>Renombras o eliminas campos.</li>
                <li>Cambias formatos (por ejemplo, <code>peso</code> pasa de número a objeto).</li>
                <li>Reestructuras la respuesta.</li>
            </ul>
        </div>
        <div class="u-mini">
            <strong>❌ NO la crees cuando…</strong>
            <ul class="mb-0">
                <li>Corriges un error.</li>
                <li>Agregas un campo opcional.</li>
                <li>Haces cambios internos que el cliente no ve.</li>
            </ul>
        </div>
    </div>
    <p class="mt-2"><strong>Política de soporte:</strong> documenta cuánto tiempo mantendrás cada versión y avisa con anticipación antes de retirarla.</p>
</div>

{{-- 5.5 PROYECTO --}}
<div class="u-card">
    <h2>5️⃣ Proyecto integrador: Pokédex API optimizada</h2>

    <h3>Funcionalidades</h3>
    <ul>
        <li>✅ Paginación personalizada con filtros que se conservan entre páginas</li>
        <li>✅ Búsqueda y filtros combinados (scopes + Form Request)</li>
        <li>✅ Manejo centralizado de excepciones en JSON</li>
        <li>✅ Carga eficiente de relaciones (<code>with()</code> y <code>?incluir=</code>)</li>
        <li>✅ Versionamiento v1 y v2, con v1 marcada como obsoleta</li>
    </ul>

<pre><code>PokedexApiOptimizada/
├── Modelo        → Pokemon.php (relaciones + scopes buscar, deTipo, pesoEntre)
├── Request       → IndexPokemonRequest
├── Controladores → BasePokemonController, V1/PokemonController, V2/PokemonController
├── Recursos      → V1/PokemonResource, V2/PokemonResource
├── Middleware    → ApiDeprecada
├── Excepciones   → bootstrap/app.php (404, 401, 403, 429)
└── Rutas         → /api/v1/... y /api/v2/...</code></pre>

    <h3>Paso a paso</h3>
<pre><code># 1. Datos de prueba: tipos y 20 Pokémon desde PokéAPI (Módulo 2)
php artisan migrate:fresh
php artisan db:seed --class=TipoSeeder
php artisan db:seed --class=PokemonSeeder

# 2. Archivos del módulo
php artisan make:request IndexPokemonRequest
php artisan make:resource V1/PokemonResource
php artisan make:resource V2/PokemonResource
php artisan make:middleware ApiDeprecada
php artisan make:exception EquipoCompletoException
php artisan make:controller Api/BasePokemonController
php artisan make:controller Api/V1/PokemonController
php artisan make:controller Api/V2/PokemonController

# 3. Verificar y arrancar
php artisan route:list --path=api
php artisan serve</code></pre>

    <div class="u-tip">
        💡 <strong>Seguridad:</strong> estas rutas son de solo lectura. Si quieres protegerlas, envuélvelas en
        <code>Route::middleware('auth:sanctum')->group(...)</code> como aprendiste en el Módulo 4.
    </div>

    <h3>🧪 Peticiones finales</h3>
    <table class="u-table">
        <thead><tr><th>#</th><th>URL</th><th>Descripción</th><th>Código</th></tr></thead>
        <tbody>
            <tr><td>1</td><td><code>/api/v1/pokemones</code></td><td>Primera página; revisa los encabezados <code>Deprecated</code> y <code>Sunset</code></td><td>200</td></tr>
            <tr><td>2</td><td><code>/api/v1/pokemones?buscar=char</code></td><td>Buscar por nombre</td><td>200</td></tr>
            <tr><td>3</td><td><code>/api/v1/pokemones?tipo=fire&amp;capturado=1</code></td><td>Filtrar por tipo y estado</td><td>200</td></tr>
            <tr><td>4</td><td><code>/api/v1/pokemones?peso_min=50&amp;peso_max=200&amp;orden=peso&amp;direccion=desc</code></td><td>Rango de peso ordenado</td><td>200</td></tr>
            <tr><td>5</td><td><code>/api/v1/pokemones?incluir=tipos,entrenador&amp;por_pagina=15</code></td><td>Relaciones y paginación personalizada</td><td>200</td></tr>
            <tr><td>6</td><td><code>/api/v2/pokemones</code></td><td>Misma lista con la estructura de v2</td><td>200</td></tr>
            <tr><td>7</td><td><code>/api/v1/pokemones?por_pagina=500</code></td><td>Parámetro inválido</td><td>422</td></tr>
            <tr><td>8</td><td><code>/api/v1/pokemones?orden=password</code></td><td>Orden fuera de la lista blanca</td><td>422</td></tr>
            <tr><td>9</td><td><code>/api/v1/pokemones/9999</code></td><td>Pokémon inexistente (JSON personalizado)</td><td>404</td></tr>
            <tr><td>10</td><td><code>/api/v3/pokemones</code></td><td>Versión que no existe</td><td>404</td></tr>
        </tbody>
    </table>
    <div class="u-tip">✅ <strong>Comprueba la optimización:</strong> activa <code>Model::preventLazyLoading()</code> y cuenta las consultas de la petición 5. Deben ser pocas (total, Pokémon, tipos y entrenadores), sin importar cuántos Pokémon devuelva.</div>
</div>

{{-- RESUMEN --}}
<div class="u-card">
    <h2>📝 Resumen del módulo</h2>
    <table class="u-table">
        <thead><tr><th>Concepto</th><th>Lo que debes recordar</th></tr></thead>
        <tbody>
            <tr><td>Paginación</td><td><code>paginate()</code> + <code>withQueryString()</code>; tope en <code>por_pagina</code></td></tr>
            <tr><td>Búsqueda</td><td><code>LIKE "%término%"</code>; agrupa los <code>orWhere</code> en una función</td></tr>
            <tr><td>Filtros</td><td>Scopes + <code>when()</code>; valida siempre los parámetros de la URL</td></tr>
            <tr><td>Ordenamiento</td><td>Solo campos de una lista blanca (<code>in:</code>)</td></tr>
            <tr><td>Excepciones</td><td>Centralízalas (<code>bootstrap/app.php</code> o <code>Handler.php</code>); JSON con código correcto</td></tr>
            <tr><td>APIs externas</td><td><code>timeout()</code>, <code>retry()</code> y capturar <code>ConnectionException</code></td></tr>
            <tr><td>N+1</td><td>Una consulta por elemento; se soluciona con <code>with()</code></td></tr>
            <tr><td>Carga eficiente</td><td><code>with()</code>, <code>load()</code>, <code>withCount()</code>, <code>preventLazyLoading()</code></td></tr>
            <tr><td>Versionamiento</td><td><code>/v1</code>, <code>/v2</code>; no rompas versiones activas y avisa con <code>Sunset</code></td></tr>
        </tbody>
    </table>

    <h3>📚 Recursos útiles</h3>
    <ul>
        <li>🌐 <a href="https://pokeapi.co/docs/v2" target="_blank" style="color:#c084fc">Documentación de PokéAPI</a></li>
        <li>🐘 <a href="https://laravel.com/docs/pagination" target="_blank" style="color:#c084fc">Laravel: Paginación</a></li>
        <li>🐘 <a href="https://laravel.com/docs/eloquent-relationships#eager-loading" target="_blank" style="color:#c084fc">Laravel: Eager loading</a></li>
        <li>🐘 <a href="https://laravel.com/docs/errors" target="_blank" style="color:#c084fc">Laravel: Manejo de errores</a></li>
        <li>📖 <a href="https://restfulapi.net/" target="_blank" style="color:#c084fc">Buenas prácticas de APIs REST</a></li>
    </ul>
</div>

@endverbatim

@endsection

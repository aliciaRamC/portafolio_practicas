{{-- resources/views/unidades/api-3.blade.php (se muestra en /modulo/api/3) --}}
@extends('layouts.app')

@section('title', 'Construcción de API con Laravel')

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
    .b-get { background:#16a34a; color:#fff; } .b-post { background:#2563eb; color:#fff; }
    .b-put { background:#d97706; color:#fff; } .b-patch { background:#7c3aed; color:#fff; }
    .b-del { background:#dc2626; color:#fff; }
    .u-grid2 { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:1rem; }
    .u-mini { background:#1f1a2e; border-radius:16px; padding:1rem 1.25rem; }
    .u-mini strong { color:#d8b4fe; }
    @media print { .no-print { display:none !important; } .u-card { break-inside:avoid; } }
</style>

{{-- ENCABEZADO --}}
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h1 class="u-title">🟠 Módulo 3 — Construcción de API con Laravel</h1>
        <p class="u-sub text-muted">Rutas API · Controladores --api · index, show, store, update, destroy · Respuestas JSON · PokéAPI</p>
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
        <div><span class="num">1</span>APIs REST en Laravel</div>
        <div><span class="num">2</span>Rutas en api.php</div>
        <div><span class="num">3</span>Controladores --api</div>
        <div><span class="num">4</span>index, show, store, update, destroy</div>
        <div><span class="num">5</span>Respuestas JSON y códigos</div>
        <div><span class="num">6</span>Proyecto: Pokédex API</div>
    </div>
</div>

{{-- 3.1 INTRO --}}
<div class="u-card">
    <h2>1️⃣ Introducción a APIs REST en Laravel</h2>
    <p class="u-sub">Dejamos de consumir una API y construimos la nuestra</p>
    <p>En módulos anteriores <strong>consumimos</strong> PokéAPI. Ahora crearemos <strong>nuestra propia API de Pokémon</strong>, con datos guardados en nuestra base de datos (los modelos <code>Pokemon</code>, <code>Tipo</code> y <code>Entrenador</code> del Módulo 2). En lugar de páginas HTML devolveremos <strong>datos JSON</strong>.</p>

    <table class="u-table">
        <thead><tr><th></th><th>Aplicación Web</th><th>API REST</th></tr></thead>
        <tbody>
            <tr><td><strong>Respuesta</strong></td><td>HTML (vistas Blade)</td><td>JSON</td></tr>
            <tr><td><strong>Estado</strong></td><td>Sesión guardada en el navegador</td><td>Sin estado: cada petición lleva todo lo necesario</td></tr>
            <tr><td><strong>Autenticación</strong></td><td>Sesiones y cookies</td><td>Tokens (Sanctum, Passport)</td></tr>
            <tr><td><strong>Archivo de rutas</strong></td><td><code>routes/web.php</code></td><td><code>routes/api.php</code></td></tr>
        </tbody>
    </table>

    <h3>Estructura de una URL de API</h3>
<pre><code>https://tudominio.com/api/pokemones/25
       │            │    │         │
       │            │    │         └── Identificador del recurso
       │            │    └── Recurso: con qué trabajamos
       │            └── Prefijo automático de routes/api.php
       └── Dominio de tu aplicación</code></pre>

    <h3>Endpoints de nuestra Pokédex</h3>
    <table class="u-table">
        <thead><tr><th>Método</th><th>Endpoint</th><th>¿Qué hace?</th></tr></thead>
        <tbody>
            <tr><td><span class="u-badge b-get">GET</span></td><td><code>/api/pokemones</code></td><td>Lista todos los Pokémon</td></tr>
            <tr><td><span class="u-badge b-get">GET</span></td><td><code>/api/pokemones/{pokemon}</code></td><td>Muestra un Pokémon</td></tr>
            <tr><td><span class="u-badge b-post">POST</span></td><td><code>/api/pokemones</code></td><td>Registra un Pokémon nuevo</td></tr>
            <tr><td><span class="u-badge b-put">PUT</span> <span class="u-badge b-patch">PATCH</span></td><td><code>/api/pokemones/{pokemon}</code></td><td>Actualiza un Pokémon</td></tr>
            <tr><td><span class="u-badge b-del">DELETE</span></td><td><code>/api/pokemones/{pokemon}</code></td><td>Elimina un Pokémon</td></tr>
        </tbody>
    </table>

    <h3>Flujo de una petición</h3>
<pre><code>1️⃣ El cliente pide GET /api/pokemones/25
        ⬇️
2️⃣ Laravel busca la ruta en routes/api.php
        ⬇️
3️⃣ La ruta llama al método show() del PokemonController
        ⬇️
4️⃣ El controlador usa el modelo Pokemon para consultar la BD
        ⬇️
5️⃣ Devuelve una respuesta JSON con su código de estado</code></pre>
</div>

{{-- 3.2 RUTAS --}}
<div class="u-card">
    <h2>2️⃣ Rutas API: uso de <code>routes/api.php</code></h2>

    <div class="u-tip">
        ⚠️ <strong>Laravel 11 o superior:</strong> el archivo <code>routes/api.php</code> no existe por defecto. Créalo con
        <code>php artisan install:api</code> (instala también Sanctum y ejecuta las migraciones).
    </div>

    <p>Todas las rutas de este archivo llevan <strong>automáticamente</strong> el prefijo <code>/api</code>.</p>

    <h3>Ruta de prueba</h3>
<pre><code>use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::get('/prueba', function () {
    return response()->json([
        'mensaje' => '¡Hola desde mi Pokédex API!',
        'exito'   => true,
    ], Response::HTTP_OK);
});

// Parámetro obligatorio
Route::get('/saludo/{entrenador}', function (string $entrenador) {
    return response()->json(['mensaje' => "¡Bienvenido, entrenador {$entrenador}!"]);
});

// Parámetro opcional
Route::get('/bienvenida/{nombre?}', function (string $nombre = 'Ash') {
    return response()->json(['mensaje' => "Hola, {$nombre}"]);
});</code></pre>
    <p>Pruébalo en: <code>http://127.0.0.1:8000/api/prueba</code></p>

    <h3>Rutas a un controlador (forma manual)</h3>
<pre><code>use App\Http\Controllers\PokemonController;

Route::get('/pokemones', [PokemonController::class, 'index']);
Route::get('/pokemones/{pokemon}', [PokemonController::class, 'show']);
Route::post('/pokemones', [PokemonController::class, 'store']);
Route::put('/pokemones/{pokemon}', [PokemonController::class, 'update']);
Route::delete('/pokemones/{pokemon}', [PokemonController::class, 'destroy']);</code></pre>

    <h3>✅ Forma simplificada: <code>apiResource</code></h3>
<pre><code>Route::apiResource('pokemones', PokemonController::class)
    ->parameters(['pokemones' => 'pokemon']);</code></pre>
    <div class="u-tip">
        💡 ¡Una sola instrucción genera las 5 rutas REST! El método <code>parameters()</code> le dice a Laravel que el parámetro se llama <code>{pokemon}</code>
        (si no lo indicas, Laravel intenta singularizar "pokemones" en inglés y puede dar un nombre incorrecto).
    </div>

    <table class="u-table">
        <thead><tr><th>Método</th><th>Endpoint</th><th>Controlador</th><th>Nombre</th></tr></thead>
        <tbody>
            <tr><td>GET</td><td><code>/api/pokemones</code></td><td><code>index</code></td><td><code>pokemones.index</code></td></tr>
            <tr><td>POST</td><td><code>/api/pokemones</code></td><td><code>store</code></td><td><code>pokemones.store</code></td></tr>
            <tr><td>GET</td><td><code>/api/pokemones/{pokemon}</code></td><td><code>show</code></td><td><code>pokemones.show</code></td></tr>
            <tr><td>PUT/PATCH</td><td><code>/api/pokemones/{pokemon}</code></td><td><code>update</code></td><td><code>pokemones.update</code></td></tr>
            <tr><td>DELETE</td><td><code>/api/pokemones/{pokemon}</code></td><td><code>destroy</code></td><td><code>pokemones.destroy</code></td></tr>
        </tbody>
    </table>

    <h3>Variaciones útiles</h3>
<pre><code>// Todas menos eliminar
Route::apiResource('pokemones', PokemonController::class)->except(['destroy']);

// Solo lectura (como PokéAPI)
Route::apiResource('tipos', TipoController::class)->only(['index', 'show']);

// Varios recursos a la vez
Route::apiResources([
    'pokemones'    => PokemonController::class,
    'entrenadores' => EntrenadorController::class,
]);</code></pre>

    <h3>Ver las rutas registradas</h3>
<pre><code>php artisan route:list --path=api</code></pre>
    <div class="u-tip">✅ Si no ves tus rutas, verifica que estén en <code>routes/api.php</code> y no en <code>web.php</code>.</div>
</div>

{{-- 3.3 CONTROLADORES --}}
<div class="u-card">
    <h2>3️⃣ Controladores de recurso (<code>--api</code>)</h2>
<pre><code>php artisan make:controller PokemonController --api</code></pre>
    <p>La bandera <code>--api</code> genera los <strong>5 métodos</strong> necesarios (<code>index, store, show, update, destroy</code>) y omite <code>create</code> y <code>edit</code>, que solo sirven para formularios HTML.</p>

<pre><code>&lt;?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PokemonController extends Controller
{
    public function index() { }                          // GET    /api/pokemones
    public function store(Request $request) { }          // POST   /api/pokemones
    public function show($id) { }                        // GET    /api/pokemones/{pokemon}
    public function update(Request $request, $id) { }    // PUT    /api/pokemones/{pokemon}
    public function destroy($id) { }                     // DELETE /api/pokemones/{pokemon}
}</code></pre>

    <h3>Reutilizamos el modelo del Módulo 2</h3>
<pre><code>// app/Models/Pokemon.php
class Pokemon extends Model
{
    use HasFactory;

    protected $table = 'pokemones';

    protected $fillable = [
        'entrenador_id', 'pokeapi_id', 'nombre', 'altura', 'peso',
        'experiencia_base', 'imagen', 'capturado',
    ];

    protected $casts = ['capturado' => 'boolean'];

    public function tipos()
    {
        return $this->belongsToMany(Tipo::class, 'pokemon_tipo');
    }
}</code></pre>

    <h3>Vinculación implícita de modelo</h3>
    <p>Si el nombre de la variable coincide con el parámetro de la ruta (<code>{pokemon}</code> → <code>$pokemon</code>), Laravel busca el registro por ti y devuelve <strong>404</strong> automáticamente si no existe.</p>
<pre><code>// ❌ Forma básica
public function show($id)
{
    $pokemon = Pokemon::findOrFail($id);
    // ...
}

// ✅ Forma mejorada
public function show(Pokemon $pokemon)
{
    return response()->json($pokemon);
}</code></pre>

    <div class="u-tip">
        💡 <strong>Tip:</strong> ¿Quieres buscar por el id de PokéAPI en vez del id interno? Agrega en el modelo
        <code>public function getRouteKeyName() { return 'pokeapi_id'; }</code> y entonces <code>/api/pokemones/25</code> devolverá a Pikachu.
    </div>
</div>

{{-- 3.4 METODOS --}}
<div class="u-card">
    <h2>4️⃣ Métodos: index, store, show, update, destroy</h2>

    <table class="u-table">
        <thead><tr><th>Método</th><th>HTTP</th><th>Propósito</th><th>Código de éxito</th></tr></thead>
        <tbody>
            <tr><td><code>index</code></td><td>GET</td><td>Listar todos</td><td>200 OK</td></tr>
            <tr><td><code>store</code></td><td>POST</td><td>Crear nuevo</td><td>201 Created</td></tr>
            <tr><td><code>show</code></td><td>GET</td><td>Mostrar uno</td><td>200 OK</td></tr>
            <tr><td><code>update</code></td><td>PUT/PATCH</td><td>Modificar</td><td>200 OK</td></tr>
            <tr><td><code>destroy</code></td><td>DELETE</td><td>Eliminar</td><td>204 No Content</td></tr>
        </tbody>
    </table>

    <h3>1️⃣ index() — Listar con búsqueda y filtros</h3>
<pre><code>use App\Models\Pokemon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

public function index(Request $request)
{
    $query = Pokemon::with('tipos');

    // 🔍 ?buscar=char  → charmander, charizard...
    if ($request->filled('buscar')) {
        $query->where('nombre', 'LIKE', '%' . $request->input('buscar') . '%');
    }

    // 🔥 ?tipo=fire → solo Pokémon de ese tipo (relación N:N)
    if ($request->filled('tipo')) {
        $query->whereHas('tipos', fn ($q) =&gt; $q->where('nombre', $request->input('tipo')));
    }

    // ✅ ?capturado=1
    if ($request->has('capturado')) {
        $query->where('capturado', $request->boolean('capturado'));
    }

    // 📄 Paginación: 10 por página
    $pokemones = $query->orderBy('pokeapi_id')->paginate(10);

    return response()->json([
        'exito'   => true,
        'mensaje' => 'Lista de Pokémon obtenida correctamente',
        'datos'   => $pokemones,
    ], Response::HTTP_OK);
}</code></pre>

    <table class="u-table">
        <thead><tr><th>URL</th><th>¿Qué hace?</th></tr></thead>
        <tbody>
            <tr><td><code>/api/pokemones</code></td><td>Todos, página 1</td></tr>
            <tr><td><code>/api/pokemones?page=2</code></td><td>Página 2</td></tr>
            <tr><td><code>/api/pokemones?buscar=char</code></td><td>Nombres que contienen "char"</td></tr>
            <tr><td><code>/api/pokemones?tipo=fire</code></td><td>Solo tipo fuego</td></tr>
            <tr><td><code>/api/pokemones?tipo=water&amp;capturado=1</code></td><td>Combinar filtros</td></tr>
        </tbody>
    </table>

    <h3>2️⃣ store() — Crear</h3>
<pre><code>public function store(Request $request)
{
    // Paso 1: validar (si falla → 422 automático)
    $datos = $request->validate([
        'pokeapi_id'       =&gt; 'required|integer|min:1|unique:pokemones,pokeapi_id',
        'nombre'           =&gt; 'required|string|max:50',
        'altura'           =&gt; 'required|numeric|min:0',
        'peso'             =&gt; 'required|numeric|min:0',
        'experiencia_base' =&gt; 'nullable|integer|min:0',
        'imagen'           =&gt; 'nullable|url',
        'capturado'        =&gt; 'boolean',
        'tipos'            =&gt; 'array',
        'tipos.*'          =&gt; 'exists:tipos,id',
    ]);

    // Paso 2: crear y relacionar tipos
    $pokemon = Pokemon::create(collect($datos)->except('tipos')->all());
    $pokemon->tipos()->sync($datos['tipos'] ?? []);

    // Paso 3: 201 Created
    return response()->json([
        'exito'   => true,
        'mensaje' => 'Pokémon creado exitosamente',
        'datos'   => $pokemon->load('tipos'),
    ], Response::HTTP_CREATED);
}</code></pre>

    <p><strong>Petición:</strong> <code>POST /api/pokemones</code> con cuerpo JSON:</p>
<pre><code>{
    "pokeapi_id": 25,
    "nombre": "pikachu",
    "altura": 0.4,
    "peso": 6.0,
    "experiencia_base": 112,
    "imagen": "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png",
    "tipos": [13]
}</code></pre>

    <h3>3️⃣ show() — Mostrar uno</h3>
<pre><code>public function show(Pokemon $pokemon)
{
    return response()->json([
        'exito'   => true,
        'mensaje' => 'Pokémon encontrado',
        'datos'   => $pokemon->load('tipos'),
    ], Response::HTTP_OK);
}</code></pre>
<pre><code>// GET /api/pokemones/1  →  200 OK
{
    "exito": true,
    "mensaje": "Pokémon encontrado",
    "datos": {
        "id": 1,
        "pokeapi_id": 25,
        "nombre": "pikachu",
        "altura": "0.40",
        "peso": "6.00",
        "capturado": false,
        "tipos": [ { "id": 13, "nombre": "electric" } ]
    }
}</code></pre>

    <h3>4️⃣ update() — Actualizar</h3>
<pre><code>use Illuminate\Validation\Rule;

public function update(Request $request, Pokemon $pokemon)
{
    // "sometimes": solo valida los campos que lleguen en la petición
    $datos = $request->validate([
        'pokeapi_id' =&gt; ['sometimes', 'integer', Rule::unique('pokemones', 'pokeapi_id')->ignore($pokemon->id)],
        'nombre'     =&gt; 'sometimes|required|string|max:50',
        'altura'     =&gt; 'sometimes|numeric|min:0',
        'peso'       =&gt; 'sometimes|numeric|min:0',
        'capturado'  =&gt; 'boolean',
        'tipos'      =&gt; 'array',
        'tipos.*'    =&gt; 'exists:tipos,id',
    ]);

    $pokemon->update(collect($datos)->except('tipos')->all());

    if (isset($datos['tipos'])) {
        $pokemon->tipos()->sync($datos['tipos']);
    }

    return response()->json([
        'exito'   => true,
        'mensaje' => 'Pokémon actualizado correctamente',
        'datos'   => $pokemon->load('tipos'),
    ], Response::HTTP_OK);
}</code></pre>

    <table class="u-table">
        <thead><tr><th>Método</th><th>Uso típico</th><th>Ejemplo</th></tr></thead>
        <tbody>
            <tr><td><strong>PUT</strong></td><td>Reemplazar TODO el recurso</td><td>Enviar todos los campos del Pokémon</td></tr>
            <tr><td><strong>PATCH</strong></td><td>Modificar solo algunos campos</td><td><code>{"capturado": true}</code></td></tr>
        </tbody>
    </table>

    <h3>5️⃣ destroy() — Eliminar</h3>
<pre><code>public function destroy(Pokemon $pokemon)
{
    $pokemon->delete();

    // 204 No Content: éxito y SIN cuerpo en la respuesta
    return response()->noContent();
}</code></pre>
    <div class="u-tip">⚠️ Una respuesta <strong>204</strong> nunca debe llevar cuerpo. Si quieres devolver un mensaje de confirmación, usa <strong>200 OK</strong>.</div>

    <h3>🌟 Extra: importar un Pokémon desde PokéAPI</h3>
    <p>Un endpoint propio que consume la API externa y guarda el resultado. Defínelo <strong>antes</strong> de <code>apiResource</code> para que no choque con <code>/pokemones/{pokemon}</code>.</p>
<pre><code>// routes/api.php
Route::post('/pokemones/importar/{nombre}', [PokemonController::class, 'importar']);

// PokemonController.php
use Illuminate\Support\Facades\Http;

public function importar(string $nombre)
{
    $respuesta = Http::get('https://pokeapi.co/api/v2/pokemon/' . strtolower($nombre));

    if ($respuesta->notFound()) {
        return response()->json([
            'exito'   => false,
            'mensaje' => "El Pokémon '{$nombre}' no existe en PokéAPI",
        ], Response::HTTP_NOT_FOUND);
    }

    if ($respuesta->failed()) {
        return response()->json([
            'exito'   => false,
            'mensaje' => 'PokéAPI no está disponible en este momento',
        ], Response::HTTP_BAD_GATEWAY);   // 502
    }

    $d = $respuesta->json();

    $pokemon = Pokemon::updateOrCreate(
        ['pokeapi_id' => $d['id']],
        [
            'nombre'           => $d['name'],
            'altura'           => $d['height'] / 10,
            'peso'             => $d['weight'] / 10,
            'experiencia_base' => $d['base_experience'] ?? 0,
            'imagen'           => $d['sprites']['front_default'],
        ]
    );

    return response()->json([
        'exito'   => true,
        'mensaje' => 'Pokémon importado desde PokéAPI',
        'datos'   => $pokemon,
    ], Response::HTTP_CREATED);
}</code></pre>
</div>

{{-- 3.5 RESPUESTAS --}}
<div class="u-card">
    <h2>5️⃣ Respuestas JSON con códigos de estado</h2>
    <p>Los códigos HTTP le dicen al cliente <strong>qué pasó</strong> con su petición. Son parte del contrato de tu API.</p>

    <h3>Estructura recomendada</h3>
<pre><code>{
    "exito": true,
    "mensaje": "Operación completada exitosamente",
    "datos": { },
    "errores": { }
}</code></pre>

    <table class="u-table">
        <thead><tr><th>Código</th><th>Nombre</th><th>Cuándo usarlo</th><th>Constante en Laravel</th></tr></thead>
        <tbody>
            <tr><td><strong>200</strong></td><td>OK</td><td>Lectura o actualización exitosa</td><td><code>HTTP_OK</code></td></tr>
            <tr><td><strong>201</strong></td><td>Created</td><td>Se creó un recurso</td><td><code>HTTP_CREATED</code></td></tr>
            <tr><td><strong>204</strong></td><td>No Content</td><td>Eliminación exitosa, sin cuerpo</td><td><code>HTTP_NO_CONTENT</code></td></tr>
            <tr><td><strong>400</strong></td><td>Bad Request</td><td>Petición mal formada</td><td><code>HTTP_BAD_REQUEST</code></td></tr>
            <tr><td><strong>401</strong></td><td>Unauthorized</td><td>Falta autenticación o token inválido</td><td><code>HTTP_UNAUTHORIZED</code></td></tr>
            <tr><td><strong>403</strong></td><td>Forbidden</td><td>Autenticado pero sin permiso</td><td><code>HTTP_FORBIDDEN</code></td></tr>
            <tr><td><strong>404</strong></td><td>Not Found</td><td>El recurso no existe</td><td><code>HTTP_NOT_FOUND</code></td></tr>
            <tr><td><strong>409</strong></td><td>Conflict</td><td>Conflicto con el estado actual (duplicado)</td><td><code>HTTP_CONFLICT</code></td></tr>
            <tr><td><strong>422</strong></td><td>Unprocessable Entity</td><td>Falló la validación</td><td><code>HTTP_UNPROCESSABLE_ENTITY</code></td></tr>
            <tr><td><strong>429</strong></td><td>Too Many Requests</td><td>Demasiadas peticiones</td><td><code>HTTP_TOO_MANY_REQUESTS</code></td></tr>
            <tr><td><strong>500</strong></td><td>Internal Server Error</td><td>Error inesperado en el servidor</td><td><code>HTTP_INTERNAL_SERVER_ERROR</code></td></tr>
            <tr><td><strong>502</strong></td><td>Bad Gateway</td><td>Una API externa (PokéAPI) falló</td><td><code>HTTP_BAD_GATEWAY</code></td></tr>
            <tr><td><strong>503</strong></td><td>Service Unavailable</td><td>Servicio en mantenimiento</td><td><code>HTTP_SERVICE_UNAVAILABLE</code></td></tr>
        </tbody>
    </table>

    <h3>Ejemplos con Pokémon</h3>
<pre><code>// ✅ 200 OK
return response()->json([
    'exito' => true, 'mensaje' => 'Datos obtenidos', 'datos' => $pokemones,
], Response::HTTP_OK);

// ✅ 201 Created
return response()->json([
    'exito' => true, 'mensaje' => 'Pokémon creado', 'datos' => $pokemon,
], Response::HTTP_CREATED);

// ✅ 204 No Content
return response()->noContent();

// ❌ 404 Not Found
return response()->json([
    'exito'   => false,
    'mensaje' => 'El Pokémon solicitado no existe',
    'errores' => ['id' => 'No hay un Pokémon con ese identificador'],
], Response::HTTP_NOT_FOUND);

// ❌ 409 Conflict: Pokémon ya registrado
if (Pokemon::where('pokeapi_id', 25)->exists()) {
    return response()->json([
        'exito' => false, 'mensaje' => 'Pikachu ya está registrado',
    ], Response::HTTP_CONFLICT);
}

// ❌ 401 / 403
return response()->json(['exito' => false, 'mensaje' => 'Debes iniciar sesión'], Response::HTTP_UNAUTHORIZED);
return response()->json(['exito' => false, 'mensaje' => 'No tienes permisos'], Response::HTTP_FORBIDDEN);</code></pre>

    <h3>422 automático al validar</h3>
    <p>Con <code>$request->validate()</code>, si falla, Laravel responde solo (siempre que la petición envíe el encabezado <code>Accept: application/json</code>):</p>
<pre><code>{
    "message": "The nombre field is required. (and 1 more error)",
    "errors": {
        "nombre": ["The nombre field is required."],
        "peso": ["The peso field must be a number."]
    }
}</code></pre>

    <h3>500: capturar errores inesperados</h3>
<pre><code>try {
    $pokemon = Pokemon::create($datos);
    return response()->json($pokemon, Response::HTTP_CREATED);
} catch (\Exception $e) {
    return response()->json([
        'exito'   => false,
        'mensaje' => 'Error al crear el Pokémon',
        'error'   => config('app.debug') ? $e->getMessage() : 'Error interno',
    ], Response::HTTP_INTERNAL_SERVER_ERROR);
}</code></pre>

    <div class="u-grid2">
        <div class="u-mini">
            <strong>✅ Haz esto</strong>
            <ul class="mb-0">
                <li>Incluye siempre <code>exito</code>, <code>mensaje</code> y <code>datos</code>.</li>
                <li>Usa el código correcto, no siempre 200.</li>
                <li>Pon los errores en un campo <code>errores</code>.</li>
                <li>Mensajes claros para quien consume tu API.</li>
            </ul>
        </div>
        <div class="u-mini">
            <strong>❌ Evita esto</strong>
            <ul class="mb-0">
                <li>Devolver datos sueltos sin estructura.</li>
                <li>Responder 200 aunque haya un error.</li>
                <li>Mensajes como "Error desconocido".</li>
                <li>Exponer rutas o detalles internos del servidor.</li>
            </ul>
        </div>
    </div>
</div>

{{-- 3.6 PROYECTO --}}
<div class="u-card">
    <h2>6️⃣ Proyecto integrador: Pokédex API completa</h2>

<pre><code>Proyecto: PokedexApi
├── Migración   → pokemones (Módulo 2)
├── Modelo      → Pokemon.php
├── Controlador → PokemonController.php  (--api)
├── Rutas       → routes/api.php
└── Pruebas     → Postman / Thunder Client / Insomnia</code></pre>

    <h3>Paso a paso</h3>
<pre><code># 1. Habilitar la API (Laravel 11+)
php artisan install:api

# 2. Migraciones, modelos y datos del Módulo 2
php artisan migrate
php artisan db:seed --class=TipoSeeder

# 3. Controlador
php artisan make:controller PokemonController --api</code></pre>

<pre><code>// 4. routes/api.php
&lt;?php

use App\Http\Controllers\PokemonController;
use Illuminate\Support\Facades\Route;

Route::post('/pokemones/importar/{nombre}', [PokemonController::class, 'importar']);

Route::apiResource('pokemones', PokemonController::class)
    ->parameters(['pokemones' => 'pokemon']);</code></pre>

<pre><code># 5. Verificar rutas y arrancar
php artisan route:list --path=api
php artisan serve</code></pre>

    <h3>🧪 Tabla de pruebas</h3>
    <table class="u-table">
        <thead><tr><th>#</th><th>Método</th><th>URL</th><th>Cuerpo JSON</th><th>Esperado</th></tr></thead>
        <tbody>
            <tr><td>1</td><td><span class="u-badge b-post">POST</span></td><td><code>/api/pokemones/importar/pikachu</code></td><td>—</td><td>201</td></tr>
            <tr><td>2</td><td><span class="u-badge b-post">POST</span></td><td><code>/api/pokemones/importar/pikachu-falso</code></td><td>—</td><td>404</td></tr>
            <tr><td>3</td><td><span class="u-badge b-post">POST</span></td><td><code>/api/pokemones</code></td><td><code>{"pokeapi_id":132,"nombre":"ditto","altura":0.3,"peso":4}</code></td><td>201</td></tr>
            <tr><td>4</td><td><span class="u-badge b-post">POST</span></td><td><code>/api/pokemones</code></td><td><code>{"nombre":""}</code></td><td>422</td></tr>
            <tr><td>5</td><td><span class="u-badge b-get">GET</span></td><td><code>/api/pokemones?tipo=electric</code></td><td>—</td><td>200</td></tr>
            <tr><td>6</td><td><span class="u-badge b-get">GET</span></td><td><code>/api/pokemones/1</code></td><td>—</td><td>200</td></tr>
            <tr><td>7</td><td><span class="u-badge b-patch">PATCH</span></td><td><code>/api/pokemones/1</code></td><td><code>{"capturado":true}</code></td><td>200</td></tr>
            <tr><td>8</td><td><span class="u-badge b-del">DELETE</span></td><td><code>/api/pokemones/1</code></td><td>—</td><td>204</td></tr>
            <tr><td>9</td><td><span class="u-badge b-get">GET</span></td><td><code>/api/pokemones/9999</code></td><td>—</td><td>404</td></tr>
        </tbody>
    </table>

    <div class="u-tip">💡 En Postman o Insomnia agrega siempre el encabezado <code>Accept: application/json</code>; así Laravel responde con JSON (y no con una página HTML) cuando hay errores 404 o 422.</div>
</div>

{{-- BUENAS PRACTICAS Y EJERCICIOS --}}
<div class="u-card">
    <h2>🛡️ Buenas prácticas</h2>
    <ul>
        <li><strong>Recursos en plural:</strong> <code>/api/pokemones</code>, <code>/api/tipos</code>, no <code>/api/pokemon</code>.</li>
        <li><strong>Verbos correctos:</strong> GET para leer, POST para crear, PUT/PATCH para actualizar, DELETE para eliminar.</li>
        <li><strong>Valida siempre</strong> lo que envía el cliente.</li>
        <li><strong>Pagina</strong> los listados: <code>paginate(10)</code> en lugar de <code>all()</code> (PokéAPI tiene más de 1300 Pokémon).</li>
        <li><strong>Respuestas JSON en errores:</strong> asegúrate de que las rutas <code>api/*</code> siempre devuelvan JSON.</li>
    </ul>
<pre><code>// Laravel 11+ → bootstrap/app.php
->withExceptions(function (Exceptions $exceptions) {
    $exceptions->shouldRenderJsonWhen(
        fn ($request, $e) => $request->is('api/*')
    );
})

// Laravel 10 → app/Exceptions/Handler.php
protected function shouldReturnJson($request, Throwable $e): bool
{
    return $request->is('api/*');
}</code></pre>

    <h3>📝 Ejercicios</h3>
    <ol>
        <li><strong>API de Tipos:</strong> crea <code>TipoController --api</code> de solo lectura (<code>only(['index','show'])</code>) que liste los tipos y, en <code>show</code>, devuelva los Pokémon de ese tipo.</li>
        <li><strong>Filtros avanzados:</strong> agrega a <code>index()</code> los parámetros <code>?peso_min=</code>, <code>?peso_max=</code> y <code>?orden=peso&amp;direccion=desc</code>.</li>
        <li><strong>Entrenadores:</strong> crea <code>EntrenadorController</code> y haz que <code>show()</code> devuelva al entrenador con su perfil y su equipo (<code>with(['perfil', 'pokemones.tipos'])</code>).</li>
        <li><strong>Importación masiva:</strong> crea <code>POST /api/pokemones/importar-lote?limite=10</code> que importe varios Pokémon desde PokéAPI.</li>
    </ol>
</div>

{{-- RESUMEN --}}
<div class="u-card">
    <h2>📝 Resumen del módulo</h2>
    <table class="u-table">
        <thead><tr><th>Concepto</th><th>Lo que debes recordar</th></tr></thead>
        <tbody>
            <tr><td>Rutas API</td><td>En <code>routes/api.php</code>, con prefijo automático <code>/api</code></td></tr>
            <tr><td><code>apiResource</code></td><td>Genera las 5 rutas REST con una línea</td></tr>
            <tr><td>Controlador <code>--api</code></td><td>Solo los 5 métodos, sin vistas HTML</td></tr>
            <tr><td>Vinculación implícita</td><td>Recibe el modelo; Laravel lo busca o devuelve 404</td></tr>
            <tr><td><code>index()</code></td><td>Listar, filtrar y paginar → 200</td></tr>
            <tr><td><code>store()</code></td><td>Validar y crear → 201 (o 422)</td></tr>
            <tr><td><code>show()</code></td><td>Mostrar uno → 200 (o 404)</td></tr>
            <tr><td><code>update()</code></td><td>Validar con <code>sometimes</code> y actualizar → 200</td></tr>
            <tr><td><code>destroy()</code></td><td>Eliminar → 204 sin cuerpo</td></tr>
            <tr><td>Respuesta uniforme</td><td><code>{ exito, mensaje, datos, errores }</code></td></tr>
        </tbody>
    </table>

    <h3>📚 Recursos útiles</h3>
    <ul>
        <li>🌐 <a href="https://pokeapi.co/" target="_blank" style="color:#c084fc">Documentación de PokéAPI</a></li>
        <li>🐘 <a href="https://laravel.com/docs/controllers#api-resource-routes" target="_blank" style="color:#c084fc">Laravel: API resource routes</a></li>
        <li>🐘 <a href="https://laravel.com/docs/responses" target="_blank" style="color:#c084fc">Laravel: Respuestas HTTP</a></li>
        <li>🧪 <a href="https://www.postman.com/" target="_blank" style="color:#c084fc">Postman</a> · <a href="https://insomnia.rest/" target="_blank" style="color:#c084fc">Insomnia</a></li>
    </ul>
</div>

@endverbatim

@endsection

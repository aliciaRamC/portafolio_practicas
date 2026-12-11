{{-- resources/views/modulo/api-1.blade.php (se muestra en /modulo/api/1) --}}
@extends('layouts.app')

@section('title', 'Fundamentos de APIs y REST')

@section('content')

<style>
    .u-card { background:#2a2438; color:#e9e3f7; border-radius:24px; padding:2rem 2.5rem; margin-bottom:1.5rem; }
    .u-card h2 { color:#c084fc; font-size:1.6rem; font-weight:700; margin-bottom:.4rem; }
    .u-card h3 { color:#d8b4fe; font-size:1.15rem; margin:1.4rem 0 .6rem; }
    .u-card p, .u-card li { line-height:1.7; }
    .u-sub { color:#a78bfa; font-size:.95rem; margin-bottom:1rem; }
    .u-title { color:#c084fc; font-weight:800; }
    .u-temario { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:1.5rem; text-align:center; margin-top:1.5rem; }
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
        <h1 class="u-title">📘 Fundamentos de APIs y REST</h1>
        <p class="u-sub text-muted">¿Qué es una API? · REST · Métodos HTTP · Códigos de estado · PokéAPI</p>
    </div>
    <div class="no-print d-flex gap-2">
        <a href="{{ url()->previous() }}" class="btn btn-dark">← Volver</a>
        <button onclick="window.print()" class="btn btn-primary">🖨 Imprimir</button>
    </div>
</div>

{{-- PROGRESO --}}
<div class="u-card">
    <div class="d-flex justify-content-between mb-2">
        <h2 style="font-size:1.2rem;margin:0">📊 Progreso</h2>
        <strong style="color:#c084fc">100%</strong>
    </div>
    <div class="u-progress"><span></span></div>
    <div class="u-ok">✅ ¡Unidad completada con éxito! ✅</div>
</div>

{{-- TEMARIO --}}
<div class="u-card">
    <h2 style="font-size:1.2rem">📋 Temario de la unidad</h2>
    <div class="u-temario">
        <div><span class="num">1</span>¿Qué es una API?</div>
        <div><span class="num">2</span>Arquitectura REST</div>
        <div><span class="num">3</span>JSON-RPC y GraphQL</div>
        <div><span class="num">4</span>Métodos HTTP</div>
        <div><span class="num">5</span>Códigos de estado</div>
        <div><span class="num">6</span>Laravel + PokéAPI</div>
    </div>
</div>

{{-- 1. QUÉ ES UNA API --}}
<div class="u-card">
    <h2>1️⃣ ¿Qué es una API?</h2>
    <p class="u-sub">Interfaz de Programación de Aplicaciones</p>
    <p>Una <strong>API</strong> es un conjunto de reglas que permite que diferentes aplicaciones se comuniquen entre sí. Define cómo se solicitan y envían los datos, qué formatos usar y qué respuestas esperar.</p>

    <div class="u-grid2">
        <div class="u-mini"><strong>🧑‍💻 Cliente</strong><br>Quien hace la solicitud (tu aplicación o navegador).</div>
        <div class="u-mini"><strong>🖥️ Servidor</strong><br>Quien tiene los datos y responde (ej. <code>pokeapi.co</code>).</div>
        <div class="u-mini"><strong>📨 Petición</strong><br>La solicitud de información.</div>
        <div class="u-mini"><strong>📬 Respuesta</strong><br>Los datos devueltos, generalmente en <strong>JSON</strong>.</div>
    </div>

    <div class="u-tip">
        💡 <strong>Ejemplo:</strong> al entrar a <code>https://pokeapi.co/api/v2/pokemon/ditto</code>, tu navegador (cliente) le pide información al servidor y este responde con los datos de Ditto en formato JSON.
    </div>
</div>

{{-- 2. REST --}}
<div class="u-card">
    <h2>2️⃣ Arquitectura REST</h2>
    <p class="u-sub">Transferencia de Estado Representacional</p>
    <p><strong>REST</strong> es un estilo de arquitectura para diseñar APIs que aprovecha los principios del protocolo HTTP. Es el estándar más usado actualmente.</p>

    <table class="u-table">
        <thead><tr><th>Principio</th><th>Descripción</th></tr></thead>
        <tbody>
            <tr><td><strong>Recursos</strong></td><td>Todo se trata como un recurso identificado por una URL.</td></tr>
            <tr><td><strong>Sin estado</strong></td><td>Cada petición contiene TODA la información necesaria; el servidor no guarda sesión.</td></tr>
            <tr><td><strong>Representaciones</strong></td><td>Los datos se envían en formatos como JSON o XML.</td></tr>
            <tr><td><strong>Operaciones estándar</strong></td><td>Se usan los métodos HTTP estándar.</td></tr>
        </tbody>
    </table>

    <h3>Recursos en PokéAPI</h3>
    <ul>
        <li><code>https://pokeapi.co/api/v2/pokemon/</code> → todos los Pokémon</li>
        <li><code>https://pokeapi.co/api/v2/pokemon/1</code> → Bulbasaur</li>
        <li><code>https://pokeapi.co/api/v2/type/</code> → tipos de Pokémon</li>
    </ul>
</div>

{{-- 3. OTROS ESTILOS --}}
<div class="u-card">
    <h2>3️⃣ Otros estilos: JSON-RPC y GraphQL</h2>

    <div class="u-grid2">
        <div class="u-mini">
            <strong>📡 JSON-RPC</strong>
            <ul class="mb-0">
                <li>Protocolo remoto simple que usa JSON.</li>
                <li>Llama a <strong>funciones</strong> en lugar de recursos.</li>
                <li>Menos estructurado que REST.</li>
            </ul>
            <pre><code>{ "method": "getPokemon", "params": { "id": 1 } }</code></pre>
        </div>
        <div class="u-mini">
            <strong>📊 GraphQL</strong>
            <ul class="mb-0">
                <li>Desarrollado por Facebook.</li>
                <li>El cliente pide <strong>exactamente los campos</strong> que necesita.</li>
                <li>Una única URL con consultas flexibles.</li>
                <li>Evita la "sobre-petición" de datos.</li>
            </ul>
        </div>
    </div>

    <h3>Comparación rápida</h3>
    <table class="u-table">
        <thead><tr><th>Característica</th><th>REST</th><th>JSON-RPC</th><th>GraphQL</th></tr></thead>
        <tbody>
            <tr><td>Enfoque</td><td>Recursos</td><td>Funciones</td><td>Esquemas y consultas</td></tr>
            <tr><td>URLs</td><td>Múltiples</td><td>Una o pocas</td><td>Una sola</td></tr>
            <tr><td>Formato de respuesta</td><td>Fijo por recurso</td><td>Definido por función</td><td>Definido por el cliente</td></tr>
            <tr><td>Facilidad de uso</td><td>✅ Muy fácil</td><td>✅ Sencillo</td><td>⚠️ Curva de aprendizaje</td></tr>
        </tbody>
    </table>
</div>

{{-- 4. MÉTODOS HTTP --}}
<div class="u-card">
    <h2>4️⃣ Métodos HTTP</h2>
    <p>Las APIs REST usan <strong>verbos HTTP</strong> para indicar qué acción realizar sobre un recurso.</p>

    <table class="u-table">
        <thead><tr><th>Método</th><th>Acción</th><th>Descripción</th><th>En PokéAPI</th></tr></thead>
        <tbody>
            <tr><td><span class="u-badge b-get">GET</span></td><td>Leer</td><td>Obtener datos sin modificar nada</td><td><code>GET /pokemon/ditto</code></td></tr>
            <tr><td><span class="u-badge b-post">POST</span></td><td>Crear</td><td>Enviar datos para crear un recurso nuevo</td><td>No disponible</td></tr>
            <tr><td><span class="u-badge b-put">PUT</span></td><td>Reemplazar</td><td>Actualizar TODO un recurso existente</td><td>No disponible</td></tr>
            <tr><td><span class="u-badge b-patch">PATCH</span></td><td>Modificar</td><td>Actualizar ALGUNOS campos</td><td>No disponible</td></tr>
            <tr><td><span class="u-badge b-del">DELETE</span></td><td>Eliminar</td><td>Borrar un recurso</td><td>No disponible</td></tr>
        </tbody>
    </table>

    <div class="u-tip">
        💡 <strong>Nota:</strong> PokéAPI es <strong>pública y de solo lectura</strong>, por eso solo funciona el método <strong>GET</strong>.
    </div>
</div>

{{-- 5. CÓDIGOS DE ESTADO --}}
<div class="u-card">
    <h2>5️⃣ Códigos de estado HTTP</h2>
    <p>El servidor siempre responde con un número que indica cómo fue tu solicitud.</p>

    <table class="u-table">
        <thead><tr><th>Código</th><th>Tipo</th><th>Significado</th><th>Ejemplo</th></tr></thead>
        <tbody>
            <tr><td>✅ <strong>2xx</strong></td><td>Éxito</td><td>La solicitud funcionó</td><td><strong>200 OK</strong></td></tr>
            <tr><td>⚠️ <strong>3xx</strong></td><td>Redirección</td><td>El recurso está en otra ubicación</td><td>301 Moved Permanently</td></tr>
            <tr><td>❌ <strong>4xx</strong></td><td>Error del cliente</td><td>El problema está en tu solicitud</td><td><strong>404 Not Found</strong></td></tr>
            <tr><td>💥 <strong>5xx</strong></td><td>Error del servidor</td><td>El servidor falló al procesar</td><td>500 Internal Server Error</td></tr>
        </tbody>
    </table>

    <h3>Ejemplos reales con PokéAPI</h3>
    <ul>
        <li>✅ <code>https://pokeapi.co/api/v2/pokemon/ditto</code> → <strong>200 OK</strong></li>
        <li>❌ <code>https://pokeapi.co/api/v2/pokemon/pikachu-falso</code> → <strong>404 Not Found</strong></li>
    </ul>
</div>

{{-- 6. LARAVEL --}}
<div class="u-card">
    <h2>6️⃣ Configuración inicial de Laravel</h2>

    <h3>🛠️ Requisitos previos</h3>
    <ul>
        <li>PHP 8.1 o superior</li>
        <li>Composer</li>
        <li>Node.js y npm (opcional)</li>
    </ul>

    <h3>Crear el proyecto</h3>
@verbatim
<pre><code>composer create-project laravel/laravel api-pokemon
cd api-pokemon
php artisan key:generate
php artisan serve</code></pre>
@endverbatim
    <p>Tu aplicación estará disponible en <code>http://127.0.0.1:8000</code> 🚀</p>

    <h3>Archivo <code>.env</code></h3>
@verbatim
<pre><code>APP_NAME=PokemonAPI
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost</code></pre>
@endverbatim

    <h3>Rutas de API (<code>routes/api.php</code>)</h3>
@verbatim
<pre><code>use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PokemonController;

Route::get('/pokemon/{nombre}', [PokemonController::class, 'show']);</code></pre>
@endverbatim
</div>

{{-- 7. EJEMPLOS PRÁCTICOS --}}
<div class="u-card">
    <h2>7️⃣ 🧪 Ejemplos prácticos con PokéAPI</h2>

    <h3>Ejemplo 1: Obtener un Pokémon</h3>
@verbatim
<pre><code>GET https://pokeapi.co/api/v2/pokemon/ditto

{
  "name": "ditto",
  "id": 132,
  "height": 3,
  "weight": 40,
  "types": [ { "type": { "name": "normal" } } ]
}</code></pre>
@endverbatim

    <h3>Ejemplo 2: Listar con paginación</h3>
@verbatim
<pre><code>GET https://pokeapi.co/api/v2/pokemon?limit=5&offset=0

{
  "count": 1302,
  "next": "https://pokeapi.co/api/v2/pokemon?limit=5&offset=5",
  "previous": null,
  "results": [
    { "name": "bulbasaur", "url": "https://pokeapi.co/api/v2/pokemon/1/" },
    { "name": "ivysaur",   "url": "https://pokeapi.co/api/v2/pokemon/2/" }
  ]
}</code></pre>
@endverbatim

    <h3>Ejemplo 3: Consultar por tipo</h3>
@verbatim
<pre><code>GET https://pokeapi.co/api/v2/type/fire</code></pre>
@endverbatim

    <h3>Ejemplo 4: Consumir PokéAPI desde Laravel</h3>
    <p>Crea el controlador:</p>
@verbatim
<pre><code>php artisan make:controller PokemonController</code></pre>
@endverbatim
    <p>En <code>app/Http/Controllers/PokemonController.php</code>:</p>
@verbatim
<pre><code>&lt;?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Response;

class PokemonController extends Controller
{
    public function show(string $name)
    {
        $response = Http::get("https://pokeapi.co/api/v2/pokemon/{$name}");

        if ($response->notFound()) {
            return response()->json(
                ['message' => "Pokémon '{$name}' no encontrado"],
                Response::HTTP_NOT_FOUND
            );
        }

        return response()->json($response->json(), Response::HTTP_OK);
    }
}</code></pre>
@endverbatim
    <p>Pruébalo en: <code>http://127.0.0.1:8000/api/pokemon/ditto</code></p>

    <div class="u-tip">🎉 ¡Acabas de crear tu primera ruta en Laravel que consume una API externa!</div>
</div>

{{-- 8. RESUMEN --}}
<div class="u-card">
    <h2>📝 Resumen</h2>
    <table class="u-table">
        <thead><tr><th>Concepto</th><th>Lo que debes recordar</th></tr></thead>
        <tbody>
            <tr><td>API</td><td>Puente de comunicación entre aplicaciones</td></tr>
            <tr><td>REST</td><td>Estilo de arquitectura basado en recursos y HTTP</td></tr>
            <tr><td>GET</td><td>Leer datos</td></tr>
            <tr><td>POST</td><td>Crear datos</td></tr>
            <tr><td>PUT / PATCH</td><td>Actualizar datos</td></tr>
            <tr><td>DELETE</td><td>Eliminar datos</td></tr>
            <tr><td>200 / 404 / 500</td><td>Todo bien ✅ / No encontrado ❌ / Error del servidor 💥</td></tr>
            <tr><td>PokéAPI</td><td>API pública REST de Pokémon, ideal para practicar</td></tr>
        </tbody>
    </table>

    <h3>📚 Recursos útiles</h3>
    <ul>
        <li>🌐 <a href="https://pokeapi.co/" target="_blank" style="color:#c084fc">pokeapi.co</a></li>
        <li>📖 <a href="https://pokeapi.co/docs/v2" target="_blank" style="color:#c084fc">Documentación de PokéAPI</a></li>
        <li>🐘 <a href="https://laravel.com/docs/http-client" target="_blank" style="color:#c084fc">Laravel HTTP Client</a></li>
    </ul>
</div>

@endsection

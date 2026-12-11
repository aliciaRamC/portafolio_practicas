{{-- resources/views/unidades/api-6-7.blade.php (se muestra en /modulo/api/6-7) --}}
@extends('layouts.app')

@section('title', 'Calidad API: Pruebas y Documentación')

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
    .b-patch { background:#7c3aed; color:#fff; } .b-del { background:#dc2626; color:#fff; }
    .u-grid2 { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:1rem; }
    .u-mini { background:#1f1a2e; border-radius:16px; padding:1rem 1.25rem; }
    .u-mini strong { color:#d8b4fe; }
    .u-check { list-style:none; padding-left:0; }
    .u-check li { padding:.25rem 0; }
    @media print { .no-print { display:none !important; } .u-card { break-inside:avoid; } }
</style>

{{-- ENCABEZADO --}}
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h1 class="u-title">🔵 Módulos 6 y 7 — Calidad API: Pruebas y Documentación</h1>
        <p class="u-sub text-muted">Postman e Insomnia · Escenarios de prueba · Swagger/OpenAPI · Buenas prácticas · Producción · PokéAPI</p>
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
    <div class="u-ok">✅ ¡Curso completado con éxito! ✅</div>
</div>

{{-- TEMARIO --}}
<div class="u-card">
    <h2 style="font-size:1.2rem">📋 Temario de los módulos</h2>
    <div class="u-temario">
        <div><span class="num">1</span>Postman e Insomnia</div>
        <div><span class="num">2</span>Casos y escenarios de prueba</div>
        <div><span class="num">3</span>Swagger / OpenAPI</div>
        <div><span class="num">4</span>Buenas prácticas de diseño</div>
        <div><span class="num">5</span>Despliegue y checklist</div>
        <div><span class="num">6</span>Proyecto final</div>
    </div>
    <div class="u-tip">
        🎯 <strong>Escenario:</strong> probamos, documentamos y publicamos la <strong>Pokédex API</strong> que construiste en los módulos anteriores
        (rutas <code>/api/v1/pokemones</code>, autenticación con Sanctum, políticas y filtros).
    </div>
</div>

{{-- 6.1 HERRAMIENTAS --}}
<div class="u-card">
    <h2>1️⃣ Herramientas de prueba: Postman e Insomnia</h2>
    <p class="u-sub">Construir el endpoint es solo el 50% del trabajo</p>
    <p>Debes comprobar que funciona, que maneja los errores y que es consistente. Estas herramientas te permiten enviar peticiones, inspeccionar respuestas (código, cuerpo, tiempo), probar escenarios de éxito y de error, organizar todo en <strong>colecciones</strong> y compartirlo con tu equipo.</p>

    <h3>🧪 Primera práctica: sin servidor propio</h3>
    <p>PokéAPI es pública, así que sirve para aprender la herramienta antes de probar tu API:</p>
<pre><code>GET  https://pokeapi.co/api/v2/pokemon/ditto            →  200 OK
GET  https://pokeapi.co/api/v2/pokemon/pikachu-falso    →  404 Not Found
GET  https://pokeapi.co/api/v2/pokemon?limit=5&amp;offset=0  →  200 con "results" y "next"</code></pre>
    <ol>
        <li>Elige el método <strong>GET</strong>.</li>
        <li>Pega la URL y pulsa <strong>Send</strong>.</li>
        <li>Revisa el código de estado, el tiempo de respuesta y el JSON.</li>
    </ol>

    <h3>Postman: interfaz principal</h3>
    <table class="u-table">
        <thead><tr><th>Elemento</th><th>Propósito</th></tr></thead>
        <tbody>
            <tr><td><strong>Colecciones</strong></td><td>Carpetas para organizar las peticiones por proyecto o módulo</td></tr>
            <tr><td><strong>Entornos</strong></td><td>Variables para cambiar entre desarrollo, pruebas y producción</td></tr>
            <tr><td><strong>Petición</strong></td><td>Método, URL, cabeceras, cuerpo y autenticación</td></tr>
            <tr><td><strong>Respuesta</strong></td><td>Código, cuerpo JSON, cabeceras y tiempo</td></tr>
            <tr><td><strong>Tests</strong></td><td>Scripts en JavaScript que validan la respuesta automáticamente</td></tr>
        </tbody>
    </table>
    <p>Descarga: <a href="https://www.postman.com/downloads/" target="_blank" style="color:#c084fc">postman.com/downloads</a></p>

    <h3>Componentes de una petición</h3>
    <table class="u-table">
        <thead><tr><th>Cabecera</th><th>Valor</th><th>Propósito</th></tr></thead>
        <tbody>
            <tr><td><code>Accept</code></td><td><code>application/json</code></td><td>Esperamos una respuesta JSON (así los errores 404 y 422 también llegan en JSON)</td></tr>
            <tr><td><code>Content-Type</code></td><td><code>application/json</code></td><td>Enviamos JSON en el cuerpo</td></tr>
            <tr><td><code>Authorization</code></td><td><code>Bearer {{token}}</code></td><td>Token de Sanctum</td></tr>
        </tbody>
    </table>

    <p><strong>Cuerpo</strong> (para POST, PUT y PATCH): selecciona <em>Body → raw → JSON</em>.</p>
<pre><code>POST {{base_url}}/pokemones

{
    "pokeapi_id": 25,
    "nombre": "pikachu",
    "altura": 0.4,
    "peso": 6.0,
    "experiencia_base": 112,
    "tipos": [13]
}</code></pre>

    <p><strong>Autenticación:</strong> pestaña <em>Authorization → Type: Bearer Token</em> y en el campo escribe <code>{{token}}</code> (el token solo, sin la palabra "Bearer").</p>

    <h3>🌍 Entornos y variables</h3>
    <p>Define los valores una vez y úsalos en todas las peticiones: <code>{{base_url}}/pokemones</code>.</p>
    <table class="u-table">
        <thead><tr><th>Variable</th><th>Valor de ejemplo</th></tr></thead>
        <tbody>
            <tr><td><code>base_url</code></td><td><code>http://127.0.0.1:8000/api/v1</code></td></tr>
            <tr><td><code>token</code></td><td>(se llena sola al hacer login)</td></tr>
            <tr><td><code>pokemon_id</code></td><td>(se llena sola al crear un Pokémon)</td></tr>
            <tr><td><code>pokeapi_url</code></td><td><code>https://pokeapi.co/api/v2</code></td></tr>
        </tbody>
    </table>
    <div class="u-tip">⚠️ Nunca subas a un repositorio público un entorno exportado con tokens reales.</div>

    <h3>Insomnia: la alternativa ligera</h3>
    <table class="u-table">
        <thead><tr><th>Característica</th><th>Postman</th><th>Insomnia</th></tr></thead>
        <tbody>
            <tr><td>Curva de aprendizaje</td><td>Más completa, más opciones</td><td>Más sencilla y rápida</td></tr>
            <tr><td>Interfaz</td><td>Rica en funciones</td><td>Limpia y minimalista</td></tr>
            <tr><td>Entornos y variables</td><td>✅ Sí</td><td>✅ Sí</td></tr>
            <tr><td>Scripts de prueba</td><td>✅ JavaScript</td><td>✅ JavaScript</td></tr>
            <tr><td>Colaboración en equipo</td><td>✅ Avanzada</td><td>✅ Básica</td></tr>
            <tr><td>Código abierto</td><td>❌ No</td><td>✅ Sí (el núcleo)</td></tr>
        </tbody>
    </table>
    <p><strong>Flujo en Insomnia:</strong> crea un proyecto "Pokédex API" → una colección → una petición <code>GET {{ _.base_url }}/pokemones</code> → define variables en <em>Manage Environments</em>.</p>

    <h3>Importar y exportar</h3>
    <ul>
        <li><strong>Exportar de Postman:</strong> <code>Colección → ⋯ → Export → Collection v2.1</code></li>
        <li><strong>Importar en Insomnia:</strong> <code>Create → Import → seleccionar el archivo JSON</code></li>
        <li>Ambas herramientas también importan un archivo OpenAPI/Swagger: así tu documentación (tema 3) se convierte en una colección lista para usar.</li>
    </ul>
</div>

{{-- 6.2 PRUEBAS --}}
<div class="u-card">
    <h2>2️⃣ Pruebas de endpoints: casos y escenarios</h2>
    <p class="u-sub">No pruebes solo que "funciona": prueba que funciona bien en todos los escenarios</p>

    <table class="u-table">
        <thead><tr><th>Tipo</th><th>Qué verificamos</th></tr></thead>
        <tbody>
            <tr><td><strong>Positivas</strong></td><td>La operación exitosa devuelve los datos y el código correctos</td></tr>
            <tr><td><strong>Negativas</strong></td><td>Datos inválidos o faltantes → error esperado</td></tr>
            <tr><td><strong>Autenticación</strong></td><td>Sin token o token inválido → 401</td></tr>
            <tr><td><strong>Autorización</strong></td><td>Sin permiso → 403 (solo el dueño modifica)</td></tr>
            <tr><td><strong>Existencia</strong></td><td>Recurso que no existe → 404</td></tr>
            <tr><td><strong>Validación</strong></td><td>Cada campo con reglas devuelve un mensaje claro</td></tr>
        </tbody>
    </table>

    <h3>📘 POST /api/v1/pokemones — Crear</h3>
    <table class="u-table">
        <thead><tr><th>#</th><th>Escenario</th><th>Datos de entrada</th><th>Código</th></tr></thead>
        <tbody>
            <tr><td>1</td><td>✅ Creación exitosa</td><td>Pikachu con todos los campos</td><td>201</td></tr>
            <tr><td>2</td><td>❌ Falta el nombre</td><td>Sin <code>nombre</code></td><td>422</td></tr>
            <tr><td>3</td><td>❌ Peso negativo</td><td><code>"peso": -5</code></td><td>422</td></tr>
            <tr><td>4</td><td>❌ Pokémon duplicado</td><td><code>pokeapi_id</code> ya registrado</td><td>422</td></tr>
            <tr><td>5</td><td>❌ No existe en PokéAPI</td><td><code>"nombre": "pikachu-falso"</code></td><td>422</td></tr>
            <tr><td>6</td><td>❌ Sin token</td><td>Sin cabecera Authorization</td><td>401</td></tr>
            <tr><td>7</td><td>⚠️ Campos opcionales</td><td>Sin <code>imagen</code> ni <code>tipos</code></td><td>201</td></tr>
        </tbody>
    </table>

    <h3>📘 GET /api/v1/pokemones — Listar</h3>
    <table class="u-table">
        <thead><tr><th>#</th><th>Escenario</th><th>URL</th><th>Código</th><th>Verificar</th></tr></thead>
        <tbody>
            <tr><td>1</td><td>✅ Listado básico</td><td><code>/pokemones</code></td><td>200</td><td><code>data</code>, <code>links</code> y <code>meta</code></td></tr>
            <tr><td>2</td><td>✅ Búsqueda</td><td><code>/pokemones?buscar=char</code></td><td>200</td><td>Solo nombres con "char"</td></tr>
            <tr><td>3</td><td>✅ Filtro por tipo</td><td><code>/pokemones?tipo=fire</code></td><td>200</td><td>Todos incluyen el tipo fire</td></tr>
            <tr><td>4</td><td>✅ Orden</td><td><code>/pokemones?orden=peso&amp;direccion=asc</code></td><td>200</td><td>Pesos de menor a mayor</td></tr>
            <tr><td>5</td><td>❌ Orden inválido</td><td><code>/pokemones?orden=campo_falso</code></td><td>422</td><td>Error de validación</td></tr>
            <tr><td>6</td><td>❌ Sin token</td><td><code>/pokemones</code></td><td>401</td><td>No autenticado</td></tr>
        </tbody>
    </table>

    <h3>📘 GET, PATCH y DELETE — /api/v1/pokemones/{id}</h3>
    <table class="u-table">
        <thead><tr><th>Método</th><th>Escenario</th><th>Condición</th><th>Código</th></tr></thead>
        <tbody>
            <tr><td><span class="u-badge b-get">GET</span></td><td>✅ Existe</td><td><code>/pokemones/1</code></td><td>200</td></tr>
            <tr><td><span class="u-badge b-get">GET</span></td><td>❌ No existe</td><td><code>/pokemones/99999</code></td><td>404</td></tr>
            <tr><td><span class="u-badge b-patch">PATCH</span></td><td>✅ Dueño, un solo campo</td><td><code>{"capturado": true}</code></td><td>200</td></tr>
            <tr><td><span class="u-badge b-patch">PATCH</span></td><td>❌ Otro entrenador</td><td>Token de otro usuario</td><td>403</td></tr>
            <tr><td><span class="u-badge b-patch">PATCH</span></td><td>❌ Datos inválidos</td><td><code>{"peso": -1}</code></td><td>422</td></tr>
            <tr><td><span class="u-badge b-del">DELETE</span></td><td>✅ Dueño</td><td>Su propio Pokémon</td><td>204</td></tr>
            <tr><td><span class="u-badge b-del">DELETE</span></td><td>❌ Otro entrenador</td><td>Token de otro usuario</td><td>403</td></tr>
            <tr><td>Todos</td><td>❌ Sin token</td><td>Sin Authorization</td><td>401</td></tr>
        </tbody>
    </table>

    <h3>📘 Autenticación</h3>
    <table class="u-table">
        <thead><tr><th>#</th><th>Escenario</th><th>Datos</th><th>Código</th></tr></thead>
        <tbody>
            <tr><td>1</td><td>✅ Registro exitoso</td><td>Nombre, email único, contraseña y confirmación</td><td>201</td></tr>
            <tr><td>2</td><td>❌ Email duplicado</td><td>Email ya registrado</td><td>422</td></tr>
            <tr><td>3</td><td>✅ Login correcto</td><td>Email y contraseña válidos</td><td>200 (token)</td></tr>
            <tr><td>4</td><td>❌ Contraseña incorrecta</td><td>Email válido, clave errónea</td><td>422</td></tr>
            <tr><td>5</td><td>✅ Logout</td><td>Token válido</td><td>200</td></tr>
            <tr><td>6</td><td>❌ Token ya revocado</td><td><code>GET /me</code> tras el logout</td><td>401</td></tr>
        </tbody>
    </table>
    <div class="u-tip">💡 Con el <code>AuthController</code> del Módulo 4, un login fallido responde <strong>422</strong> (<code>ValidationException</code>). Si prefieres 401, cambia la respuesta; lo importante es que tus pruebas coincidan con lo que tu API realmente hace.</div>

    <h3>Scripts de prueba automática en Postman</h3>
    <p>En la pestaña <strong>Tests</strong> escribe JavaScript que se ejecuta después de cada petición.</p>
<pre><code>// 1. Código de estado
pm.test('La petición fue exitosa', () => {
    pm.response.to.have.status(200);
});

// 2. La respuesta es JSON
pm.test('La respuesta es JSON', () => {
    pm.response.to.be.json;
});

// 3. Tiempo de respuesta
pm.test('Responde en menos de 500 ms', () => {
    pm.expect(pm.response.responseTime).to.be.below(500);
});</code></pre>

    <p><strong>Login: guardar el token automáticamente</strong></p>
<pre><code>pm.test('✅ Login exitoso y token recibido', () => {
    pm.response.to.have.status(200);
    const res = pm.response.json();
    pm.expect(res.token).to.be.a('string').and.not.empty;

    pm.environment.set('token', res.token);   // lo usarán todas las demás peticiones
});</code></pre>

    <p><strong>Crear Pokémon: validar estructura y guardar el id</strong></p>
<pre><code>pm.test('✅ 201 Created', () => pm.response.to.have.status(201));

pm.test('✅ Estructura correcta', () => {
    const res = pm.response.json();
    pm.expect(res).to.have.property('data');
    pm.expect(res.data).to.include.keys('id', 'nombre', 'pokeapi_id', 'tipos');
    pm.expect(res.data.nombre).to.eql('Pikachu');
});

pm.test('💾 Guardar el id', () => {
    pm.environment.set('pokemon_id', pm.response.json().data.id);
});</code></pre>

    <p><strong>Errores esperados</strong></p>
<pre><code>// GET /pokemones/99999
pm.test('❌ 404 para un Pokémon inexistente', () => {
    pm.response.to.have.status(404);
    const res = pm.response.json();
    pm.expect(res.exito).to.be.false;
    pm.expect(res.mensaje).to.be.a('string').and.not.empty;
});

// POST /pokemones con datos inválidos
pm.test('❌ 422 con errores por campo', () => {
    pm.response.to.have.status(422);
    pm.expect(pm.response.json().errors).to.have.property('nombre');
});

// Petición sin token
pm.test('❌ 401 sin autenticación', () => pm.response.to.have.status(401));</code></pre>

    <p><strong>Comparar con PokéAPI</strong> (prueba de contrato contra la API pública):</p>
<pre><code>// GET https://pokeapi.co/api/v2/pokemon/ditto
pm.test('PokéAPI devuelve a Ditto', () => {
    const res = pm.response.json();
    pm.expect(res.id).to.eql(132);
    pm.expect(res.name).to.eql('ditto');
    pm.expect(res.types[0].type.name).to.eql('normal');
});</code></pre>

    <p><strong>Ejecutar todo:</strong> <code>Colección → ⋯ → Run collection → elegir entorno → Run</code> (en Insomnia: <em>Collection → Run</em>). El orden importa: registro → login → crear → leer → actualizar → eliminar → logout.</p>

    <table class="u-table">
        <thead><tr><th>✅ Haz</th><th>❌ Evita</th></tr></thead>
        <tbody>
            <tr><td>Probar cada endpoint con todos los escenarios</td><td>Probar solo el camino feliz</td></tr>
            <tr><td>Verificar siempre el código esperado</td><td>Asumir que 200 siempre es correcto</td></tr>
            <tr><td>Validar la estructura y los tipos de datos</td><td>Mirar solo que "no dé error"</td></tr>
            <tr><td>Usar variables de entorno</td><td>Escribir URLs y tokens fijos</td></tr>
            <tr><td>Automatizar con scripts</td><td>Probar a mano cada vez</td></tr>
            <tr><td>Medir el tiempo de respuesta (&lt; 500 ms)</td><td>Ignorar el rendimiento</td></tr>
        </tbody>
    </table>
</div>

{{-- 6.3 SWAGGER --}}
<div class="u-card">
    <h2>3️⃣ Documentación con Swagger / OpenAPI y L5-Swagger</h2>
    <p><strong>OpenAPI</strong> es un estándar abierto para describir APIs REST, entendible por personas y por máquinas. <strong>Swagger</strong> es el conjunto de herramientas que lo implementa (editor, interfaz visual, generadores). PokéAPI también publica su especificación OpenAPI.</p>

    <div class="u-grid2">
        <div class="u-mini"><strong>👥 Para el equipo</strong><br>Todos saben qué endpoints existen y cómo usarlos.</div>
        <div class="u-mini"><strong>🚀 Para nuevos desarrolladores</strong><br>Se integran más rápido: la documentación es la fuente de verdad.</div>
        <div class="u-mini"><strong>▶️ "Try it out"</strong><br>Pruebas los endpoints desde la propia documentación.</div>
        <div class="u-mini"><strong>⚙️ Clientes automáticos</strong><br>Genera código cliente en varios lenguajes.</div>
    </div>

    <p class="mt-3"><strong>L5-Swagger</strong> es el paquete de Laravel que genera la documentación leyendo anotaciones en tu código.</p>

    <h3>Instalación</h3>
<pre><code>composer require darkaonline/l5-swagger
php artisan vendor:publish --provider="L5Swagger\L5SwaggerServiceProvider"</code></pre>

<pre><code># .env  (solo en desarrollo)
L5_SWAGGER_GENERATE_ALWAYS=true
L5_SWAGGER_CONST_HOST=http://127.0.0.1:8000/api</code></pre>

<pre><code>php artisan l5-swagger:generate</code></pre>
    <p>Abre la documentación en <code>http://127.0.0.1:8000/api/documentation</code>. El archivo generado queda en <code>storage/api-docs/</code>.</p>
    <div class="u-tip">⚠️ <code>L5_SWAGGER_GENERATE_ALWAYS=true</code> regenera la documentación en cada visita: úsalo solo en desarrollo. En producción ejecuta <code>php artisan l5-swagger:generate</code> durante el despliegue.</div>

    <h3>Información general y seguridad (se define una sola vez)</h3>
    <p>Colócala en el controlador base, <code>app/Http/Controllers/Controller.php</code>:</p>
<pre><code>/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Pokédex API",
 *     description="API RESTful de Pokémon con autenticación, filtros y versionamiento"
 * )
 *
 * @OA\Server(url=L5_SWAGGER_CONST_HOST, description="Servidor de desarrollo")
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     description="Token de Laravel Sanctum (pégalo sin la palabra Bearer)"
 * )
 */
abstract class Controller
{
}</code></pre>

    <h3>Schema: la estructura de un Pokémon</h3>
<pre><code>/**
 * @OA\Schema(
 *     schema="Pokemon",
 *     required={"pokeapi_id", "nombre", "altura", "peso"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="pokeapi_id", type="integer", example=25),
 *     @OA\Property(property="nombre", type="string", example="Pikachu"),
 *     @OA\Property(property="altura_m", type="number", format="float", example=0.4),
 *     @OA\Property(property="peso_kg", type="number", format="float", example=6.0),
 *     @OA\Property(property="imagen", type="string", nullable=true, example="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png"),
 *     @OA\Property(property="capturado", type="boolean", example=true),
 *     @OA\Property(property="tipos", type="array", @OA\Items(type="object",
 *         @OA\Property(property="id", type="integer", example=13),
 *         @OA\Property(property="nombre", type="string", example="electric")
 *     ))
 * )
 */
class Pokemon extends Model { }</code></pre>

    <h3>GET — Listar Pokémon</h3>
<pre><code>/**
 * @OA\Get(
 *     path="/v1/pokemones",
 *     summary="Listar Pokémon",
 *     description="Lista paginada con búsqueda y filtros",
 *     tags={"Pokémon"},
 *     security={{"bearerAuth": {}}},
 *
 *     @OA\Parameter(name="buscar", in="query", description="Texto contenido en el nombre",
 *         @OA\Schema(type="string", example="char")),
 *     @OA\Parameter(name="tipo", in="query", description="Nombre del tipo",
 *         @OA\Schema(type="string", example="fire")),
 *     @OA\Parameter(name="por_pagina", in="query", description="Elementos por página (5 a 50)",
 *         @OA\Schema(type="integer", example=10)),
 *
 *     @OA\Response(response=200, description="Lista obtenida correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Pokemon")),
 *             @OA\Property(property="links", type="object"),
 *             @OA\Property(property="meta", type="object")
 *         )
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=422, description="Parámetros inválidos")
 * )
 */
public function index(IndexPokemonRequest $request) { }</code></pre>

    <h3>POST — Crear Pokémon</h3>
<pre><code>/**
 * @OA\Post(
 *     path="/v1/pokemones",
 *     summary="Registrar un Pokémon",
 *     description="Crea un Pokémon asociado al entrenador autenticado",
 *     tags={"Pokémon"},
 *     security={{"bearerAuth": {}}},
 *
 *     @OA\RequestBody(required=true,
 *         @OA\JsonContent(
 *             required={"pokeapi_id", "nombre", "altura", "peso"},
 *             @OA\Property(property="pokeapi_id", type="integer", example=25),
 *             @OA\Property(property="nombre", type="string", maxLength=50, example="pikachu"),
 *             @OA\Property(property="altura", type="number", example=0.4),
 *             @OA\Property(property="peso", type="number", example=6.0),
 *             @OA\Property(property="tipos", type="array", @OA\Items(type="integer", example=13))
 *         )
 *     ),
 *
 *     @OA\Response(response=201, description="Pokémon creado",
 *         @OA\JsonContent(@OA\Property(property="data", ref="#/components/schemas/Pokemon"))),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=422, description="Datos inválidos")
 * )
 */
public function store(StorePokemonRequest $request) { }</code></pre>

    <h3>GET, PATCH y DELETE — un Pokémon</h3>
<pre><code>/**
 * @OA\Get(
 *     path="/v1/pokemones/{id}",
 *     summary="Ver un Pokémon",
 *     tags={"Pokémon"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=200, description="Pokémon encontrado",
 *         @OA\JsonContent(@OA\Property(property="data", ref="#/components/schemas/Pokemon"))),
 *     @OA\Response(response=404, description="Pokémon no encontrado"),
 *     @OA\Response(response=401, description="No autenticado")
 * )
 */
public function show(Pokemon $pokemon) { }

/**
 * @OA\Patch(
 *     path="/v1/pokemones/{id}",
 *     summary="Actualizar un Pokémon",
 *     description="Solo el entrenador dueño puede hacerlo",
 *     tags={"Pokémon"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\RequestBody(@OA\JsonContent(
 *         @OA\Property(property="capturado", type="boolean", example=true),
 *         @OA\Property(property="peso", type="number", example=6.5)
 *     )),
 *     @OA\Response(response=200, description="Pokémon actualizado"),
 *     @OA\Response(response=403, description="No eres el dueño de este Pokémon"),
 *     @OA\Response(response=404, description="Pokémon no encontrado"),
 *     @OA\Response(response=422, description="Datos inválidos")
 * )
 */
public function update(UpdatePokemonRequest $request, Pokemon $pokemon) { }

/**
 * @OA\Delete(
 *     path="/v1/pokemones/{id}",
 *     summary="Liberar (eliminar) un Pokémon",
 *     tags={"Pokémon"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=204, description="Pokémon eliminado"),
 *     @OA\Response(response=403, description="Sin permiso"),
 *     @OA\Response(response=404, description="Pokémon no encontrado")
 * )
 */
public function destroy(Pokemon $pokemon) { }</code></pre>

    <h3>Autenticación — Login</h3>
<pre><code>/**
 * @OA\Post(
 *     path="/login",
 *     summary="Iniciar sesión y obtener token",
 *     tags={"Autenticación"},
 *     @OA\RequestBody(required=true, @OA\JsonContent(
 *         required={"email", "password", "nombre_dispositivo"},
 *         @OA\Property(property="email", type="string", format="email", example="ash@pokedex.test"),
 *         @OA\Property(property="password", type="string", example="********"),
 *         @OA\Property(property="nombre_dispositivo", type="string", example="Mi teléfono")
 *     )),
 *     @OA\Response(response=200, description="Inicio de sesión exitoso",
 *         @OA\JsonContent(
 *             @OA\Property(property="exito", type="boolean", example=true),
 *             @OA\Property(property="token", type="string", example="1|abcdefghijklmnop..."),
 *             @OA\Property(property="tipo_token", type="string", example="Bearer")
 *         )
 *     ),
 *     @OA\Response(response=422, description="Credenciales incorrectas")
 * )
 */
public function login(Request $request) { }</code></pre>

    <div class="u-tip">
        💡 <strong>Atributos de PHP 8:</strong> las versiones recientes de L5-Swagger también aceptan atributos en lugar de comentarios, por ejemplo
        <code>#[OA\Get(path: '/v1/pokemones', summary: 'Listar Pokémon', tags: ['Pokémon'])]</code>. Usa el estilo que prefieras, pero no mezcles ambos en el mismo proyecto.
    </div>

    <h3>Qué verás en la interfaz</h3>
    <ul>
        <li>📋 Endpoints agrupados por etiquetas (<em>Autenticación</em>, <em>Pokémon</em>).</li>
        <li>🔹 Método HTTP, URL, descripción, parámetros y cuerpo de la petición.</li>
        <li>📊 Ejemplos de respuesta por código de estado.</li>
        <li>🔐 Botón <strong>Authorize</strong>: pega tu token una vez y se usa en todas las rutas protegidas.</li>
        <li>▶️ Botón <strong>Try it out</strong>: ejecuta el endpoint desde la documentación.</li>
    </ul>
    <p>Cada vez que cambies las anotaciones, regenera con <code>php artisan l5-swagger:generate</code>.</p>
</div>

{{-- 6.4 BUENAS PRACTICAS --}}
<div class="u-card">
    <h2>4️⃣ Buenas prácticas en el diseño de APIs</h2>
    <p>Una API bien diseñada es intuitiva, predecible y consistente. PokéAPI es un buen ejemplo a imitar: recursos en plural, URLs predecibles, paginación con <code>next</code> y <code>previous</code> y códigos HTTP correctos.</p>

    <h3>Nombres de recursos</h3>
    <ul>
        <li>Usa <strong>sustantivos en plural</strong>, no verbos.</li>
        <li>✅ <code>/api/pokemones</code> &nbsp; ❌ <code>/api/getPokemones</code></li>
        <li>✅ <code>/api/entrenadores/1/pokemones</code> &nbsp; ❌ <code>/api/obtenerPokemonesDeEntrenador?id=1</code></li>
        <li>Campos JSON en <strong>snake_case</strong>: <code>experiencia_base</code>, no <code>experienciaBase</code>.</li>
    </ul>

    <table class="u-table">
        <thead><tr><th>Método</th><th>Acción</th><th>Ejemplo</th></tr></thead>
        <tbody>
            <tr><td><strong>GET</strong></td><td>Leer</td><td><code>/pokemones</code> lista; <code>/pokemones/25</code> uno</td></tr>
            <tr><td><strong>POST</strong></td><td>Crear</td><td><code>/pokemones</code></td></tr>
            <tr><td><strong>PUT</strong></td><td>Reemplazar completo</td><td><code>/pokemones/25</code></td></tr>
            <tr><td><strong>PATCH</strong></td><td>Actualizar parcial</td><td><code>/pokemones/25</code> con un solo campo</td></tr>
            <tr><td><strong>DELETE</strong></td><td>Eliminar</td><td><code>/pokemones/25</code></td></tr>
        </tbody>
    </table>

    <table class="u-table">
        <thead><tr><th>Código</th><th>Uso</th></tr></thead>
        <tbody>
            <tr><td><strong>200</strong> OK</td><td>GET, PUT o PATCH exitoso</td></tr>
            <tr><td><strong>201</strong> Created</td><td>Recurso creado con POST</td></tr>
            <tr><td><strong>204</strong> No Content</td><td>Eliminación exitosa (sin cuerpo)</td></tr>
            <tr><td><strong>400</strong> Bad Request</td><td>Petición mal formada</td></tr>
            <tr><td><strong>401</strong> Unauthorized</td><td>Falta el token o es inválido</td></tr>
            <tr><td><strong>403</strong> Forbidden</td><td>Autenticado, pero sin permiso</td></tr>
            <tr><td><strong>404</strong> Not Found</td><td>El recurso no existe</td></tr>
            <tr><td><strong>422</strong> Unprocessable Entity</td><td>Falló la validación</td></tr>
            <tr><td><strong>429</strong> Too Many Requests</td><td>Límite de peticiones superado</td></tr>
            <tr><td><strong>500</strong> Server Error</td><td>Error del servidor</td></tr>
        </tbody>
    </table>
    <div class="u-tip">❌ <strong>Nunca devuelvas 200 para un error.</strong> Si algo falla, el código debe reflejarlo.</div>

    <h3>Consistencia en las respuestas</h3>
    <p>Toda tu API debe usar siempre la misma estructura. La que construimos en los módulos anteriores es:</p>
<pre><code>// ✅ Éxito (Recursos de Laravel)
{ "data": { "id": 1, "nombre": "Pikachu" } }

// ✅ Lista paginada
{ "data": [ ], "links": { "next": "..." }, "meta": { "current_page": 1, "total": 20 } }

// ❌ Error (manejador de excepciones)
{
    "exito": false,
    "mensaje": "El recurso solicitado no existe.",
    "error": "Recurso no encontrado"
}

// ❌ Validación (automático)
{ "message": "The nombre field is required.", "errors": { "nombre": ["The nombre field is required."] } }</code></pre>
    <p>Puedes elegir otra estructura (por ejemplo con <code>exito</code>, <code>mensaje</code> y <code>datos</code> en todas las respuestas), pero <strong>elige una y úsala en todos los endpoints</strong>.</p>

    <h3>Seguridad adicional</h3>
    <table class="u-table">
        <thead><tr><th>Riesgo</th><th>Medida de protección</th></tr></thead>
        <tbody>
            <tr><td>Datos externos no confiables</td><td>Valida todo: cuerpo, parámetros de la URL y cabeceras (Form Request)</td></tr>
            <tr><td>Inyección SQL</td><td>Usa Eloquent o consultas con parámetros enlazados; lista blanca en <code>orden</code></td></tr>
            <tr><td>Exposición de datos sensibles</td><td>Usa Recursos para elegir los campos y <code>$hidden</code> en el modelo</td></tr>
            <tr><td>Fuerza bruta</td><td>Rate limiting: <code>throttle:5,1</code> en el login</td></tr>
            <tr><td>Manipulación de IDs</td><td>Políticas: verifica que el usuario tenga acceso a <strong>ese</strong> recurso</td></tr>
            <tr><td>Asignación masiva</td><td><code>$fillable</code> y <code>$request->validated()</code>, nunca <code>$request->all()</code></td></tr>
            <tr><td>Detalles internos en errores</td><td><code>APP_DEBUG=false</code> en producción</td></tr>
            <tr><td>Tráfico sin cifrar</td><td>Fuerza HTTPS (servidor web o <code>URL::forceScheme('https')</code>)</td></tr>
        </tbody>
    </table>
    <div class="u-tip">
        ℹ️ <strong>Cabeceras de seguridad:</strong> Laravel no las agrega por sí solo. Configúralas en el servidor web (Nginx/Apache; por ejemplo <code>Strict-Transport-Security</code>
        y <code>X-Content-Type-Options</code>) o con un middleware propio. <code>TrustProxies</code> ya viene activado por defecto y solo hay que ajustarlo si estás detrás de un balanceador.
    </div>

    <h3>Rendimiento y escalabilidad</h3>
    <table class="u-table">
        <thead><tr><th>✅ Haz</th><th>❌ Evita</th></tr></thead>
        <tbody>
            <tr><td>Paginar siempre los listados</td><td><code>all()</code> o <code>get()</code> sin límite</td></tr>
            <tr><td><code>with()</code> para cargar relaciones</td><td>Acceder a relaciones dentro de bucles (N+1)</td></tr>
            <tr><td>Índices en las columnas de búsqueda y filtro (<code>nombre</code>, <code>pokeapi_id</code>)</td><td>Consultas sin índices en tablas grandes</td></tr>
            <tr><td>Guardar en caché lo que casi no cambia (por ejemplo, la lista de tipos)</td><td>Recalcular datos estáticos en cada petición</td></tr>
            <tr><td>Limitar los campos con Recursos</td><td>Devolver todos los campos del modelo</td></tr>
        </tbody>
    </table>

<pre><code>use Illuminate\Support\Facades\Cache;
use App\Models\Tipo;

// Los tipos casi nunca cambian: caché de 1 hora
$tipos = Cache::remember('tipos.todos', 3600, fn () => Tipo::orderBy('nombre')->get());</code></pre>
</div>

{{-- 6.5 DESPLIEGUE --}}
<div class="u-card">
    <h2>5️⃣ Despliegue en producción y checklist final</h2>

    <h3>⚙️ Archivo <code>.env</code>: cambios críticos</h3>
    <table class="u-table">
        <thead><tr><th>Variable</th><th>Desarrollo</th><th>✅ Producción</th></tr></thead>
        <tbody>
            <tr><td><code>APP_ENV</code></td><td><code>local</code></td><td><code>production</code></td></tr>
            <tr><td><code>APP_DEBUG</code></td><td><code>true</code></td><td><code>false</code></td></tr>
            <tr><td><code>APP_URL</code></td><td><code>http://127.0.0.1:8000</code></td><td><code>https://tudominio.com</code></td></tr>
            <tr><td><code>DB_PASSWORD</code></td><td>Simple</td><td>Contraseña fuerte y única</td></tr>
            <tr><td><code>LOG_CHANNEL</code> / <code>LOG_LEVEL</code></td><td><code>stack</code> / <code>debug</code></td><td><code>daily</code> / <code>warning</code></td></tr>
            <tr><td><code>L5_SWAGGER_GENERATE_ALWAYS</code></td><td><code>true</code></td><td><code>false</code></td></tr>
        </tbody>
    </table>
    <div class="u-tip">
        ℹ️ <code>SESSION_SECURE_COOKIE</code> y <code>SANCTUM_STATEFUL_DOMAINS</code> solo importan si tu frontend usa autenticación por <strong>cookies</strong> (SPA).
        Con tokens Bearer, como en esta API, no son necesarias.
    </div>
    <div class="u-tip">⚠️ La clave de aplicación (<code>APP_KEY</code>) se genera <strong>una sola vez</strong>. Si la cambias en producción, se invalidan los datos cifrados y las sesiones existentes.</div>

    <h3>🚀 Optimización y base de datos</h3>
<pre><code># Dependencias sin paquetes de desarrollo
composer install --no-dev --optimize-autoloader

# Migraciones sin confirmación manual
php artisan migrate --force

# Documentación Swagger
php artisan l5-swagger:generate

# Cachea configuración, rutas, vistas y eventos de una sola vez
php artisan optimize

# Si cambias la configuración:
php artisan optimize:clear</code></pre>
    <div class="u-tip">⚠️ <strong>No ejecutes estos comandos de caché en desarrollo:</strong> cada cambio en rutas o configuración exigiría limpiarla.</div>

    <h3>🚦 Límite de peticiones (rate limiting)</h3>
<pre><code>// routes/api.php
Route::middleware('throttle:30,1')->group(function () {          // rutas públicas
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth:sanctum', 'throttle:120,1'])->group(function () {   // 120 por minuto
    Route::apiResource('pokemones', PokemonController::class)
        ->parameters(['pokemones' => 'pokemon']);
});

// Límite personalizado por usuario (AppServiceProvider::boot)
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

RateLimiter::for('pokedex', fn ($request) =>
    Limit::perMinute(100)->by($request->user()?->id ?: $request->ip())
);
// Uso: ->middleware('throttle:pokedex')</code></pre>

    <h3>✅ Checklist final antes de pasar a producción</h3>
    <div class="u-grid2">
        <div class="u-mini">
            <strong>🔐 Seguridad</strong>
            <ul class="u-check mb-0">
                <li>☐ <code>APP_DEBUG=false</code></li>
                <li>☐ Contraseñas fuertes y únicas</li>
                <li>☐ Sanctum configurado</li>
                <li>☐ Políticas en todos los recursos</li>
                <li>☐ Validación en TODOS los endpoints</li>
                <li>☐ Rate limiting activo</li>
                <li>☐ Los errores no exponen detalles</li>
            </ul>
        </div>
        <div class="u-mini">
            <strong>📡 Funcionalidad</strong>
            <ul class="u-check mb-0">
                <li>☐ Códigos HTTP correctos</li>
                <li>☐ Estructura de respuesta uniforme</li>
                <li>☐ Recursos ocultan datos sensibles</li>
                <li>☐ Paginación en los listados</li>
                <li>☐ Filtros con parámetros validados</li>
                <li>☐ Relaciones con <code>with()</code> (sin N+1)</li>
            </ul>
        </div>
        <div class="u-mini">
            <strong>📖 Documentación y pruebas</strong>
            <ul class="u-check mb-0">
                <li>☐ Swagger completo y actualizado</li>
                <li>☐ Colección Postman con todos los escenarios</li>
                <li>☐ Pruebas de éxito, validación, 401 y 403 pasan</li>
                <li>☐ Versiones claras y compatibles</li>
            </ul>
        </div>
        <div class="u-mini">
            <strong>🚀 Despliegue</strong>
            <ul class="u-check mb-0">
                <li>☐ <code>APP_ENV=production</code></li>
                <li>☐ Clave de aplicación generada</li>
                <li>☐ Migraciones ejecutadas</li>
                <li>☐ <code>php artisan optimize</code></li>
                <li>☐ HTTPS activo</li>
                <li>☐ Copias de seguridad programadas</li>
            </ul>
        </div>
    </div>

    <h3>📊 Monitoreo y mantenimiento</h3>
    <table class="u-table">
        <thead><tr><th>Aspecto</th><th>Herramienta / acción</th><th>Umbral recomendado</th></tr></thead>
        <tbody>
            <tr><td>Tiempo de respuesta</td><td>Laravel Telescope o Debugbar (desarrollo); un servicio externo en producción</td><td>&lt; 500 ms de promedio</td></tr>
            <tr><td>Tasa de errores</td><td>Logs de Laravel, Sentry</td><td>Menos del 1 % de las peticiones</td></tr>
            <tr><td>Consultas lentas</td><td>Registro de consultas de la base de datos</td><td>Optimizar o agregar índices</td></tr>
            <tr><td>Disponibilidad de PokéAPI</td><td>Registra los 502/503 de las importaciones</td><td>Reintentos y mensajes claros</td></tr>
            <tr><td>Espacio en disco</td><td>Monitoreo del servidor</td><td>Los logs crecen rápido</td></tr>
        </tbody>
    </table>

<pre><code># Logs diarios, 14 días de historial
LOG_CHANNEL=daily
LOG_DAYS=14

# Modo mantenimiento
php artisan down --retry=60 --refresh=15
php artisan up</code></pre>

    <h3>📋 CHANGELOG.md</h3>
<pre><code>## [v1.1.0] — 2027-01-15
### Agregado
- Filtro por rango de peso en `/api/v1/pokemones`
- Endpoint `POST /api/v1/pokemones/importar/{nombre}` que importa desde PokéAPI

### Corregido
- La validación de `peso` ya rechaza valores negativos
- Menos consultas en el listado (carga de tipos con `with()`)

### Obsoleto
- `/api/v1` quedará retirada el 2027-06-01; migra a `/api/v2`</code></pre>

    <h3>🌐 ¿Dónde desplegar?</h3>
    <table class="u-table">
        <thead><tr><th>Opción</th><th>Dificultad</th><th>Destacado</th></tr></thead>
        <tbody>
            <tr><td><strong>Laravel Cloud / Laravel Forge</strong></td><td>Fácil</td><td>Hechos para Laravel; despliegue casi automático</td></tr>
            <tr><td><strong>Railway / Render</strong></td><td>Intermedio</td><td>Aplicación y base de datos en una sola plataforma</td></tr>
            <tr><td><strong>VPS (DigitalOcean, Hetzner...)</strong></td><td>Intermedio</td><td>Control total del servidor (Nginx, PHP-FPM, MySQL)</td></tr>
            <tr><td><strong>AWS / Google Cloud</strong></td><td>Avanzado</td><td>Escala casi ilimitada, pago por uso</td></tr>
        </tbody>
    </table>
</div>

{{-- 6.6 PROYECTO FINAL --}}
<div class="u-card">
    <h2>6️⃣ Proyecto integrador: Pokédex API completa, documentada y probada</h2>

    <table class="u-table">
        <thead><tr><th>#</th><th>Entregable</th><th>Descripción</th></tr></thead>
        <tbody>
            <tr><td>1</td><td>✅ Código fuente</td><td>Repositorio con control de versiones (Git)</td></tr>
            <tr><td>2</td><td>✅ Colección Postman/Insomnia</td><td>Peticiones organizadas con pruebas automáticas</td></tr>
            <tr><td>3</td><td>✅ Documentación Swagger</td><td>Todos los endpoints documentados en <code>/api/documentation</code></td></tr>
            <tr><td>4</td><td>✅ README</td><td>Instalación, uso y versiones</td></tr>
            <tr><td>5</td><td>✅ CHANGELOG</td><td>Historial de cambios por versión</td></tr>
            <tr><td>6</td><td>✅ Checklist de producción</td><td>Verificación final completada</td></tr>
        </tbody>
    </table>

<pre><code>pokedex-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/{BasePokemonController, V1/, V2/}
│   │   ├── Requests/        # Store/Update/IndexPokemonRequest
│   │   ├── Resources/       # V1/PokemonResource, V2/PokemonResource
│   │   └── Middleware/      # ApiDeprecada
│   ├── Models/              # User, Pokemon, Tipo
│   ├── Policies/            # PokemonPolicy
│   └── Exceptions/          # EquipoCompletoException
├── routes/api.php           # Rutas versionadas
├── storage/api-docs/        # JSON generado por Swagger
├── tests/Feature/           # Pruebas automatizadas con PHPUnit
├── postman/
│   ├── PokedexAPI.postman_collection.json
│   └── PokedexAPI.postman_environment.json
├── README.md
├── CHANGELOG.md
└── .env.example</code></pre>

    <h3>📝 README.md sugerido</h3>
<pre><code># ⚡ Pokédex API

API RESTful hecha con Laravel: autenticación con Sanctum, filtros, paginación,
versionamiento y datos importados desde https://pokeapi.co

## 🚀 Instalación
git clone https://github.com/tuusuario/pokedex-api.git
cd pokedex-api
composer install
cp .env.example .env
php artisan key:generate
# Configura la base de datos en .env
php artisan migrate
php artisan db:seed --class=TipoSeeder
php artisan db:seed --class=PokemonSeeder
php artisan l5-swagger:generate
php artisan serve

## 🔗 Versiones
| Versión | Base URL | Estado |
|---|---|---|
| v1 | /api/v1 | Obsoleta (retiro: 2027-06-01) |
| v2 | /api/v2 | Activa |

## 📖 Documentación
- Swagger UI: /api/documentation
- Colección Postman: postman/PokedexAPI.postman_collection.json

## 🔐 Autenticación
POST /api/login → { "token": "1|abc..." }
Cabecera: Authorization: Bearer &lt;token&gt;

## 📌 Endpoints principales
| Método | Ruta | Descripción | Auth |
|---|---|---|---|
| POST | /register | Registro | No |
| POST | /login | Iniciar sesión | No |
| POST | /logout | Cerrar sesión | Sí |
| GET | /pokemones | Listar con filtros | Sí |
| POST | /pokemones | Registrar Pokémon | Sí |
| GET | /pokemones/{id} | Ver detalle | Sí |
| PATCH | /pokemones/{id} | Actualizar | Solo el dueño |
| DELETE | /pokemones/{id} | Eliminar | Solo el dueño |

## 🔍 Parámetros de GET /pokemones
buscar, tipo, capturado, peso_min, peso_max, orden, direccion, por_pagina, incluir

## 🧪 Pruebas
php artisan test
Colección Postman → Run → seleccionar entorno

## ⚙️ Producción
APP_ENV=production, APP_DEBUG=false, php artisan optimize, HTTPS obligatorio</code></pre>

    <h3>🤖 Pruebas automatizadas con PHPUnit (bonus)</h3>
    <p>Postman prueba desde fuera; PHPUnit prueba dentro del proyecto y se ejecuta con un solo comando. Con <code>Http::fake()</code> simulamos PokéAPI para que las pruebas no dependan de internet.</p>
<pre><code>php artisan make:test PokemonApiTest</code></pre>
<pre><code>&lt;?php

namespace Tests\Feature;

use App\Models\Pokemon;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PokemonApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_listar_sin_token_devuelve_401(): void
    {
        $this->getJson('/api/v1/pokemones')->assertUnauthorized();
    }

    public function test_entrenador_puede_registrar_un_pokemon(): void
    {
        // Simula PokéAPI: el nombre "pikachu" existe
        Http::fake(['pokeapi.co/*' => Http::response(['name' => 'pikachu'], 200)]);

        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/pokemones', [
            'pokeapi_id' => 25,
            'nombre'     => 'pikachu',
            'altura'     => 0.4,
            'peso'       => 6,
        ])
        ->assertCreated()
        ->assertJsonPath('data.nombre', 'Pikachu');

        $this->assertDatabaseHas('pokemones', ['pokeapi_id' => 25]);
    }

    public function test_otro_entrenador_no_puede_editar_un_pokemon_ajeno(): void
    {
        $dueno = User::factory()->create();
        $pokemon = Pokemon::factory()->create(['user_id' => $dueno->id]);

        Sanctum::actingAs(User::factory()->create());   // otro usuario

        $this->patchJson("/api/pokemones/{$pokemon->id}", ['capturado' => true])
             ->assertForbidden();
    }

    public function test_validacion_rechaza_peso_negativo(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/pokemones', ['peso' => -5])
             ->assertUnprocessable()
             ->assertJsonValidationErrors(['nombre', 'peso']);
    }

    public function test_pokemon_inexistente_devuelve_404(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/pokemones/99999')->assertNotFound();
    }
}</code></pre>
<pre><code>php artisan test</code></pre>
    <div class="u-tip">💡 Necesitas una <code>PokemonFactory</code> con el campo <code>user_id</code> (Módulo 2). Cada prueba usa una base de datos limpia gracias a <code>RefreshDatabase</code>.</div>

    <h3>🧪 Guía de verificación final</h3>
    <ol>
        <li><strong>Postman o Insomnia:</strong> importa la colección, configura <code>base_url</code>, ejecuta todo con <em>Run collection</em> y confirma que cada escenario pasa ✅.</li>
        <li><strong>Documentación:</strong> abre <code>/api/documentation</code>, comprueba que aparezcan todos los endpoints y usa <em>Try it out</em> en cada uno.</li>
        <li><strong>Consistencia:</strong> ¿todas las respuestas siguen la misma estructura? ¿los códigos HTTP son los correctos? ¿los errores no exponen detalles del sistema?</li>
        <li><strong>Seguridad:</strong> las rutas protegidas devuelven 401 sin token, las acciones ajenas devuelven 403 y ninguna respuesta incluye contraseñas.</li>
        <li><strong>Rendimiento:</strong> los listados están paginados, las relaciones se cargan con <code>with()</code> y los parámetros de la URL están validados.</li>
    </ol>
</div>

{{-- RESUMEN --}}
<div class="u-card">
    <h2>📝 Resumen de los módulos 6 y 7</h2>
    <table class="u-table">
        <thead><tr><th>Concepto</th><th>Lo que debes recordar</th></tr></thead>
        <tbody>
            <tr><td>Postman / Insomnia</td><td>Prueban endpoints; colecciones, entornos con variables y pruebas automáticas</td></tr>
            <tr><td>Pruebas de API</td><td>Éxito, errores, autenticación, autorización y validación; verifica código y estructura</td></tr>
            <tr><td>Scripts de prueba</td><td>JavaScript en Postman; <code>pm.environment.set()</code> comparte datos entre peticiones</td></tr>
            <tr><td>OpenAPI / Swagger</td><td>Estándar para describir APIs; L5-Swagger lo genera desde anotaciones</td></tr>
            <tr><td>Buenas prácticas</td><td>Sustantivos en plural, verbos HTTP correctos, códigos significativos, respuestas consistentes</td></tr>
            <tr><td>Producción</td><td><code>APP_DEBUG=false</code>, <code>php artisan optimize</code>, <code>throttle</code>, HTTPS</td></tr>
            <tr><td>Entregables</td><td>Código + colección de pruebas + Swagger + README + CHANGELOG + checklist</td></tr>
        </tbody>
    </table>
</div>

{{-- SIGUIENTES PASOS --}}
<div class="u-card">
    <h2>🚀 Siguientes pasos</h2>
    <div class="u-grid2">
        <div class="u-mini"><strong>🔐 Roles y permisos</strong><br>Paquete <code>spatie/laravel-permission</code>, integrado con tus Políticas.</div>
        <div class="u-mini"><strong>🤖 Pruebas automatizadas</strong><br>Más PHPUnit o Pest y GitHub Actions para probar cada cambio.</div>
        <div class="u-mini"><strong>⚡ Caché</strong><br><code>Cache::remember()</code> para respuestas frecuentes (por ejemplo, datos de PokéAPI).</div>
        <div class="u-mini"><strong>📬 Colas y webhooks</strong><br>Importa cientos de Pokémon en segundo plano sin bloquear la petición.</div>
        <div class="u-mini"><strong>🔄 CI/CD</strong><br>Despliegue continuo con GitHub Actions.</div>
        <div class="u-mini"><strong>🧬 GraphQL</strong><br>Alternativa a REST; PokéAPI también ofrece un endpoint GraphQL.</div>
    </div>

    <h3>📚 Recursos para seguir aprendiendo</h3>
    <ul>
        <li>🌐 <a href="https://pokeapi.co/docs/v2" target="_blank" style="color:#c084fc">Documentación de PokéAPI</a></li>
        <li>📖 <a href="https://laravel.com/docs" target="_blank" style="color:#c084fc">Documentación de Laravel</a></li>
        <li>📖 <a href="https://github.com/DarkaOnLine/L5-Swagger" target="_blank" style="color:#c084fc">L5-Swagger</a></li>
        <li>📖 <a href="https://spec.openapis.org/oas/latest.html" target="_blank" style="color:#c084fc">Especificación OpenAPI</a></li>
        <li>📖 <a href="https://learning.postman.com/docs/getting-started/introduction/" target="_blank" style="color:#c084fc">Postman Learning Center</a></li>
        <li>📖 <a href="https://learn.microsoft.com/es-es/azure/architecture/best-practices/api-design" target="_blank" style="color:#c084fc">Mejores prácticas de diseño de APIs (Microsoft)</a></li>
    </ul>

    <div class="u-tip">
        🎓 <strong>¡Felicidades!</strong> Recorriste todo el camino: qué es una API, Eloquent, construcción, seguridad, optimización, pruebas, documentación y despliegue.
        La mejor forma de consolidarlo es construir: elige una idea pequeña (un gestor de tareas, una biblioteca personal, un registro de gastos) y crea su API aplicando todo lo aprendido.
    </div>
</div>

@endverbatim

@endsection

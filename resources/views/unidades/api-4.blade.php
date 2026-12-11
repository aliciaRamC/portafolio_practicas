{{-- resources/views/unidades/api-4.blade.php (se muestra en /modulo/api/4) --}}
@extends('layouts.app')

@section('title', 'Seguridad API con Laravel Sanctum')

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
        <h1 class="u-title">🔐 Módulo 4 — Seguridad API con Laravel Sanctum</h1>
        <p class="u-sub text-muted">Form Request · Recursos JSON · Sanctum · Políticas · Ejemplos con PokéAPI</p>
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
        <div><span class="num">1</span>Validación y Form Request</div>
        <div><span class="num">2</span>Recursos: formatear JSON</div>
        <div><span class="num">3</span>Laravel Sanctum</div>
        <div><span class="num">4</span>Políticas y acceso</div>
        <div><span class="num">5</span>Proyecto: Pokédex segura</div>
    </div>
    <div class="u-tip">
        🎯 <strong>Escenario:</strong> asegurarás la API de Pokémon del Módulo 3. Los usuarios se registran, inician sesión, reciben un token y <strong>solo pueden modificar los Pokémon que ellos mismos capturaron</strong>.
    </div>
</div>

{{-- 4.1 VALIDACION --}}
<div class="u-card">
    <h2>1️⃣ Validación de datos y Form Request</h2>
    <p class="u-sub">La primera línea de defensa de tu API</p>
    <p><strong>Validar</strong> es comprobar que los datos del cliente cumplen tus reglas antes de guardarlos. Da seguridad, integridad, mensajes claros y una base de datos limpia.</p>

    <table class="u-table">
        <thead><tr><th>Método</th><th>¿Dónde?</th><th>Uso recomendado</th></tr></thead>
        <tbody>
            <tr><td><code>$request->validate()</code></td><td>Dentro del controlador</td><td>Validaciones simples y rápidas</td></tr>
            <tr><td><strong>Form Request</strong></td><td>Clase separada y reutilizable</td><td>Validaciones complejas o repetidas</td></tr>
        </tbody>
    </table>

    <h3>Reglas más usadas (con ejemplos de Pokémon)</h3>
    <table class="u-table">
        <thead><tr><th>Regla</th><th>¿Qué valida?</th><th>Ejemplo</th></tr></thead>
        <tbody>
            <tr><td><code>required</code></td><td>Campo obligatorio</td><td><code>'nombre' => 'required'</code></td></tr>
            <tr><td><code>nullable</code></td><td>Puede ser nulo</td><td><code>'imagen' => 'nullable'</code></td></tr>
            <tr><td><code>string</code> / <code>integer</code> / <code>numeric</code></td><td>Tipo de dato</td><td><code>'pokeapi_id' => 'integer'</code></td></tr>
            <tr><td><code>min</code> / <code>max</code></td><td>Mínimo o máximo</td><td><code>'peso' => 'min:0'</code></td></tr>
            <tr><td><code>unique:tabla,col</code></td><td>Valor único</td><td><code>'pokeapi_id' => 'unique:pokemones,pokeapi_id'</code></td></tr>
            <tr><td><code>exists:tabla,col</code></td><td>Debe existir en otra tabla</td><td><code>'tipos.*' => 'exists:tipos,id'</code></td></tr>
            <tr><td><code>in:a,b</code></td><td>Solo ciertos valores</td><td><code>'region' => 'in:Kanto,Johto,Hoenn'</code></td></tr>
            <tr><td><code>url</code></td><td>URL válida</td><td><code>'imagen' => 'url'</code></td></tr>
            <tr><td><code>email</code></td><td>Correo válido</td><td><code>'email' => 'email'</code></td></tr>
            <tr><td><code>confirmed</code></td><td>Requiere campo <code>_confirmation</code></td><td><code>'password' => 'confirmed'</code></td></tr>
            <tr><td><code>sometimes</code></td><td>Valida solo si el campo se envía</td><td>Actualizaciones parciales (PATCH)</td></tr>
        </tbody>
    </table>

    <div class="u-tip">⚠️ Si la validación falla, Laravel responde <strong>422 Unprocessable Entity</strong> con la lista de errores. Envía siempre el encabezado <code>Accept: application/json</code> para recibirlo como JSON.</div>

    <h3>Crear un Form Request</h3>
<pre><code>php artisan make:request StorePokemonRequest
php artisan make:request UpdatePokemonRequest</code></pre>

<pre><code>&lt;?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Http;

class StorePokemonRequest extends FormRequest
{
    // ¿Puede este usuario hacer la petición?
    public function authorize(): bool
    {
        return $this->user() !== null;   // solo usuarios autenticados
    }

    public function rules(): array
    {
        return [
            'pokeapi_id'       => 'required|integer|min:1|unique:pokemones,pokeapi_id',
            'nombre'           => [
                'required', 'string', 'max:50',
                // Regla personalizada: el nombre debe existir en PokéAPI
                function (string $atributo, mixed $valor, \Closure $fail) {
                    $existe = Http::get('https://pokeapi.co/api/v2/pokemon/' . strtolower($valor))->successful();
                    if (! $existe) {
                        $fail("'{$valor}' no es un Pokémon registrado en PokéAPI.");
                    }
                },
            ],
            'altura'           => 'required|numeric|min:0',
            'peso'             => 'required|numeric|min:0',
            'experiencia_base' => 'nullable|integer|min:0',
            'imagen'           => 'nullable|url',
            'tipos'            => 'array',
            'tipos.*'          => 'exists:tipos,id',
        ];
    }

    // Mensajes personalizados (opcional)
    public function messages(): array
    {
        return [
            'pokeapi_id.unique'   => 'Ese Pokémon ya está registrado en la Pokédex.',
            'nombre.required'     => 'El nombre del Pokémon es obligatorio.',
            'peso.min'            => 'El peso no puede ser negativo.',
            'tipos.*.exists'      => 'Alguno de los tipos indicados no existe.',
        ];
    }
}</code></pre>

<pre><code>// UpdatePokemonRequest: reglas parciales con "sometimes"
public function rules(): array
{
    return [
        'pokeapi_id' => ['sometimes', 'integer', 'min:1',
            \Illuminate\Validation\Rule::unique('pokemones', 'pokeapi_id')
                ->ignore($this->route('pokemon'))],   // ignora al propio Pokémon
        'nombre'     => 'sometimes|required|string|max:50',
        'altura'     => 'sometimes|numeric|min:0',
        'peso'       => 'sometimes|numeric|min:0',
        'capturado'  => 'boolean',
        'tipos'      => 'array',
        'tipos.*'    => 'exists:tipos,id',
    ];
}</code></pre>

    <h3>Usarlo en el controlador</h3>
<pre><code>public function store(StorePokemonRequest $request)
{
    // Si llegamos aquí, los datos ya son válidos
    $datos = $request->validated();   // ✅ solo campos validados (nunca $request->all())
    // ...
}</code></pre>
    <div class="u-tip">💡 <code>$request->validated()</code> devuelve <strong>solo</strong> los campos que pasaron la validación, lo que evita que alguien envíe campos extra (por ejemplo <code>user_id</code>).</div>
</div>

{{-- 4.2 RECURSOS --}}
<div class="u-card">
    <h2>2️⃣ Recursos: formatear respuestas JSON</h2>
    <p>Un <strong>Recurso</strong> transforma un modelo Eloquent en JSON estructurado y consistente: eliges qué campos mostrar, calculas valores y ocultas datos sensibles.</p>

    <table class="u-table">
        <thead><tr><th>Sin Recursos</th><th>Con Recursos</th></tr></thead>
        <tbody>
            <tr><td>Devuelves todos los campos del modelo</td><td>Eliges exactamente qué mostrar</td></tr>
            <tr><td>Estructura repetida en cada controlador</td><td>Se define una sola vez</td></tr>
            <tr><td>Puedes exponer datos internos</td><td>Ocultas lo sensible</td></tr>
            <tr><td>Cambios afectan a todos los consumidores</td><td>Modificas en un solo lugar</td></tr>
        </tbody>
    </table>

<pre><code>php artisan make:resource PokemonResource
php artisan make:resource TipoResource</code></pre>

<pre><code>&lt;?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PokemonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'pokeapi_id'  => $this->pokeapi_id,
            'nombre'      => ucfirst($this->nombre),
            'altura_m'    => (float) $this->altura,
            'peso_kg'     => (float) $this->peso,
            'es_pesado'   => $this->peso > 100,            // ✅ campo calculado
            'imagen'      => $this->imagen,
            'capturado'   => $this->capturado,

            // Relaciones: solo si se cargaron con with()
            'tipos'       => TipoResource::collection($this->whenLoaded('tipos')),
            'entrenador'  => $this->whenLoaded('entrenador', fn () => [
                'nombre' => $this->entrenador->name,
            ]),

            'enlaces'     => ['ver' => url('/api/pokemones/' . $this->id)],
            'registrado'  => $this->created_at?->format('d/m/Y'),
        ];
    }
}

// TipoResource
public function toArray(Request $request): array
{
    return ['id' => $this->id, 'nombre' => $this->nombre];
}</code></pre>

    <h3>Usarlo en el controlador</h3>
<pre><code>use App\Http\Resources\PokemonResource;

// Un solo registro
public function show(Pokemon $pokemon)
{
    return new PokemonResource($pokemon->load('tipos'));
}

// Colección con paginación
public function index()
{
    return PokemonResource::collection(Pokemon::with('tipos')->paginate(10));
}</code></pre>

    <p><strong>Respuesta de <code>GET /api/pokemones/1</code>:</strong></p>
<pre><code>{
    "data": {
        "id": 1,
        "pokeapi_id": 6,
        "nombre": "Charizard",
        "altura_m": 1.7,
        "peso_kg": 90.5,
        "es_pesado": false,
        "imagen": "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/6.png",
        "capturado": true,
        "tipos": [ { "id": 10, "nombre": "fire" }, { "id": 3, "nombre": "flying" } ],
        "enlaces": { "ver": "http://127.0.0.1:8000/api/pokemones/1" },
        "registrado": "09/12/2026"
    }
}</code></pre>

    <div class="u-grid2">
        <div class="u-mini"><strong>📄 Paginación automática</strong><br>Con <code>collection(paginate())</code> la respuesta incluye <code>data</code>, <code>links</code> y <code>meta</code> sin código extra.</div>
        <div class="u-mini"><strong>🧩 whenLoaded()</strong><br>Incluye la relación solo si usaste <code>with()</code>. Evita consultas innecesarias.</div>
        <div class="u-mini"><strong>🎁 Wrapper "data"</strong><br>Para quitarlo: <code>JsonResource::withoutWrapping();</code> en <code>AppServiceProvider::boot()</code>.</div>
        <div class="u-mini"><strong>✅ Código 201 automático</strong><br>Si devuelves un recurso de un modelo recién creado, Laravel responde 201 solo.</div>
    </div>
</div>

{{-- 4.3 SANCTUM --}}
<div class="u-card">
    <h2>3️⃣ Laravel Sanctum: autenticación con tokens</h2>
    <p><strong>Sanctum</strong> es la librería oficial y ligera para autenticar APIs con <strong>tokens</strong>. Sirve para SPAs (React/Vue), apps móviles y APIs de terceros.</p>

<pre><code>1️⃣ El usuario envía email + contraseña
        ⬇️
2️⃣ El servidor valida y genera un TOKEN único
        ⬇️
3️⃣ El cliente guarda el token y lo envía en cada petición:
    Authorization: Bearer 1|abcdef...
        ⬇️
4️⃣ El servidor verifica el token y permite o niega el acceso</code></pre>

    <div class="u-grid2">
        <div class="u-mini"><strong>✅ Un token por dispositivo</strong><br>"App móvil", "Navegador"...</div>
        <div class="u-mini"><strong>✅ Habilidades por token</strong><br>Permisos como <code>pokemon:leer</code>.</div>
        <div class="u-mini"><strong>✅ Revocable</strong><br>Puedes borrar un token en cualquier momento.</div>
        <div class="u-mini"><strong>✅ Ligero</strong><br>Sin OAuth ni configuración compleja.</div>
    </div>

    <h3>Instalación</h3>
    <table class="u-table">
        <thead><tr><th>Versión</th><th>Pasos</th></tr></thead>
        <tbody>
            <tr>
                <td><strong>Laravel 11 o superior</strong></td>
                <td><code>php artisan install:api</code><br>Instala Sanctum, crea <code>routes/api.php</code> y ejecuta la migración de <code>personal_access_tokens</code>.</td>
            </tr>
            <tr>
                <td><strong>Laravel 10 o anterior</strong></td>
                <td><code>composer require laravel/sanctum</code><br><code>php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"</code><br><code>php artisan migrate</code></td>
            </tr>
        </tbody>
    </table>

    <h3>Preparar el modelo <code>User</code></h3>
<pre><code>use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;   // ✅ agregar HasApiTokens

    protected $fillable = ['name', 'email', 'password', 'rol'];
    protected $hidden   = ['password', 'remember_token'];

    // Un usuario (entrenador) captura muchos Pokémon
    public function pokemones()
    {
        return $this->hasMany(Pokemon::class);
    }

    public function esAdministrador(): bool
    {
        return $this->rol === 'administrador';
    }
}</code></pre>

    <h3>Migraciones: dueño del Pokémon y rol del usuario</h3>
<pre><code>php artisan make:migration add_user_id_to_pokemones_table --table=pokemones
php artisan make:migration add_rol_to_users_table --table=users</code></pre>
<pre><code>// pokemones
$table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();

// users
$table->string('rol', 20)->default('entrenador')->after('email');   // entrenador | administrador

// Y en el modelo Pokemon:
public function entrenador() { return $this->belongsTo(User::class, 'user_id'); }</code></pre>

    <h3>Rutas públicas y protegidas</h3>
<pre><code>&lt;?php
// routes/api.php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PokemonController;
use Illuminate\Support\Facades\Route;

// 🔓 Públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1'); // 5 intentos por minuto

// 🔒 Protegidas: requieren token válido
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('pokemones', PokemonController::class)
        ->parameters(['pokemones' => 'pokemon']);
});</code></pre>

    <h3>AuthController</h3>
<pre><code>php artisan make:controller AuthController</code></pre>
<pre><code>&lt;?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // 📝 Registrar entrenador
    public function register(Request $request)
    {
        $datos = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Si tu modelo User ya tiene el cast 'password' => 'hashed' (Laravel 11+),
        // NO uses Hash::make() aquí: la contraseña se encriptaría dos veces.
        $usuario = User::create($datos);

        return response()->json([
            'exito'   => true,
            'mensaje' => 'Entrenador registrado exitosamente',
            'datos'   => $usuario,
        ], Response::HTTP_CREATED);
    }

    // 🔑 Iniciar sesión → devuelve el token
    public function login(Request $request)
    {
        $datos = $request->validate([
            'email'              => 'required|email',
            'password'           => 'required|string',
            'nombre_dispositivo' => 'required|string|max:100',
        ]);

        $usuario = User::where('email', $datos['email'])->first();

        if (! $usuario || ! Hash::check($datos['password'], $usuario->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        $token = $usuario->createToken($datos['nombre_dispositivo'])->plainTextToken;

        return response()->json([
            'exito'      => true,
            'mensaje'    => 'Inicio de sesión exitoso',
            'usuario'    => $usuario,
            'token'      => $token,
            'tipo_token' => 'Bearer',
        ], Response::HTTP_OK);
    }

    // 👤 Datos del usuario autenticado
    public function me(Request $request)
    {
        return response()->json([
            'exito' => true,
            'datos' => $request->user(),
        ], Response::HTTP_OK);
    }

    // 🚪 Cerrar sesión (revoca el token actual)
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        // Para cerrar en TODOS los dispositivos: $request->user()->tokens()->delete();

        return response()->json([
            'exito'   => true,
            'mensaje' => 'Sesión cerrada correctamente',
        ], Response::HTTP_OK);
    }
}</code></pre>

    <h3>Usar el token en las peticiones</h3>
    <table class="u-table">
        <thead><tr><th>Cabecera</th><th>Valor</th></tr></thead>
        <tbody>
            <tr><td><code>Accept</code></td><td><code>application/json</code></td></tr>
            <tr><td><code>Authorization</code></td><td><code>Bearer 1|abcdefghijklmnop...</code> (token completo, tras la palabra Bearer y un espacio)</td></tr>
        </tbody>
    </table>

<pre><code># curl
curl -X GET "http://127.0.0.1:8000/api/pokemones" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|abcdefghijklmnop..."

// JavaScript (fetch)
const token = "1|abcdefghijklmnop...";

fetch("/api/pokemones", {
  headers: {
    "Accept": "application/json",
    "Authorization": `Bearer ${token}`
  }
});</code></pre>

    <h3>Habilidades (permisos) del token</h3>
<pre><code>// Token de solo lectura
$token = $usuario->createToken('App móvil', ['pokemon:leer'])->plainTextToken;

// Token con todos los permisos
$token = $usuario->createToken('Navegador', ['*'])->plainTextToken;

// Verificar en el controlador
if (! $request->user()->tokenCan('pokemon:escribir')) {
    abort(403, 'Este token no puede modificar Pokémon');
}</code></pre>

    <div class="u-tip">
        🔒 <strong>Expiración:</strong> por defecto los tokens no caducan. Define <code>'expiration' => 60 * 24</code> (minutos) en <code>config/sanctum.php</code> para que expiren en 24 horas.<br>
        ⚠️ Sin token válido, Laravel responde <strong>401</strong> con <code>{"message": "Unauthenticated."}</code>.
    </div>
</div>

{{-- 4.4 POLITICAS --}}
<div class="u-card">
    <h2>4️⃣ Políticas y control de acceso</h2>
    <p>Una <strong>Política</strong> centraliza la lógica de autorización de un modelo: <strong>quién puede hacer qué</strong> con cada recurso. Mantiene limpios los controladores y las reglas son reutilizables.</p>

<pre><code>¿El usuario está autenticado?  (auth:sanctum → 401 si no)
        ⬇️
¿La Política permite esta acción sobre ESTE Pokémon?  ✅ / ❌
        ⬇️
Permitir el acceso o devolver 403 Forbidden</code></pre>

<pre><code>php artisan make:policy PokemonPolicy --model=Pokemon</code></pre>

<pre><code>&lt;?php

namespace App\Policies;

use App\Models\Pokemon;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PokemonPolicy
{
    // El administrador puede hacer todo (se ejecuta antes que los demás métodos)
    public function before(User $user): ?bool
    {
        return $user->esAdministrador() ? true : null;
    }

    public function viewAny(User $user): bool { return true; }

    public function view(User $user, Pokemon $pokemon): bool { return true; }

    public function create(User $user): bool { return true; }

    // Solo el entrenador que lo capturó
    public function update(User $user, Pokemon $pokemon): Response
    {
        return $user->id === $pokemon->user_id
            ? Response::allow()
            : Response::deny('Solo el entrenador de este Pokémon puede modificarlo.');
    }

    public function delete(User $user, Pokemon $pokemon): Response
    {
        return $user->id === $pokemon->user_id
            ? Response::allow()
            : Response::deny('Solo el entrenador de este Pokémon puede liberarlo.');
    }
}</code></pre>

    <div class="u-tip">
        📌 <strong>Registro:</strong> en Laravel 10 o anterior, registra la política en <code>AuthServiceProvider</code>:
        <code>protected $policies = [Pokemon::class => PokemonPolicy::class];</code><br>
        En <strong>Laravel 11+</strong> se descubre sola si sigues la convención (<code>Pokemon</code> → <code>PokemonPolicy</code> en <code>app/Policies</code>).
    </div>

    <h3>Tres formas de usarla</h3>
<pre><code>// 1️⃣ En el controlador con authorize()
public function update(UpdatePokemonRequest $request, Pokemon $pokemon)
{
    $this->authorize('update', $pokemon);   // 403 si la política deniega
    // ...
}

// 2️⃣ Con can() / cannot()
if ($request->user()->cannot('update', $pokemon)) {
    abort(403, 'No tienes permiso para editar este Pokémon');
}

// 3️⃣ En la ruta con el middleware can
Route::put('/pokemones/{pokemon}', [PokemonController::class, 'update'])
    ->middleware(['auth:sanctum', 'can:update,pokemon']);</code></pre>

    <div class="u-tip">
        ⚠️ <strong>Laravel 11 o superior:</strong> el controlador base ya no incluye <code>authorize()</code>. Agrega el trait en <code>app/Http/Controllers/Controller.php</code>:
<pre><code>use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    use AuthorizesRequests;
}</code></pre>
    </div>

    <h3>Roles simples</h3>
    <p>Con la columna <code>rol</code> y el método <code>esAdministrador()</code> del modelo <code>User</code> puedes crear reglas como: "cualquier entrenador crea Pokémon, solo el administrador puede borrar los de otros". El método <code>before()</code> de la política ya lo resuelve.</p>
</div>

{{-- 4.5 PROYECTO --}}
<div class="u-card">
    <h2>5️⃣ Proyecto integrador: Pokédex API segura</h2>

<pre><code>PokedexApiSegura/
├── Migraciones   → users (+rol), pokemones (+user_id), tipos, pokemon_tipo
├── Modelos       → User, Pokemon, Tipo
├── Form Requests → StorePokemonRequest, UpdatePokemonRequest
├── Recursos      → PokemonResource, TipoResource
├── Políticas     → PokemonPolicy
├── Controladores → AuthController, PokemonController
└── Rutas         → Públicas: register, login
                    Protegidas: pokemones, logout, me</code></pre>

    <h3>PokemonController completo</h3>
<pre><code>&lt;?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePokemonRequest;
use App\Http\Requests\UpdatePokemonRequest;
use App\Http\Resources\PokemonResource;
use App\Models\Pokemon;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    // GET /api/pokemones?buscar=char&amp;tipo=fire
    public function index(Request $request)
    {
        $this->authorize('viewAny', Pokemon::class);

        $query = Pokemon::with(['tipos', 'entrenador']);

        if ($request->filled('buscar')) {
            $query->where('nombre', 'LIKE', '%' . $request->input('buscar') . '%');
        }

        if ($request->filled('tipo')) {
            $query->whereHas('tipos', fn ($q) => $q->where('nombre', $request->input('tipo')));
        }

        return PokemonResource::collection($query->orderBy('pokeapi_id')->paginate(10));
    }

    // POST /api/pokemones  → 201
    public function store(StorePokemonRequest $request)
    {
        $this->authorize('create', Pokemon::class);

        $datos = collect($request->validated());

        // user_id se asigna desde el token, NUNCA desde el cliente
        $pokemon = $request->user()->pokemones()->create($datos->except('tipos')->all());
        $pokemon->tipos()->sync($datos->get('tipos', []));

        return new PokemonResource($pokemon->load('tipos', 'entrenador'));
    }

    // GET /api/pokemones/{pokemon}
    public function show(Pokemon $pokemon)
    {
        $this->authorize('view', $pokemon);

        return new PokemonResource($pokemon->load('tipos', 'entrenador'));
    }

    // PUT|PATCH /api/pokemones/{pokemon}  → solo el dueño
    public function update(UpdatePokemonRequest $request, Pokemon $pokemon)
    {
        $this->authorize('update', $pokemon);

        $datos = collect($request->validated());
        $pokemon->update($datos->except('tipos')->all());

        if ($datos->has('tipos')) {
            $pokemon->tipos()->sync($datos->get('tipos'));
        }

        return new PokemonResource($pokemon->load('tipos', 'entrenador'));
    }

    // DELETE /api/pokemones/{pokemon}  → 204 sin cuerpo
    public function destroy(Pokemon $pokemon)
    {
        $this->authorize('delete', $pokemon);

        $pokemon->delete();

        return response()->noContent();
    }
}</code></pre>

    <h3>Puesta en marcha</h3>
<pre><code>php artisan install:api                 # Laravel 11+ (Sanctum + routes/api.php)
php artisan migrate
php artisan db:seed --class=TipoSeeder  # tipos desde PokéAPI (Módulo 2)
php artisan serve</code></pre>

    <h3>🧪 Tabla de pruebas</h3>
    <p>Crea dos usuarios (<strong>Ash</strong> y <strong>Misty</strong>) para comprobar que las políticas funcionan.</p>
    <table class="u-table">
        <thead><tr><th>#</th><th>Método</th><th>Endpoint</th><th>Autenticación</th><th>Resultado esperado</th><th>Código</th></tr></thead>
        <tbody>
            <tr><td>1</td><td><span class="u-badge b-post">POST</span></td><td><code>/api/register</code></td><td>❌ No</td><td>Entrenador creado</td><td>201</td></tr>
            <tr><td>2</td><td><span class="u-badge b-post">POST</span></td><td><code>/api/register</code> con datos inválidos</td><td>❌ No</td><td>Errores de validación</td><td>422</td></tr>
            <tr><td>3</td><td><span class="u-badge b-post">POST</span></td><td><code>/api/login</code></td><td>❌ No</td><td>Token generado</td><td>200</td></tr>
            <tr><td>4</td><td><span class="u-badge b-get">GET</span></td><td><code>/api/pokemones</code> sin token</td><td>❌ No</td><td>No autenticado</td><td>401</td></tr>
            <tr><td>5</td><td><span class="u-badge b-get">GET</span></td><td><code>/api/me</code></td><td>✅ Token de Ash</td><td>Datos de Ash</td><td>200</td></tr>
            <tr><td>6</td><td><span class="u-badge b-post">POST</span></td><td><code>/api/pokemones</code> (Pikachu, id 25)</td><td>✅ Token de Ash</td><td>Pokémon creado con <code>user_id</code> de Ash</td><td>201</td></tr>
            <tr><td>7</td><td><span class="u-badge b-post">POST</span></td><td><code>/api/pokemones</code> con nombre "pikachu-falso"</td><td>✅ Token de Ash</td><td>"No es un Pokémon de PokéAPI"</td><td>422</td></tr>
            <tr><td>8</td><td><span class="u-badge b-get">GET</span></td><td><code>/api/pokemones?tipo=electric</code></td><td>✅ Cualquier token</td><td>Lista con Recursos</td><td>200</td></tr>
            <tr><td>9</td><td><span class="u-badge b-patch">PATCH</span></td><td><code>/api/pokemones/1</code> <code>{"capturado":true}</code></td><td>✅ Token de Ash (dueño)</td><td>Pokémon actualizado</td><td>200</td></tr>
            <tr><td>10</td><td><span class="u-badge b-patch">PATCH</span></td><td><code>/api/pokemones/1</code></td><td>✅ Token de Misty (no dueña)</td><td>Acceso denegado</td><td>403</td></tr>
            <tr><td>11</td><td><span class="u-badge b-del">DELETE</span></td><td><code>/api/pokemones/1</code></td><td>✅ Token de Ash (dueño)</td><td>Pokémon eliminado</td><td>204</td></tr>
            <tr><td>12</td><td><span class="u-badge b-post">POST</span></td><td><code>/api/logout</code></td><td>✅ Token válido</td><td>Token revocado</td><td>200</td></tr>
            <tr><td>13</td><td><span class="u-badge b-get">GET</span></td><td><code>/api/me</code> con el token ya revocado</td><td>❌ Token inválido</td><td>No autenticado</td><td>401</td></tr>
        </tbody>
    </table>

    <div class="u-tip">💡 En Postman, guarda el token en una variable de colección y úsalo con <code>Authorization → Bearer Token → {{token}}</code>. No olvides <code>Accept: application/json</code> en todas las peticiones.</div>
</div>

{{-- RESUMEN --}}
<div class="u-card">
    <h2>📝 Resumen del módulo</h2>
    <table class="u-table">
        <thead><tr><th>Concepto</th><th>Lo que debes recordar</th></tr></thead>
        <tbody>
            <tr><td>Validación</td><td>Siempre valida: <code>$request->validate()</code> o Form Request</td></tr>
            <tr><td>Form Request</td><td><code>rules()</code>, <code>authorize()</code>, <code>messages()</code> y <code>validated()</code></td></tr>
            <tr><td>Recursos</td><td>Controlan qué campos se exponen; <code>whenLoaded()</code> para relaciones</td></tr>
            <tr><td>Sanctum</td><td>Login → token → <code>Authorization: Bearer</code> en cada petición</td></tr>
            <tr><td><code>auth:sanctum</code></td><td>Middleware que exige token válido (401 si falta)</td></tr>
            <tr><td>Políticas</td><td>Definen quién puede ver, crear, editar o eliminar cada recurso</td></tr>
            <tr><td><code>authorize()</code></td><td>Verifica la política en el controlador (403 si deniega)</td></tr>
            <tr><td>Códigos clave</td><td>200 OK · 201 Created · 204 No Content · 401 · 403 · 422</td></tr>
        </tbody>
    </table>

    <h3>📚 Recursos útiles</h3>
    <ul>
        <li>🌐 <a href="https://pokeapi.co/docs/v2" target="_blank" style="color:#c084fc">Documentación de PokéAPI</a></li>
        <li>🐘 <a href="https://laravel.com/docs/sanctum" target="_blank" style="color:#c084fc">Laravel Sanctum</a></li>
        <li>🐘 <a href="https://laravel.com/docs/validation" target="_blank" style="color:#c084fc">Validación</a></li>
        <li>🐘 <a href="https://laravel.com/docs/eloquent-resources" target="_blank" style="color:#c084fc">Recursos API</a></li>
        <li>🐘 <a href="https://laravel.com/docs/authorization" target="_blank" style="color:#c084fc">Autorización y Políticas</a></li>
    </ul>
</div>

@endverbatim

@endsection

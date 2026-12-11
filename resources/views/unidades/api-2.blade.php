{{-- resources/views/unidades/api-2.blade.php (se muestra en /modulo/api/2) --}}
@extends('layouts.app')

@section('title', 'Eloquent ORM y Bases de Datos')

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
    .u-grid2 { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:1rem; }
    .u-mini { background:#1f1a2e; border-radius:16px; padding:1rem 1.25rem; }
    .u-mini strong { color:#d8b4fe; }
    @media print { .no-print { display:none !important; } .u-card { break-inside:avoid; } }
</style>

{{-- ENCABEZADO --}}
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h1 class="u-title">🟡 Módulo 2 — Eloquent ORM y Base de Datos</h1>
        <p class="u-sub text-muted">Migraciones · Modelos · Relaciones · Seeders y Factories · Ejemplos con PokéAPI</p>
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
        <div><span class="num">1</span>Introducción a Eloquent</div>
        <div><span class="num">2</span>Migraciones</div>
        <div><span class="num">3</span>Modelos y CRUD</div>
        <div><span class="num">4</span>Relaciones</div>
        <div><span class="num">5</span>Seeders y Factories</div>
        <div><span class="num">6</span>Proyecto integrador</div>
    </div>
</div>

{{-- 2.1 INTRO --}}
<div class="u-card">
    <h2>1️⃣ Introducción a Eloquent ORM</h2>
    <p class="u-sub">Mapeo Objeto-Relacional</p>
    <p>Un <strong>ORM</strong> convierte los registros de una base de datos en objetos de tu lenguaje, para que trabajes sin escribir SQL a mano. <strong>Eloquent</strong> es el ORM de Laravel y sigue el patrón <strong>Active Record</strong>: cada tabla tiene un Modelo y cada instancia del modelo es una fila.</p>

    <table class="u-table">
        <thead><tr><th>Sin ORM (SQL puro)</th><th>Con Eloquent</th></tr></thead>
        <tbody>
            <tr><td><code>INSERT INTO pokemones (nombre) VALUES ('pikachu')</code></td><td><code>Pokemon::create(['nombre' => 'pikachu'])</code></td></tr>
            <tr><td>Sintaxis distinta según el motor de BD</td><td>Misma sintaxis para MySQL, PostgreSQL, SQLite...</td></tr>
            <tr><td>Más propenso a errores</td><td>Menos código, más legible</td></tr>
        </tbody>
    </table>

    <h3>Convenciones de Eloquent</h3>
    <table class="u-table">
        <thead><tr><th>Elemento</th><th>Convención</th><th>Ejemplo</th></tr></thead>
        <tbody>
            <tr><td><strong>Tabla</strong></td><td>Plural en minúsculas del modelo</td><td><code>Tipo</code> → <code>tipos</code></td></tr>
            <tr><td><strong>Clave primaria</strong></td><td>Columna <code>id</code> autoincremental</td><td><code>id</code></td></tr>
            <tr><td><strong>Timestamps</strong></td><td>Fechas automáticas</td><td><code>created_at</code>, <code>updated_at</code></td></tr>
        </tbody>
    </table>

    <div class="u-tip">
        💡 <strong>Ciclo de trabajo:</strong> crear migración → ejecutarla → crear el modelo → usar el modelo (crear, leer, actualizar, borrar).
        En este módulo guardaremos en nuestra base de datos datos que vienen de <code>https://pokeapi.co/api/v2/</code>.
    </div>
</div>

{{-- 2.2 MIGRACIONES --}}
<div class="u-card">
    <h2>2️⃣ Migraciones: crear y estructurar tablas</h2>
    <p>Una <strong>migración</strong> es un control de versiones para tu base de datos: defines la estructura con código PHP y puedes aplicarla o revertirla. Viven en <code>database/migrations/</code> y tienen dos métodos: <code>up()</code> (aplicar) y <code>down()</code> (revertir).</p>

    <h3>Comandos esenciales</h3>
    <table class="u-table">
        <thead><tr><th>Comando</th><th>¿Qué hace?</th></tr></thead>
        <tbody>
            <tr><td><code>php artisan make:migration create_tipos_table</code></td><td>Crea una migración</td></tr>
            <tr><td><code>php artisan migrate</code></td><td>Ejecuta las migraciones pendientes</td></tr>
            <tr><td><code>php artisan migrate:rollback</code></td><td>Deshace la última tanda</td></tr>
            <tr><td><code>php artisan migrate:fresh</code></td><td>⚠️ Borra todo y migra de nuevo</td></tr>
            <tr><td><code>php artisan migrate:status</code></td><td>Muestra el estado de cada migración</td></tr>
        </tbody>
    </table>

    <h3>Tipos de columna más usados</h3>
    <table class="u-table">
        <thead><tr><th>Método</th><th>Uso</th><th>Ejemplo PokéAPI</th></tr></thead>
        <tbody>
            <tr><td><code>id()</code></td><td>Clave primaria</td><td>id interno</td></tr>
            <tr><td><code>string('col', 50)</code></td><td>Texto corto</td><td><code>name</code>: "pikachu"</td></tr>
            <tr><td><code>unsignedInteger('col')</code></td><td>Entero positivo</td><td><code>id</code> de la API: 25</td></tr>
            <tr><td><code>decimal('col', 5, 2)</code></td><td>Decimales</td><td><code>height</code>, <code>weight</code></td></tr>
            <tr><td><code>boolean('col')</code></td><td>Verdadero/falso</td><td>¿capturado?</td></tr>
            <tr><td><code>foreignId('x_id')</code></td><td>Llave foránea</td><td>entrenador del Pokémon</td></tr>
            <tr><td><code>timestamps()</code></td><td>created_at / updated_at</td><td>—</td></tr>
        </tbody>
    </table>

    <h3>Ejemplo: tablas <code>entrenadores</code> y <code>pokemones</code></h3>
    <pre><code>php artisan make:migration create_entrenadores_table
php artisan make:migration create_pokemones_table</code></pre>

<pre><code>// create_entrenadores_table
public function up(): void
{
    Schema::create('entrenadores', function (Blueprint $table) {
        $table->id();
        $table->string('nombre', 80);
        $table->string('region', 30)->default('Kanto');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('entrenadores');
}</code></pre>

<pre><code>// create_pokemones_table
public function up(): void
{
    Schema::create('pokemones', function (Blueprint $table) {
        $table->id();
        $table->foreignId('entrenador_id')->nullable()
              ->constrained('entrenadores')->nullOnDelete();
        $table->unsignedInteger('pokeapi_id')->unique();   // id en PokéAPI
        $table->string('nombre', 50);
        $table->decimal('altura', 5, 2);                  // en metros
        $table->decimal('peso', 6, 2);                    // en kg
        $table->unsignedInteger('experiencia_base')->default(0);
        $table->string('imagen')->nullable();             // sprite
        $table->boolean('capturado')->default(false);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('pokemones');
}</code></pre>

    <h3>Modificar una tabla existente</h3>
    <p>No edites la migración original: crea una nueva.</p>
<pre><code>php artisan make:migration add_generacion_to_pokemones_table --table=pokemones

public function up(): void
{
    Schema::table('pokemones', function (Blueprint $table) {
        $table->unsignedTinyInteger('generacion')->nullable()->after('nombre');
    });
}

public function down(): void
{
    Schema::table('pokemones', function (Blueprint $table) {
        $table->dropColumn('generacion');
    });
}</code></pre>

    <div class="u-tip">💡 <strong>Regla de oro:</strong> lo que creas en <code>up()</code> debes poder deshacerlo en <code>down()</code>.</div>
</div>

{{-- 2.3 MODELOS Y CRUD --}}
<div class="u-card">
    <h2>3️⃣ Modelos y uso de Eloquent</h2>
    <p>Un <strong>Modelo</strong> es una clase PHP que representa una tabla. Con él haces CRUD sin SQL.</p>
<pre><code>php artisan make:model Pokemon
php artisan make:model Entrenador
php artisan make:model Tipo</code></pre>

    <h3>El modelo <code>Pokemon</code></h3>
<pre><code>&lt;?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pokemon extends Model
{
    use HasFactory;

    // Eloquent pluralizaría "pokemon" de otra forma, así que indicamos la tabla
    protected $table = 'pokemones';

    // Columnas que se pueden asignar de forma masiva
    protected $fillable = [
        'entrenador_id', 'pokeapi_id', 'nombre', 'altura', 'peso',
        'experiencia_base', 'imagen', 'capturado',
    ];

    protected $casts = ['capturado' => 'boolean'];

    // Accesor + Mutador: guarda en minúsculas, muestra con inicial mayúscula
    protected function nombre(): Attribute
    {
        return Attribute::make(
            get: fn (string $valor) => ucfirst($valor),
            set: fn (string $valor) => strtolower(trim($valor)),
        );
    }
}</code></pre>
    <div class="u-tip">⚠️ Sin <code>$fillable</code>, Eloquent bloquea la asignación masiva por seguridad.</div>

    <h3>C — Crear</h3>
<pre><code>use App\Models\Pokemon;

$pikachu = Pokemon::create([
    'pokeapi_id'       => 25,
    'nombre'           => 'Pikachu',
    'altura'           => 0.4,
    'peso'             => 6.0,
    'experiencia_base' => 112,
    'imagen'           => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png',
]);

// Otra forma: instanciar y guardar
$ditto = new Pokemon;
$ditto->pokeapi_id = 132;
$ditto->nombre = 'ditto';
$ditto->altura = 0.3;
$ditto->peso = 4.0;
$ditto->save();</code></pre>

    <h3>R — Leer</h3>
<pre><code>Pokemon::all();                                   // todos
Pokemon::find(1);                                 // por id (o null)
Pokemon::findOrFail(1);                           // por id (o error 404)

Pokemon::where('experiencia_base', '&gt;', 100)
       ->orderBy('nombre', 'asc')
       ->get();

Pokemon::where('nombre', 'LIKE', 'char%')->get(); // charmander, charizard...
Pokemon::where('capturado', true)->take(5)->get();
Pokemon::paginate(10);                            // paginación automática

// Agregados
Pokemon::count();
Pokemon::max('peso');
Pokemon::avg('experiencia_base');</code></pre>

    <h3>U — Actualizar</h3>
<pre><code>$pikachu = Pokemon::where('pokeapi_id', 25)->first();
$pikachu->capturado = true;
$pikachu->save();

// Actualización masiva
Pokemon::where('experiencia_base', '&lt;', 50)->update(['capturado' => false]);</code></pre>

    <h3>D — Eliminar</h3>
<pre><code>Pokemon::find(3)->delete();
Pokemon::where('capturado', false)->delete();
Pokemon::destroy([1, 2, 3]);</code></pre>

    <h3>Métodos más usados</h3>
    <table class="u-table">
        <thead><tr><th>Método</th><th>Descripción</th><th>Devuelve</th></tr></thead>
        <tbody>
            <tr><td><code>all()</code></td><td>Todos los registros</td><td>Colección</td></tr>
            <tr><td><code>find($id)</code></td><td>Buscar por id</td><td>Modelo o <code>null</code></td></tr>
            <tr><td><code>findOrFail($id)</code></td><td>Buscar o lanzar 404</td><td>Modelo o excepción</td></tr>
            <tr><td><code>where()->get()</code></td><td>Consulta con condiciones</td><td>Colección</td></tr>
            <tr><td><code>create([])</code></td><td>Crear registro</td><td>Modelo</td></tr>
            <tr><td><code>save()</code> / <code>delete()</code></td><td>Guardar / eliminar</td><td>bool</td></tr>
            <tr><td><code>paginate(10)</code></td><td>Paginación</td><td>Paginator</td></tr>
        </tbody>
    </table>
</div>

{{-- 2.4 RELACIONES --}}
<div class="u-card">
    <h2>4️⃣ Relaciones entre modelos</h2>
    <p>Eloquent maneja las relaciones entre tablas con métodos en los modelos.</p>

    <table class="u-table">
        <thead><tr><th>Tipo</th><th>Ejemplo Pokémon</th><th>Métodos</th><th>Tabla intermedia</th></tr></thead>
        <tbody>
            <tr><td><strong>1:1</strong></td><td>Un Entrenador tiene un Perfil</td><td><code>hasOne</code> ↔ <code>belongsTo</code></td><td>No</td></tr>
            <tr><td><strong>1:N</strong></td><td>Un Entrenador tiene muchos Pokémon</td><td><code>hasMany</code> ↔ <code>belongsTo</code></td><td>No</td></tr>
            <tr><td><strong>N:N</strong></td><td>Un Pokémon tiene varios Tipos; un Tipo, varios Pokémon</td><td><code>belongsToMany</code> en ambos</td><td>Sí</td></tr>
        </tbody>
    </table>

    <h3>🔗 Uno a Uno: Entrenador ↔ Perfil</h3>
<pre><code>// Migración perfiles
Schema::create('perfiles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('entrenador_id')->constrained('entrenadores')->cascadeOnDelete();
    $table->string('ciudad_natal', 60)->nullable();
    $table->unsignedTinyInteger('medallas')->default(0);
    $table->timestamps();
});

// Modelo Entrenador
public function perfil()
{
    return $this->hasOne(Perfil::class);
}

// Modelo Perfil
public function entrenador()
{
    return $this->belongsTo(Entrenador::class);
}

// Uso
$ash = Entrenador::create(['nombre' => 'Ash Ketchum', 'region' => 'Kanto']);
$ash->perfil()->create(['ciudad_natal' => 'Pueblo Paleta', 'medallas' => 8]);

echo $ash->perfil->ciudad_natal;   // Pueblo Paleta</code></pre>

    <h3>🔗 Uno a Muchos: Entrenador → Pokémon</h3>
    <p>La tabla <code>pokemones</code> ya tiene <code>entrenador_id</code>, así que solo definimos los métodos.</p>
<pre><code>// Modelo Entrenador
public function pokemones()
{
    return $this->hasMany(Pokemon::class);
}

// Modelo Pokemon
public function entrenador()
{
    return $this->belongsTo(Entrenador::class);
}

// Uso
$ash->pokemones()->create([
    'pokeapi_id' => 25, 'nombre' => 'pikachu', 'altura' => 0.4, 'peso' => 6.0,
]);

foreach ($ash->pokemones as $poke) {
    echo $poke->nombre;
}

echo Pokemon::find(1)->entrenador->nombre;   // Ash Ketchum</code></pre>

    <h3>🔗 Muchos a Muchos: Pokémon ↔ Tipo</h3>
    <p>Un Charizard es <code>fire</code> y <code>flying</code> (así lo devuelve PokéAPI en su arreglo <code>types</code>). Necesitamos una <strong>tabla intermedia</strong> con los nombres de ambas tablas en orden alfabético en singular: <code>pokemon_tipo</code>.</p>
<pre><code>// Migración tipos
Schema::create('tipos', function (Blueprint $table) {
    $table->id();
    $table->string('nombre', 30)->unique();   // fire, water, grass...
    $table->timestamps();
});

// Migración tabla intermedia
Schema::create('pokemon_tipo', function (Blueprint $table) {
    $table->foreignId('pokemon_id')->constrained('pokemones')->cascadeOnDelete();
    $table->foreignId('tipo_id')->constrained('tipos')->cascadeOnDelete();
    $table->primary(['pokemon_id', 'tipo_id']);
});

// Modelo Pokemon
public function tipos()
{
    return $this->belongsToMany(Tipo::class, 'pokemon_tipo');
}

// Modelo Tipo
public function pokemones()
{
    return $this->belongsToMany(Pokemon::class, 'pokemon_tipo');
}</code></pre>

<pre><code>$charizard = Pokemon::firstWhere('nombre', 'charizard');

$charizard->tipos()->attach([1, 2]);                // asociar por id
$charizard->tipos()->sync([1, 2]);                  // deja SOLO estos
$charizard->tipos()->syncWithoutDetaching([3]);     // agrega sin quitar
$charizard->tipos()->detach(2);                     // quita la relación (no borra el tipo)

Tipo::where('nombre', 'fire')->first()->pokemones;  // todos los de tipo fuego</code></pre>

    <h3>⚡ Carga ansiosa (problema N+1)</h3>
<pre><code>// ❌ Mala práctica: 1 consulta + 1 por cada Pokémon
$pokemones = Pokemon::all();
foreach ($pokemones as $p) {
    echo $p->nombre . ' - ' . $p->entrenador->nombre;
}

// ✅ Buena práctica: solo 2 consultas
$pokemones = Pokemon::with('entrenador')->get();

// Varias relaciones o anidadas
Pokemon::with(['entrenador', 'tipos'])->get();
Entrenador::with('pokemones.tipos')->get();</code></pre>
</div>

{{-- 2.5 SEEDERS Y FACTORIES --}}
<div class="u-card">
    <h2>5️⃣ Seeders y Factories</h2>

    <div class="u-grid2">
        <div class="u-mini"><strong>🌱 Seeders</strong><br>Insertan datos fijos o necesarios (por ejemplo, la lista de tipos de Pokémon).</div>
        <div class="u-mini"><strong>🏭 Factories</strong><br>Generan datos falsos y realistas de forma masiva usando Faker.</div>
    </div>

    <h3>Seeder con datos reales de PokéAPI</h3>
<pre><code>php artisan make:seeder TipoSeeder</code></pre>
<pre><code>&lt;?php

namespace Database\Seeders;

use App\Models\Tipo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class TipoSeeder extends Seeder
{
    public function run(): void
    {
        // GET https://pokeapi.co/api/v2/type
        $tipos = Http::get('https://pokeapi.co/api/v2/type')->json('results');

        foreach ($tipos as $tipo) {
            Tipo::firstOrCreate(['nombre' => $tipo['name']]);
        }
    }
}</code></pre>

    <h3>Factories con Faker</h3>
<pre><code>php artisan make:factory EntrenadorFactory --model=Entrenador
php artisan make:factory PokemonFactory --model=Pokemon</code></pre>

<pre><code>// database/factories/EntrenadorFactory.php
public function definition(): array
{
    return [
        'nombre' => fake()->name(),
        'region' => fake()->randomElement(['Kanto', 'Johto', 'Hoenn', 'Sinnoh', 'Teselia', 'Kalos']),
    ];
}

// database/factories/PokemonFactory.php
public function definition(): array
{
    $id = fake()->unique()->numberBetween(1, 1000);

    return [
        'pokeapi_id'       => $id,
        'nombre'           => fake()->unique()->word(),
        'altura'           => fake()->randomFloat(2, 0.3, 20),
        'peso'             => fake()->randomFloat(2, 1, 900),
        'experiencia_base' => fake()->numberBetween(30, 300),
        'imagen'           => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/{$id}.png",
        'capturado'        => fake()->boolean(70),
    ];
}

// Estado personalizado
public function capturado(): static
{
    return $this->state(fn () => ['capturado' => true]);
}</code></pre>

    <h3>Usarlas en <code>DatabaseSeeder</code></h3>
<pre><code>public function run(): void
{
    $this->call(TipoSeeder::class);

    // 5 entrenadores, cada uno con 3 Pokémon capturados
    Entrenador::factory()
        ->count(5)
        ->has(Pokemon::factory()->count(3)->capturado(), 'pokemones')
        ->create();
}</code></pre>

    <table class="u-table">
        <thead><tr><th>Comando</th><th>Acción</th></tr></thead>
        <tbody>
            <tr><td><code>php artisan db:seed</code></td><td>Ejecuta <code>DatabaseSeeder</code></td></tr>
            <tr><td><code>php artisan db:seed --class=TipoSeeder</code></td><td>Ejecuta un seeder específico</td></tr>
            <tr><td><code>php artisan migrate:fresh --seed</code></td><td>⚠️ Reinicia la BD y la llena de nuevo</td></tr>
        </tbody>
    </table>
</div>

{{-- 2.6 PROYECTO INTEGRADOR --}}
<div class="u-card">
    <h2>6️⃣ Proyecto integrador: Pokédex con Eloquent</h2>
    <p>Importaremos los primeros 20 Pokémon desde PokéAPI a nuestra base de datos y los relacionaremos con sus tipos y entrenadores.</p>

    <table class="u-table">
        <thead><tr><th>Tabla</th><th>Campos principales</th><th>Relación</th></tr></thead>
        <tbody>
            <tr><td><code>entrenadores</code></td><td>id, nombre, region</td><td>1 → N pokemones, 1 → 1 perfil</td></tr>
            <tr><td><code>perfiles</code></td><td>entrenador_id, ciudad_natal, medallas</td><td>pertenece a un entrenador</td></tr>
            <tr><td><code>pokemones</code></td><td>entrenador_id, pokeapi_id, nombre, altura, peso...</td><td>N ↔ N tipos</td></tr>
            <tr><td><code>tipos</code></td><td>id, nombre</td><td>N ↔ N pokemones</td></tr>
            <tr><td><code>pokemon_tipo</code></td><td>pokemon_id, tipo_id</td><td>tabla intermedia</td></tr>
        </tbody>
    </table>

    <h3>Seeder que importa desde PokéAPI</h3>
<pre><code>php artisan make:seeder PokemonSeeder</code></pre>
<pre><code>public function run(): void
{
    $lista = Http::get('https://pokeapi.co/api/v2/pokemon', ['limit' => 20])
                 ->json('results');

    foreach ($lista as $item) {
        $d = Http::get($item['url'])->json();

        $pokemon = Pokemon::updateOrCreate(
            ['pokeapi_id' => $d['id']],
            [
                'nombre'           => $d['name'],
                'altura'           => $d['height'] / 10,   // decímetros → metros
                'peso'             => $d['weight'] / 10,   // hectogramos → kg
                'experiencia_base' => $d['base_experience'] ?? 0,
                'imagen'           => $d['sprites']['front_default'],
            ]
        );

        // Relacionar con sus tipos (N:N)
        $tipoIds = collect($d['types'])
            ->map(fn ($t) => Tipo::where('nombre', $t['type']['name'])->value('id'))
            ->filter();

        $pokemon->tipos()->sync($tipoIds);
    }
}</code></pre>

    <h3>Poblar y probar</h3>
<pre><code>php artisan migrate:fresh
php artisan db:seed --class=TipoSeeder
php artisan db:seed --class=PokemonSeeder</code></pre>

<pre><code>// 1. Pokémon con sus tipos (carga ansiosa)
$pokemones = Pokemon::with('tipos')->get();

// 2. Pokémon de tipo fuego
$fuego = Tipo::where('nombre', 'fire')->first()->pokemones;

// 3. Entrenador con su perfil y su equipo
$ash = Entrenador::with(['perfil', 'pokemones.tipos'])->first();

// 4. Asignar un Pokémon a un entrenador
Pokemon::where('nombre', 'bulbasaur')->update(['entrenador_id' => $ash->id]);</code></pre>

    <div class="u-tip">🎯 <strong>Reto:</strong> crea una ruta <code>/pokedex</code> que muestre la lista de Pokémon con su imagen y sus tipos usando <code>Pokemon::with('tipos')->paginate(10)</code>.</div>
</div>

{{-- RESUMEN --}}
<div class="u-card">
    <h2>📝 Resumen del módulo</h2>
    <table class="u-table">
        <thead><tr><th>Concepto</th><th>Lo que debes recordar</th></tr></thead>
        <tbody>
            <tr><td>Eloquent ORM</td><td>Cada tabla = un Modelo; cada fila = un objeto</td></tr>
            <tr><td>Migraciones</td><td>Control de versiones de la estructura de la BD</td></tr>
            <tr><td>Modelos</td><td><code>$fillable</code>, <code>$table</code>, accesores y relaciones</td></tr>
            <tr><td>1:1</td><td><code>hasOne</code> ↔ <code>belongsTo</code></td></tr>
            <tr><td>1:N</td><td><code>hasMany</code> ↔ <code>belongsTo</code></td></tr>
            <tr><td>N:N</td><td><code>belongsToMany</code> + tabla intermedia</td></tr>
            <tr><td>Carga ansiosa</td><td><code>with()</code> evita el problema N+1</td></tr>
            <tr><td>Seeders / Factories</td><td>Datos fijos o reales / datos falsos masivos con Faker</td></tr>
        </tbody>
    </table>

    <h3>📚 Recursos útiles</h3>
    <ul>
        <li>🌐 <a href="https://pokeapi.co/docs/v2" target="_blank" style="color:#c084fc">Documentación de PokéAPI</a></li>
        <li>🐘 <a href="https://laravel.com/docs/eloquent" target="_blank" style="color:#c084fc">Laravel Eloquent</a></li>
        <li>🐘 <a href="https://laravel.com/docs/migrations" target="_blank" style="color:#c084fc">Laravel Migraciones</a></li>
        <li>🐘 <a href="https://laravel.com/docs/eloquent-factories" target="_blank" style="color:#c084fc">Laravel Factories</a></li>
    </ul>
</div>

@endverbatim

@endsection

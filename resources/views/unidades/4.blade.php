@extends('layouts.app')

@section('title', 'Unidad 4 — Diseño y Funcionalidades · Panel de Control')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('temario') }}">Temario Completo</a></li>
    <li class="breadcrumb-item active" aria-current="page">Unidad 4 — Diseño y Funcionalidades</li>
@endsection

@section('content')
<style>
    .u4 {
        --bg-1: #241d36;
        --bg-2: #2e2548;
        --bg-3: #1a1429;
        --line: rgba(192, 132, 252, .25);
        --text: #ede9fe;
        --muted: #b9aedb;
        --head: #faf5ff;
        --accent: #c084fc;
        --p1: #8b5cf6;
        --p2: #d946ef;
        --code-bg: #120d22;

        width: 100%;
        max-width: none;
        margin: 0;
        padding-bottom: 3rem;
        color: var(--text);
    }
    html { scroll-behavior: smooth; }
    .u4 [id^="seccion"] { scroll-margin-top: 90px; }

    /* ── Barra de progreso ── */
    .u4-progress { position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 2000; background: transparent; }
    .u4-progress span { display: block; height: 100%; width: 0; background: linear-gradient(90deg, var(--p1), var(--p2)); transition: width .1s linear; }

    /* ── Tarjetas ── */
    .u4 .card {
        background: var(--bg-1) !important;
        color: var(--text) !important;
        border: 1px solid var(--line);
        border-radius: 1.1rem;
        box-shadow: 0 10px 30px rgba(20, 12, 40, .25);
        margin-bottom: 1.5rem;
        width: 100%;
        height: auto !important;
        min-height: unset !important;
        overflow: visible;
    }
    .u4 .card-body { padding: 1.75rem 2rem; color: var(--text); }
    .u4 .card-header {
        background: linear-gradient(90deg, rgba(139, 92, 246, .22), transparent 70%) !important;
        border-bottom: 1px solid var(--line);
        border-radius: 1.1rem 1.1rem 0 0;
        padding: 1.1rem 2rem;
    }
    .u4 .card-header h4 { margin: 0 !important; font-size: 1.3rem; }

    /* ── Hero ── */
    .u4 .u4-hero {
        position: relative;
        overflow: hidden !important;
        background: linear-gradient(135deg, #4c1d95 0%, #2e2152 45%, #241d36 100%) !important;
        border-color: rgba(192, 132, 252, .4);
    }
    .u4 .u4-hero::after {
        content: ""; position: absolute; right: -80px; top: -80px; width: 280px; height: 280px; border-radius: 50%;
        background: radial-gradient(circle, rgba(217, 70, 239, .35), transparent 70%); pointer-events: none;
    }
    .u4 .u4-kicker { text-transform: uppercase; letter-spacing: .14em; font-size: .72rem; font-weight: 700; color: #e9d5ff !important; margin-bottom: .4rem; }
    .u4 .u4-hero h1 { font-size: 2rem; font-weight: 800; margin: 0 0 .5rem; color: #fff !important; line-height: 1.2; }
    .u4 .u4-hero .u4-sub { color: #ddd0f7 !important; margin-bottom: 1rem; max-width: 60ch; }
    .u4 .u4-chip {
        display: inline-block; padding: .25rem .8rem; margin: .15rem .2rem .15rem 0; border-radius: 999px;
        font-size: .78rem; font-weight: 600; background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .18); color: #f5f3ff;
    }
    .u4 .u4-hero .position-relative { position: relative; z-index: 1; }

    /* ── Texto ── */
    .u4 h2, .u4 h3, .u4 h4, .u4 h5, .u4 h6 { color: var(--head) !important; font-weight: 700; line-height: 1.3; }
    .u4 h6 { font-size: 1.02rem; }
    .u4 .text-primary { color: var(--accent) !important; }
    .u4 .text-muted, .u4 small, .u4 .small { color: var(--muted) !important; }
    .u4 :is(p, li, td, strong, em, span, label) { color: var(--text); }
    .u4 :is(p, li) { line-height: 1.75; margin-bottom: .75rem; }
    .u4 a { color: var(--accent); }
    .u4 ul, .u4 ol { padding-left: 1.4rem; }
    .u4 li::marker { color: var(--accent); }

    /* ── Botones ── */
    .u4 .btn { border-radius: .7rem; font-weight: 600; padding: .55rem 1.2rem; transition: all .2s; }
    .u4 .btn-light { background: rgba(255, 255, 255, .1) !important; border: 1px solid rgba(255, 255, 255, .25) !important; color: #fff !important; }
    .u4 .btn-light:hover { background: rgba(255, 255, 255, .2) !important; }
    .u4 .btn-primary { background: linear-gradient(135deg, var(--p1), var(--p2)) !important; border: none !important; color: #fff !important; }
    .u4 .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(139, 92, 246, .5); }

    /* ── Índice ── */
    .u4 .index-card {
        background: var(--bg-2) !important;
        border: 1px solid var(--line);
        border-radius: .9rem;
        padding: 1.1rem !important;
        height: 100%;
        transition: all .25s ease;
    }
    .u4 .index-card:hover { transform: translateY(-4px); border-color: var(--accent); box-shadow: 0 10px 24px rgba(139, 92, 246, .3); }
    .u4 .index-card .text-primary {
        font-size: 1.9rem; font-weight: 800; line-height: 1;
        background: linear-gradient(135deg, #c084fc, #f0abfc); -webkit-background-clip: text; background-clip: text;
        color: transparent !important; -webkit-text-fill-color: transparent;
    }
    .u4 .index-card span:not(.text-primary) { font-size: .88rem; color: var(--text); }

    /* ── Bloques de sección ── */
    .u4 .section-card {
        border: 1px solid var(--line);
        border-left: 5px solid;
        border-radius: .8rem;
        padding: 1.1rem 1.4rem !important;
        margin: 1.25rem 0;
    }
    .u4 .section-card.bg-green { background: rgba(74, 222, 128, .07) !important; border-left-color: #4ade80; }
    .u4 .section-card.bg-blue  { background: rgba(96, 165, 250, .08) !important; border-left-color: #60a5fa; }
    .u4 .section-card.bg-red   { background: rgba(248, 113, 113, .08) !important; border-left-color: #f87171; }
    .u4 .section-card > h6 { font-size: 1.08rem; margin-bottom: .9rem; }

    /* ── Alertas ── */
    .u4 .alert-custom { border-radius: .8rem; padding: 1rem 1.25rem; margin: 1.1rem 0; border: 1px solid; border-left: 5px solid; }
    .u4 .alert-custom :is(p, li, strong, em, span, small) { color: inherit !important; margin-bottom: .25rem; }
    .u4 .alert-info-custom    { background: rgba(96, 165, 250, .13);  border-color: rgba(96, 165, 250, .5);  color: #dbeafe; }
    .u4 .alert-success-custom { background: rgba(74, 222, 128, .12);  border-color: rgba(74, 222, 128, .5);  color: #dcfce7; }
    .u4 .alert-warning-custom { background: rgba(250, 204, 21, .12);  border-color: rgba(250, 204, 21, .5);  color: #fef9c3; }
    .u4 .alert-danger-custom  { background: rgba(248, 113, 113, .13); border-color: rgba(248, 113, 113, .5); color: #fee2e2; }

    /* ── Código ── */
    .u4 code {
        background: rgba(192, 132, 252, .18); color: #f5d0fe;
        padding: 2px 8px; border-radius: 6px; font-size: .86rem;
        font-family: 'Cascadia Code', Consolas, Monaco, monospace; word-wrap: break-word;
    }
    .u4 .u4-code { margin: 1rem 0; border: 1px solid var(--line); border-radius: .8rem; overflow: hidden; background: var(--code-bg); }
    .u4 .u4-codebar { display: flex; justify-content: space-between; align-items: center; padding: .5rem .9rem; background: #1b1430; border-bottom: 1px solid var(--line); }
    .u4 .u4-dots i { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 6px; background: #f87171; }
    .u4 .u4-dots i:nth-child(2) { background: #facc15; }
    .u4 .u4-dots i:nth-child(3) { background: #4ade80; }
    .u4 .u4-copy {
        background: rgba(192, 132, 252, .15); color: #f3e8ff; border: 1px solid var(--line);
        border-radius: .5rem; font-size: .75rem; padding: .2rem .7rem; cursor: pointer; transition: all .2s;
    }
    .u4 .u4-copy:hover { background: rgba(192, 132, 252, .3); }
    .u4 .u4-copy.ok { background: #16a34a; border-color: #16a34a; color: #fff; }
    .u4 pre { margin: 0; overflow-x: auto; }
    .u4 .u4-code pre code { border: 0; border-radius: 0; }
    .u4 pre code {
        display: block; padding: 1.1rem 1.25rem; background: var(--code-bg); color: #ede9fe;
        font-size: .85rem; line-height: 1.65; white-space: pre; border-radius: .8rem; border: 1px solid var(--line);
    }
    .u4 kbd {
        display: inline-block; background: var(--code-bg); color: #f5d0fe; border: 1px solid var(--line);
        border-bottom-width: 3px; padding: .3rem .8rem; border-radius: .45rem;
        font-family: 'Cascadia Code', Consolas, monospace; font-size: .86rem; margin: .25rem 0;
    }

    /* ── Tablas ── */
    .u4 table {
        width: 100%; margin: 1.1rem 0; border-collapse: separate; border-spacing: 0;
        border: 1px solid var(--line); border-radius: .8rem; overflow: hidden;
    }
    .u4 table th, .u4 table td { padding: .75rem 1rem; text-align: left; border-bottom: 1px solid var(--line); border-right: 1px solid var(--line); }
    .u4 table :is(th, td):last-child { border-right: 0; }
    .u4 table tbody tr:last-child td { border-bottom: 0; }
    .u4 table th { background: rgba(139, 92, 246, .3); color: #fff !important; font-weight: 700; font-size: .85rem; letter-spacing: .02em; }
    .u4 table tbody tr:nth-child(even) td { background: rgba(255, 255, 255, .035); }
    .u4 table tbody tr:hover td { background: rgba(192, 132, 252, .1); }

    /* ── Etiquetas ── */
    .u4 .tag { display: inline-block; padding: .22rem .8rem; border-radius: 999px; font-size: .84rem; font-weight: 500; margin: .2rem; border: 1px solid transparent; }
    .u4 .tag.teal   { background: rgba(45, 212, 191, .16);  color: #99f6e4; border-color: rgba(45, 212, 191, .35); }
    .u4 .tag.blue   { background: rgba(96, 165, 250, .16);  color: #bfdbfe; border-color: rgba(96, 165, 250, .35); }
    .u4 .tag.purple { background: rgba(192, 132, 252, .2);  color: #e9d5ff; border-color: rgba(192, 132, 252, .4); }
    .u4 .tag.orange { background: rgba(251, 146, 60, .16);  color: #fed7aa; border-color: rgba(251, 146, 60, .35); }

    /* ── Caja "Tu CV" ── */
    .u4 .cv-box {
        border: 2px dashed rgba(192, 132, 252, .55); border-radius: .9rem;
        padding: 1.1rem 1.4rem; margin: 1.25rem 0;
        background: linear-gradient(135deg, rgba(192, 132, 252, .1), rgba(217, 70, 239, .05));
    }

    /* ── Botón subir ── */
    .u4-top {
        position: fixed; right: 22px; bottom: 22px; z-index: 1900; width: 46px; height: 46px; border: 0; border-radius: 50%;
        background: linear-gradient(135deg, var(--p1), var(--p2)); color: #fff; font-size: 1.2rem; cursor: pointer;
        box-shadow: 0 8px 20px rgba(139, 92, 246, .5); opacity: 0; pointer-events: none; transition: all .25s;
    }
    .u4-top.show { opacity: 1; pointer-events: auto; }
    .u4-top:hover { transform: translateY(-3px); }

    /* ── Responsive ── */
    @media (max-width: 992px) {
        .u4 .card-body, .u4 .card-header { padding: 1.2rem; }
        .u4 table { display: block; overflow-x: auto; }
        .u4 pre code { font-size: .8rem; }
    }
    @media (max-width: 576px) {
        .u4 .u4-hero h1 { font-size: 1.5rem; }
        .u4 pre code { padding: 1rem; font-size: .75rem; }
    }

    /* ── Impresión ── */
    @media print {
        .u4-progress, .u4-top, .u4-codebar, .u4 .btn { display: none !important; }
        .u4 { --text: #111; --muted: #444; --head: #3b0764; --line: #ccc; --code-bg: #f4f1fa; }
        .u4 .card, .u4 .u4-hero, .u4 .index-card { background: #fff !important; box-shadow: none; }
        .u4 .u4-hero h1, .u4 .u4-hero .u4-sub, .u4 .u4-kicker, .u4 .u4-chip { color: #111 !important; }
        .u4 .alert-custom, .u4 .alert-custom * { color: #111 !important; }
        .u4 code, .u4 kbd, .u4 pre code { color: #111 !important; background: #eee; }
        .u4 table th { color: #111 !important; background: #e8e1f5; }
        .u4 pre code { white-space: pre-wrap; }
    }
</style>

<div class="u4">

    <div class="u4-progress"><span id="u4Bar"></span></div>
    <button type="button" class="u4-top" id="u4Top" aria-label="Volver arriba">↑</button>

    {{-- 📌 Encabezado --}}
    <div class="card u4-hero">
        <div class="card-body position-relative">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">
                <div>
                    <div class="u4-kicker">Unidad 4 · Portafolio profesional</div>
                    <h1>📘 Diseño y Funcionalidades</h1>
                    <p class="u4-sub">Convierte tu CV en un sitio web real con Tailwind CSS, panel privado, subida de archivos y formulario de contacto.</p>
                    <div>
                        <span class="u4-chip">🎨 Tailwind CSS</span>
                        <span class="u4-chip">📤 Subida de archivos</span>
                        <span class="u4-chip">🔐 Autenticación</span>
                        <span class="u4-chip">👤 Sobre mí</span>
                        <span class="u4-chip">🧠 Habilidades</span>
                        <span class="u4-chip">✉️ Contacto</span>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('temario') }}" class="btn btn-light">
                        <i class="bi bi-arrow-left me-1"></i> Volver
                    </a>
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- 📌 Integración con el CV --}}
    <div class="alert-custom alert-info-custom mb-4" style="border-left: 4px solid #2563eb; background: #eff6ff; color: #1e40af; border-radius: 0.5rem; padding: 1rem 1.25rem;">
        <strong style="font-size: 1.05rem;">📌 Todo el ejemplo usa el CV real de Alicia Ramírez Cruz — Ingeniera en Software.</strong>
        <p class="mb-0 mt-1">Cada sección del portafolio web nace de un bloque de tu CV: <em>Contacto & Info</em>, <em>Educación</em>, <em>Tecnologías & Stack</em>, <em>Competencias</em>, <em>Certificaciones</em>, <em>Sobre mí</em> y <em>Experiencia Profesional</em>. Al terminar la unidad tendrás tu CV convertido en un sitio web que puedes compartir en LinkedIn.</p>
    </div>

    <div class="alert-custom alert-warning-custom" style="border-left: 4px solid #ca8a04; background: #fefce8; color: #854d0e; border-radius: 0.5rem; padding: 1rem 1.25rem;">
        <strong style="font-size: 1.05rem;">ℹ️ Bootstrap vs Tailwind:</strong> este panel de control usa Bootstrap, pero <strong>tu portafolio público</strong> se construye con Tailwind CSS (viene incluido en los proyectos nuevos de Laravel). Son dos capas separadas: el panel es para estudiar, el portafolio es lo que verá el mundo.
    </div>

    {{-- 📋 Índice --}}
    <div class="card">
        <div class="card-body">
            <h5 class="fw-semibold mb-3">📋 Temario de la unidad</h5>
            <div class="row g-3">
                @php
                    $indice = [
                        1 => 'Tailwind CSS: diseño responsivo',
                        2 => 'Subida de imágenes y archivos',
                        3 => 'Autenticación: inicio y cierre de sesión',
                        4 => 'Sección: Sobre mí',
                        5 => 'Sección: Experiencia y educación',
                        6 => 'Sección: Habilidades',
                        7 => 'Sección: Contacto',
                        8 => 'Darte a conocer: SEO y publicación',
                        9 => 'Resumen y errores comunes',
                    ];
                @endphp
                @foreach($indice as $num => $titulo)
                    <div class="col-6 col-md-4">
                        <a href="#seccion{{ $num }}" class="d-block p-3 rounded text-decoration-none index-card text-center">
                            <span class="fw-bold text-primary d-block h5 mb-1">{{ $num }}</span>
                            <span>{{ $titulo }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 1️⃣ Tailwind CSS --}}
    {{-- ============================================================ --}}
    <div id="seccion1" class="card">
        <div class="card-header">
            <h4 class="fw-bold text-primary mb-1">1️⃣ Tailwind CSS: Diseño totalmente responsivo</h4>
        </div>
        <div class="card-body">

            <h6 class="fw-semibold mb-2">📌 1.1 ¿Qué es Tailwind CSS?</h6>
            <p>Es un framework de CSS <strong>utilitario</strong>: en lugar de escribir reglas en un archivo CSS, aplicas <strong>clases pequeñas directamente en el HTML</strong>, y cada clase hace una sola cosa (<code>p-6</code> = padding, <code>text-white</code> = color de texto, <code>rounded-lg</code> = esquinas redondeadas).</p>
            <table>
                <thead><tr><th>CSS tradicional</th><th>Tailwind</th></tr></thead>
                <tbody>
                    <tr>
                        <td>Inventas un nombre (<code>.tarjeta</code>), lo defines en otro archivo y lo enlazas</td>
                        <td>Escribes las clases en el mismo elemento y ves el resultado al instante</td>
                    </tr>
                    <tr>
                        <td>El CSS crece con cada proyecto</td>
                        <td>Solo se genera el CSS de las clases que realmente usas (archivo final muy pequeño)</td>
                    </tr>
                    <tr>
                        <td>Los media queries se escriben a mano</td>
                        <td>Prefijos <code>md:</code> y <code>lg:</code> directamente en la clase</td>
                    </tr>
                </tbody>
            </table>

            <div class="section-card bg-green">
                <h6>✅ 1.2 Instalación y verificación en tu proyecto</h6>
                <p>Los proyectos nuevos de Laravel (11 y 12) ya incluyen Tailwind con Vite. Solo instala las dependencias y deja el compilador corriendo:</p>
                <kbd>npm install</kbd><br>
                <kbd>npm run dev</kbd>
                <p class="small mt-2">⚡ Mantén <code>npm run dev</code> abierto en una terminal aparte: recompila cada vez que guardas. Para producción usa <code>npm run build</code>.</p>

                <p class="mt-3">Archivo <code>resources/css/app.css</code>:</p>
@verbatim
<pre><code>@import 'tailwindcss';

@source '../views/**/*.blade.php';</code></pre>
@endverbatim

                <p class="mt-2">Y en el <code>&lt;head&gt;</code> de tu layout, una sola línea carga CSS y JS:</p>
@verbatim
<pre><code>@vite(['resources/css/app.css', 'resources/js/app.js'])</code></pre>
@endverbatim
                <p class="small">Si ves la página sin estilos: (1) ¿está corriendo <code>npm run dev</code>? (2) ¿existe el <code>@@vite</code> en el layout? (3) ¿la clase existe en Tailwind (revisa la ortografía)?  En Laravel 10 o anterior, Tailwind se configura con <code>tailwind.config.js</code> en vez de <code>@import</code>.</p>
            </div>

            <h6 class="fw-semibold mt-4 mb-2">🎨 1.3 Clases utilitarias esenciales</h6>
            <table>
                <thead><tr><th>Categoría</th><th>Clases</th><th>Qué hacen</th></tr></thead>
                <tbody>
                    <tr><td>Espaciado</td><td><code>p-6</code> <code>px-4</code> <code>mt-8</code> <code>gap-4</code> <code>space-y-2</code></td><td>Padding, margen y separación (cada unidad = 0.25rem)</td></tr>
                    <tr><td>Color</td><td><code>bg-teal-600</code> <code>text-white</code> <code>border-teal-300</code></td><td>Fondo, texto y borde (paleta 50–950)</td></tr>
                    <tr><td>Tipografía</td><td><code>text-4xl</code> <code>font-bold</code> <code>tracking-wide</code> <code>uppercase</code></td><td>Tamaño, grosor, espaciado de letras y mayúsculas</td></tr>
                    <tr><td>Bordes y sombras</td><td><code>rounded-lg</code> <code>rounded-full</code> <code>border</code> <code>shadow-md</code></td><td>Esquinas, bordes, sombras</td></tr>
                    <tr><td>Tamaño</td><td><code>w-full</code> <code>h-40</code> <code>max-w-3xl</code> <code>min-h-screen</code></td><td>Ancho, alto y límites</td></tr>
                    <tr><td>Flexbox</td><td><code>flex</code> <code>items-center</code> <code>justify-between</code> <code>flex-wrap</code></td><td>Alinear elementos en fila/columna</td></tr>
                    <tr><td>Grid</td><td><code>grid</code> <code>grid-cols-3</code> <code>col-span-2</code></td><td>Cuadrícula de columnas</td></tr>
                    <tr><td>Imágenes</td><td><code>object-cover</code> <code>aspect-square</code></td><td>Recortar sin deformar</td></tr>
                </tbody>
            </table>

            <p><strong>Ejemplo con tus datos — tarjeta de presentación:</strong></p>
@verbatim
<pre><code>&lt;div class="max-w-md rounded-2xl bg-white p-6 shadow-lg"&gt;
    &lt;h1 class="text-3xl font-bold uppercase tracking-wide text-gray-800"&gt;
        Alicia Ramírez Cruz
    &lt;/h1&gt;
    &lt;p class="mt-1 text-lg text-teal-600"&gt;Ingeniera en Software&lt;/p&gt;
    &lt;p class="mt-4 text-gray-600"&gt;Desarrollo de software, bases de datos y análisis de datos.&lt;/p&gt;
&lt;/div&gt;</code></pre>
@endverbatim

            <h6 class="fw-semibold mt-4 mb-2">📱 1.4 Responsividad — diseño "móvil primero"</h6>
            <p>Diseñas primero para el celular (sin prefijo) y vas <strong>agregando</strong> cambios para pantallas más grandes con prefijos:</p>
            <table>
                <thead><tr><th>Prefijo</th><th>Se aplica desde</th><th>Dispositivo típico</th></tr></thead>
                <tbody>
                    <tr><td><em>(sin prefijo)</em></td><td>0 px</td><td>Celular</td></tr>
                    <tr><td><code>sm:</code></td><td>640 px</td><td>Celular grande</td></tr>
                    <tr><td><code>md:</code></td><td>768 px</td><td>Tableta</td></tr>
                    <tr><td><code>lg:</code></td><td>1024 px</td><td>Laptop / escritorio</td></tr>
                    <tr><td><code>xl:</code></td><td>1280 px</td><td>Pantalla grande</td></tr>
                </tbody>
            </table>
@verbatim
<pre><code>&lt;!-- 1 columna en celular → 2 en tableta → 3 en escritorio --&gt;
&lt;div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3"&gt;
    &lt;div class="rounded-lg bg-teal-50 p-4"&gt;Lenguajes&lt;/div&gt;
    &lt;div class="rounded-lg bg-teal-50 p-4"&gt;Bases de datos&lt;/div&gt;
    &lt;div class="rounded-lg bg-teal-50 p-4"&gt;Nube y contenedores&lt;/div&gt;
&lt;/div&gt;

&lt;!-- Texto que crece con la pantalla --&gt;
&lt;h1 class="text-2xl font-bold md:text-4xl lg:text-5xl"&gt;Alicia Ramírez Cruz&lt;/h1&gt;

&lt;!-- Menú oculto en celular, visible en escritorio --&gt;
&lt;nav class="hidden lg:flex gap-6"&gt;...&lt;/nav&gt;</code></pre>
@endverbatim

            <h6 class="fw-semibold mt-4 mb-2">🖱️ 1.5 Estados y modo oscuro</h6>
@verbatim
<pre><code>&lt;!-- hover, focus y transición suave --&gt;
&lt;a href="#contacto"
   class="rounded-lg bg-teal-600 px-6 py-3 font-semibold text-white
          transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-400"&gt;
    Contáctame
&lt;/a&gt;

&lt;!-- Modo oscuro: dark: aplica cuando el sistema del visitante está en oscuro --&gt;
&lt;section class="bg-white text-gray-800 dark:bg-gray-900 dark:text-gray-100"&gt;...&lt;/section&gt;</code></pre>
@endverbatim

            <h6 class="fw-semibold mt-4 mb-2">🎨 1.6 Personaliza el tema con los colores de tu CV</h6>
            <p>Tu CV usa un verde azulado (teal) y una tipografía limpia. Defínelos una vez y úsalos en todo el sitio como <code>bg-marca</code>, <code>text-marca</code>…</p>
@verbatim
<pre><code>/* resources/css/app.css */
@import 'tailwindcss';

@theme {
    --color-marca: #2bb5ab;          /* verde azulado del CV */
    --color-marca-oscuro: #0f766e;
    --font-sans: 'Poppins', ui-sans-serif, system-ui, sans-serif;
}</code></pre>
@endverbatim

            <h6 class="fw-semibold mt-4 mb-2">🧩 1.7 Componentes Blade reutilizables</h6>
            <p>Tu CV repite el mismo "encabezado de sección" (barra gris con texto en mayúsculas: <em>SOBRE MÍ</em>, <em>EXPERIENCIA PROFESIONAL Y PROYECTOS</em>…). Lo convertimos en un componente:</p>
            <kbd>php artisan make:component TituloSeccion --view</kbd>
@verbatim
<pre><code>{{-- resources/views/components/titulo-seccion.blade.php --}}
@props(['claro' =&gt; false])

&lt;h2 {{ $attributes-&gt;class([
        'mb-4 px-3 py-1 text-xl font-semibold uppercase tracking-wider',
        'bg-white/20 text-white' =&gt; $claro,       {{-- para la columna verde --}}
        'bg-slate-200 text-slate-700' =&gt; ! $claro, {{-- para la columna blanca --}}
    ]) }}&gt;
    {{ $slot }}
&lt;/h2&gt;

{{-- Uso --}}
&lt;x-titulo-seccion&gt;Sobre mí&lt;/x-titulo-seccion&gt;
&lt;x-titulo-seccion :claro="true"&gt;Contacto &amp; Info&lt;/x-titulo-seccion&gt;</code></pre>
@endverbatim

            <div class="cv-box">
                <h6>📄 1.8 Tu CV como layout: columna verde + columna blanca</h6>
                <p class="mb-2">Tu CV tiene una <strong>barra lateral verde (1/3)</strong> con contacto, educación, tecnologías, competencias y certificaciones, y una <strong>columna principal (2/3)</strong> con "Sobre mí" y "Experiencia". En Tailwind es un grid de 3 columnas que en celular se apila:</p>
@verbatim
<pre><code>{{-- resources/views/portafolio/index.blade.php --}}
@extends('layouts.portafolio')

@section('content')
&lt;div class="grid min-h-screen grid-cols-1 lg:grid-cols-3"&gt;

    {{-- ▓ Columna izquierda (verde) --}}
    &lt;aside class="space-y-8 bg-marca p-8 text-white"&gt;
        @include('portafolio.partials.foto')
        @include('portafolio.partials.contacto')
        @include('portafolio.partials.educacion')
        @include('portafolio.partials.habilidades')
    &lt;/aside&gt;

    {{-- ░ Columna derecha (blanca) --}}
    &lt;main class="space-y-10 bg-white p-8 text-gray-800 lg:col-span-2"&gt;
        @include('portafolio.partials.sobre-mi')
        @include('portafolio.partials.experiencia')
        @include('portafolio.partials.formulario-contacto')
    &lt;/main&gt;

&lt;/div&gt;
@endsection</code></pre>
@endverbatim
                <p class="small mb-0">En las secciones 4 a 7 llenamos cada <code>partial</code> con datos reales de tu CV.</p>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 2️⃣ Subida de imágenes --}}
    {{-- ============================================================ --}}
    <div id="seccion2" class="card">
        <div class="card-header">
            <h4 class="fw-bold text-primary mb-1">2️⃣ Subida de imágenes y archivos al servidor</h4>
        </div>
        <div class="card-body">

            <p>Tu CV tiene una <strong>foto de perfil</strong>; tu portafolio también debe tenerla, y además un botón para <strong>descargar el CV en PDF</strong>. Para eso necesitamos guardar archivos de forma segura.</p>

            <h6 class="fw-semibold mt-3 mb-2">📍 2.1 ¿Dónde se guardan los archivos?</h6>
            <table>
                <thead><tr><th>Disco</th><th>Carpeta real</th><th>¿Público?</th><th>Úsalo para</th></tr></thead>
                <tbody>
                    <tr><td><code>local</code></td><td><code>storage/app/private</code></td><td>❌ No</td><td>Documentos privados</td></tr>
                    <tr><td><code>public</code></td><td><code>storage/app/public</code></td><td>✅ Con <code>storage:link</code></td><td>Foto de perfil, imágenes, CV público</td></tr>
                </tbody>
            </table>
            <kbd>php artisan storage:link</kbd>
            <p class="small mt-2">Crea el acceso directo <code>public/storage → storage/app/public</code>. Solo se ejecuta una vez.</p>

            <div class="section-card bg-green">
                <h6>✅ 2.2 Base de datos del perfil</h6>
                <kbd>php artisan make:model Perfil -m</kbd>
                <div class="alert-custom alert-warning-custom">
                    <strong>⚠️ Plurales en español:</strong> Laravel pluraliza en inglés, así que <code>Perfil</code> buscaría la tabla <code>perfils</code> y <code>Habilidad</code> buscaría <code>habilidads</code>. Define siempre <code>protected $table</code> en el modelo y usa el mismo nombre en la migración.
                </div>
@verbatim
<pre><code>// database/migrations/xxxx_create_perfiles_table.php
public function up(): void
{
    Schema::create('perfiles', function (Blueprint $table) {
        $table-&gt;id();
        $table-&gt;string('nombre');
        $table-&gt;string('titulo');                 // Ingeniera en Software
        $table-&gt;text('resumen');                  // Sobre mí
        $table-&gt;string('foto')-&gt;nullable();       // ruta de la imagen
        $table-&gt;string('cv_pdf')-&gt;nullable();     // ruta del PDF
        $table-&gt;string('email');
        $table-&gt;string('telefono')-&gt;nullable();
        $table-&gt;string('ubicacion')-&gt;nullable();
        $table-&gt;string('linkedin')-&gt;nullable();
        $table-&gt;string('github')-&gt;nullable();
        $table-&gt;string('ingles')-&gt;nullable();
        $table-&gt;timestamps();
    });
}</code></pre>

<pre><code>// app/Models/Perfil.php
namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    protected $table = 'perfiles';

    protected $fillable = [
        'nombre', 'titulo', 'resumen', 'foto', 'cv_pdf',
        'email', 'telefono', 'ubicacion', 'linkedin', 'github', 'ingles',
    ];

    // $perfil-&gt;foto_url devuelve la URL pública o una imagen por defecto
    protected function fotoUrl(): Attribute
    {
        return Attribute::get(fn () =&gt; $this-&gt;foto
            ? asset('storage/' . $this-&gt;foto)
            : asset('img/avatar.png'));
    }
}</code></pre>
@endverbatim
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 2.3 Controlador: subir, reemplazar y validar</h6>
                <kbd>php artisan make:controller Admin/PerfilController</kbd>
@verbatim
<pre><code>namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perfil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerfilController extends Controller
{
    public function edit()
    {
        $perfil = Perfil::firstOrFail();
        return view('admin.perfil.edit', compact('perfil'));
    }

    public function update(Request $request)
    {
        $perfil = Perfil::firstOrFail();

        $data = $request-&gt;validate([
            'nombre'    =&gt; 'required|string|max:255',
            'titulo'    =&gt; 'required|string|max:255',
            'resumen'   =&gt; 'required|string|min:50',
            'email'     =&gt; 'required|email',
            'telefono'  =&gt; 'nullable|string|max:20',
            'ubicacion' =&gt; 'nullable|string|max:255',
            'linkedin'  =&gt; 'nullable|url',
            'github'    =&gt; 'nullable|url',
            // Foto: imagen real, máx. 2 MB, mínimo 300x300 px
            'foto'      =&gt; 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=300,min_height=300',
            // CV: solo PDF, máx. 5 MB
            'cv'        =&gt; 'nullable|file|mimes:pdf|max:5120',
        ]);

        // 📷 Foto: borrar la anterior y guardar la nueva
        if ($request-&gt;hasFile('foto')) {
            if ($perfil-&gt;foto) {
                Storage::disk('public')-&gt;delete($perfil-&gt;foto);
            }
            // store() genera un nombre aleatorio seguro (nunca uses el nombre original)
            $data['foto'] = $request-&gt;file('foto')-&gt;store('perfil', 'public');
        }

        // 📄 CV en PDF
        if ($request-&gt;hasFile('cv')) {
            if ($perfil-&gt;cv_pdf) {
                Storage::disk('public')-&gt;delete($perfil-&gt;cv_pdf);
            }
            $data['cv_pdf'] = $request-&gt;file('cv')-&gt;storeAs('cv', 'CV-Alicia-Ramirez-Cruz.pdf', 'public');
        }

        unset($data['cv']);          // 'cv' no es columna; la columna es cv_pdf
        $perfil-&gt;update($data);

        return back()-&gt;with('exito', '¡Perfil actualizado correctamente!');
    }
}</code></pre>
@endverbatim
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 2.4 Formulario con vista previa de la foto</h6>
@verbatim
<pre><code>{{-- resources/views/admin/perfil/edit.blade.php --}}
&lt;form action="{{ route('admin.perfil.update') }}" method="POST" enctype="multipart/form-data"
      class="mx-auto max-w-2xl space-y-6 rounded-xl bg-white p-6 shadow"&gt;
    @csrf
    @method('PUT')

    &lt;div class="flex items-center gap-4"&gt;
        &lt;img id="preview" src="{{ $perfil-&gt;foto_url }}" alt="Foto actual"
             class="h-24 w-24 rounded-full object-cover ring-4 ring-teal-100"&gt;
        &lt;div&gt;
            &lt;label class="block text-sm font-medium text-gray-700"&gt;Foto de perfil&lt;/label&gt;
            &lt;input type="file" name="foto" accept="image/*"
                   onchange="document.getElementById('preview').src = URL.createObjectURL(this.files[0])"
                   class="mt-1 text-sm"&gt;
            @error('foto') &lt;p class="mt-1 text-sm text-red-600"&gt;{{ $message }}&lt;/p&gt; @enderror
        &lt;/div&gt;
    &lt;/div&gt;

    &lt;div&gt;
        &lt;label class="block text-sm font-medium text-gray-700"&gt;Currículum (PDF)&lt;/label&gt;
        &lt;input type="file" name="cv" accept="application/pdf" class="mt-1 text-sm"&gt;
        @error('cv') &lt;p class="mt-1 text-sm text-red-600"&gt;{{ $message }}&lt;/p&gt; @enderror
    &lt;/div&gt;

    {{-- ...resto de campos: nombre, titulo, resumen, email... --}}

    &lt;button class="rounded-lg bg-teal-600 px-6 py-2 font-semibold text-white hover:bg-teal-700"&gt;
        Guardar cambios
    &lt;/button&gt;
&lt;/form&gt;</code></pre>
@endverbatim
                <p class="small">💡 <code>onchange</code> + <code>URL.createObjectURL</code> muestra la foto elegida <em>antes</em> de enviarla, sin recargar la página.</p>
            </div>

            <h6 class="fw-semibold mt-4 mb-2">🔒 2.5 Seguridad al subir archivos</h6>
            <ul>
                <li><strong>Valida siempre</strong> tipo (<code>image</code>, <code>mimes</code>) y tamaño (<code>max</code>): Laravel verifica el contenido real, no solo la extensión.</li>
                <li><strong>No uses el nombre original</strong> que envía el usuario; <code>store()</code> genera uno aleatorio y evita sobrescrituras y rutas maliciosas.</li>
                <li><strong>Nunca permitas</strong> <code>.php</code>, <code>.exe</code> ni <code>.svg</code> sin sanitizar.</li>
                <li><strong>Guarda solo la ruta</strong> en la base de datos, no el archivo.</li>
                <li>Si el límite de PHP es menor al <code>max</code> de Laravel, sube <code>upload_max_filesize</code> y <code>post_max_size</code> en <code>php.ini</code>.</li>
            </ul>

            <p class="mt-3"><strong>Botón "Descargar CV"</strong> en tu portafolio:</p>
@verbatim
<pre><code>// routes/web.php
Route::get('/cv/descargar', function () {
    $perfil = \App\Models\Perfil::firstOrFail();
    abort_unless($perfil-&gt;cv_pdf, 404);

    return Storage::disk('public')-&gt;download($perfil-&gt;cv_pdf, 'CV-Alicia-Ramirez-Cruz.pdf');
})-&gt;name('cv.descargar');

{{-- En la vista --}}
@if($perfil-&gt;cv_pdf)
    &lt;a href="{{ route('cv.descargar') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-5 py-2 text-white hover:bg-teal-700"&gt;
        ⬇️ Descargar CV
    &lt;/a&gt;
@endif</code></pre>
@endverbatim
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 3️⃣ Autenticación --}}
    {{-- ============================================================ --}}
    <div id="seccion3" class="card">
        <div class="card-header">
            <h4 class="fw-bold text-primary mb-1">3️⃣ Autenticación: inicio y cierre de sesión</h4>
        </div>
        <div class="card-body">

            <p>Tu portafolio es <strong>público</strong> (cualquiera lo ve), pero el panel para editar tu foto, habilidades y mensajes debe ser <strong>solo tuyo</strong>. Eso es autenticación: comprobar <em>quién eres</em> antes de dejarte entrar.</p>

            <table>
                <thead><tr><th>Concepto</th><th>Significa</th><th>Ejemplo</th></tr></thead>
                <tbody>
                    <tr><td>Autenticación</td><td>¿Quién eres?</td><td>Iniciar sesión con correo y contraseña</td></tr>
                    <tr><td>Autorización</td><td>¿Qué puedes hacer?</td><td>Solo la dueña edita el perfil</td></tr>
                    <tr><td>Middleware</td><td>Guardia que revisa antes de entrar a una ruta</td><td><code>auth</code> bloquea a visitantes</td></tr>
                    <tr><td>Sesión</td><td>Laravel recuerda que ya iniciaste</td><td>Cookie cifrada</td></tr>
                </tbody>
            </table>

            <div class="section-card bg-green">
                <h6>✅ 3.1 Instalación rápida con Laravel Breeze</h6>
                <p>Breeze genera login, registro, recuperar contraseña y cierre de sesión ya diseñados con Tailwind:</p>
                <kbd>composer require laravel/breeze --dev</kbd><br>
                <kbd>php artisan breeze:install blade</kbd><br>
                <kbd>php artisan migrate</kbd><br>
                <kbd>npm install &amp;&amp; npm run dev</kbd>
                <p class="small mt-2">Rutas creadas: <code>/login</code>, <code>/logout</code> (POST), <code>/register</code>, <code>/dashboard</code>, <code>/profile</code>. Se definen en <code>routes/auth.php</code>. Los kits de inicio de Laravel 12 (<code>laravel new</code>) ofrecen lo mismo.</p>
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 3.2 Crea tu usuario (y cierra el registro público)</h6>
                <p>En un portafolio personal <strong>solo tú</strong> debes poder entrar, así que crea tu usuario con un seeder y desactiva las rutas de registro en <code>routes/auth.php</code> (comenta las rutas <code>register</code>).</p>
@verbatim
<pre><code>// database/seeders/UserSeeder.php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

public function run(): void
{
    User::updateOrCreate(
        ['email' =&gt; 'aliciaramirezru99@gmail.com'],
        [
            'name'     =&gt; 'Alicia Ramírez Cruz',
            'password' =&gt; Hash::make('CAMBIA-ESTA-CONTRASEÑA'),
        ]
    );
}</code></pre>
@endverbatim
                <p class="small">🔐 La contraseña <strong>nunca</strong> se guarda en texto plano: <code>Hash::make()</code> la convierte en un hash irreversible. Cambia la contraseña de ejemplo antes de publicar.</p>
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 3.3 Proteger rutas con el middleware <code>auth</code></h6>
@verbatim
<pre><code>// routes/web.php
use App\Http\Controllers\PortafolioController;
use App\Http\Controllers\Admin\{PerfilController, HabilidadController, ExperienciaController, MensajeController};

// 🌍 PÚBLICAS — cualquiera puede verlas
Route::get('/', [PortafolioController::class, 'index'])-&gt;name('inicio');
Route::post('/contacto', [PortafolioController::class, 'contacto'])
     -&gt;middleware('throttle:5,1')-&gt;name('contacto.enviar');

// 🔒 PRIVADAS — solo con sesión iniciada
Route::middleware('auth')-&gt;prefix('admin')-&gt;name('admin.')-&gt;group(function () {
    Route::get('/perfil', [PerfilController::class, 'edit'])-&gt;name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])-&gt;name('perfil.update');

    Route::resource('habilidades', HabilidadController::class)-&gt;parameters(['habilidades' =&gt; 'habilidad']);
    Route::resource('experiencias', ExperienciaController::class);
    Route::get('/mensajes', [MensajeController::class, 'index'])-&gt;name('mensajes.index');
});

require __DIR__.'/auth.php';</code></pre>
@endverbatim
                <p class="small">Si un visitante intenta entrar a <code>/admin/perfil</code>, Laravel lo redirige automáticamente a <code>/login</code>. Tras iniciar sesión lo devuelve a la página que quería.</p>
            </div>

            <div class="section-card bg-blue mt-4">
                <h6>🔷 3.4 ¿Cómo funciona por dentro? (login manual)</h6>
                <p>Breeze hace esto por ti; conocerlo te permite entenderlo y personalizarlo:</p>
@verbatim
<pre><code>use Illuminate\Support\Facades\Auth;

// ── INICIAR SESIÓN ──
public function login(Request $request)
{
    $credenciales = $request-&gt;validate([
        'email'    =&gt; 'required|email',
        'password' =&gt; 'required',
    ]);

    if (Auth::attempt($credenciales, $request-&gt;boolean('recordarme'))) {
        $request-&gt;session()-&gt;regenerate();      // 🔒 evita "session fixation"
        return redirect()-&gt;intended('/admin/perfil');
    }

    return back()-&gt;withErrors([
        'email' =&gt; 'Correo o contraseña incorrectos.',
    ])-&gt;onlyInput('email');
}

// ── CERRAR SESIÓN ──
public function logout(Request $request)
{
    Auth::logout();
    $request-&gt;session()-&gt;invalidate();          // destruye la sesión
    $request-&gt;session()-&gt;regenerateToken();     // nuevo token CSRF

    return redirect('/');
}</code></pre>
@endverbatim
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 3.5 Mostrar login / logout en la vista</h6>
@verbatim
<pre><code>{{-- Barra superior del portafolio --}}
&lt;nav class="flex items-center justify-between bg-gray-900 px-6 py-3 text-sm text-white"&gt;
    &lt;a href="{{ route('inicio') }}" class="font-semibold"&gt;Alicia Ramírez Cruz&lt;/a&gt;

    @auth
        &lt;div class="flex items-center gap-4"&gt;
            &lt;span&gt;Hola, {{ auth()-&gt;user()-&gt;name }}&lt;/span&gt;
            &lt;a href="{{ route('admin.perfil.edit') }}" class="hover:text-teal-300"&gt;Mi panel&lt;/a&gt;

            {{-- El cierre de sesión SIEMPRE es POST con @csrf --}}
            &lt;form method="POST" action="{{ route('logout') }}"&gt;
                @csrf
                &lt;button type="submit" class="rounded bg-red-600 px-3 py-1 hover:bg-red-700"&gt;
                    Cerrar sesión
                &lt;/button&gt;
            &lt;/form&gt;
        &lt;/div&gt;
    @endauth

    @guest
        &lt;a href="{{ route('login') }}" class="rounded bg-teal-600 px-3 py-1 hover:bg-teal-700"&gt;
            Iniciar sesión
        &lt;/a&gt;
    @endguest
&lt;/nav&gt;</code></pre>
@endverbatim
                <p class="small">⚠️ El logout es <code>POST</code> (no un enlace) para que nadie pueda cerrarte la sesión con una imagen o enlace malicioso.</p>
            </div>

            <div class="alert-custom alert-danger-custom">
                <strong>🔐 Buenas prácticas:</strong>
                <ul class="mb-0">
                    <li>Contraseñas largas; nunca las subas a GitHub (usa <code>.env</code>).</li>
                    <li>En producción: <code>APP_DEBUG=false</code> y HTTPS.</li>
                    <li>Laravel limita los intentos de login fallidos automáticamente (throttling).</li>
                    <li>Para varios usuarios con distintos permisos, estudia <em>Gates</em> y <em>Policies</em>.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 4️⃣ Sobre mí --}}
    {{-- ============================================================ --}}
    <div id="seccion4" class="card">
        <div class="card-header">
            <h4 class="fw-bold text-primary mb-1">4️⃣ Sección "Sobre mí"</h4>
        </div>
        <div class="card-body">

            <p>Es la primera impresión: quién eres, qué haces y qué te diferencia. Ya tienes el texto en tu CV; lo guardamos en la base de datos (tabla <code>perfiles</code>) para editarlo desde tu panel sin tocar código.</p>

            <div class="cv-box">
                <h6>📄 De tu CV al sitio web</h6>
                <p class="mb-1"><strong>Tu CV dice (SOBRE MÍ):</strong></p>
                <p class="small mb-0">Ingeniera en Software apasionada por el desarrollo de software, TI y la gestión avanzada de bases de datos. Se destaca por su enfoque creativo, actitud proactiva y compromiso con el trabajo en equipo para la resolución de problemas, con experiencia en algoritmos de análisis estadístico, arquitectura backend, optimización de bases de datos e infraestructura cloud.</p>
            </div>

            <div class="section-card bg-green">
                <h6>✅ 4.1 Seeder con tus datos reales</h6>
                <kbd>php artisan make:seeder PerfilSeeder</kbd>
@verbatim
<pre><code>use App\Models\Perfil;

public function run(): void
{
    Perfil::updateOrCreate(['email' =&gt; 'aliciaramirezru99@gmail.com'], [
        'nombre'    =&gt; 'Alicia Ramírez Cruz',
        'titulo'    =&gt; 'Ingeniera en Software',
        'resumen'   =&gt; 'Ingeniera en Software apasionada por el desarrollo de software, '
                     . 'TI y la gestión avanzada de bases de datos. Me destaco por mi enfoque '
                     . 'creativo, actitud proactiva y compromiso con el trabajo en equipo para '
                     . 'la resolución de problemas. Tengo experiencia en algoritmos de análisis '
                     . 'estadístico, arquitectura backend, optimización de bases de datos e '
                     . 'infraestructura cloud, y busco generar un impacto positivo en cada proyecto.',
        'telefono'  =&gt; '5531082397',
        'ubicacion' =&gt; 'Ecatepec de Morelos, Edo. de Méx.',
        'linkedin'  =&gt; 'https://www.linkedin.com/in/alicia-ramirez-cruz-440538227',
        'ingles'    =&gt; 'Competencia básica',
    ]);
}</code></pre>
@endverbatim
                <p class="small">Ejecuta: <kbd>php artisan db:seed --class=PerfilSeeder</kbd> &nbsp;(verifica que correo, teléfono y enlace de LinkedIn coincidan con los de tu CV).</p>
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 4.2 Controlador público</h6>
@verbatim
<pre><code>// app/Http/Controllers/PortafolioController.php
namespace App\Http\Controllers;

use App\Models\{Perfil, Experiencia, Habilidad};

class PortafolioController extends Controller
{
    public function index()
    {
        return view('portafolio.index', [
            'perfil'       =&gt; Perfil::firstOrFail(),
            'experiencias' =&gt; Experiencia::orderByDesc('inicio')-&gt;get()-&gt;groupBy('tipo'),
            'habilidades'  =&gt; Habilidad::orderBy('nombre')-&gt;get()-&gt;groupBy('categoria'),
        ]);
    }
}</code></pre>
@endverbatim
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 4.3 Vistas: foto, datos de contacto y "Sobre mí"</h6>
                <p><code>partials/foto.blade.php</code> — foto circular como en tu CV:</p>
@verbatim
<pre><code>&lt;div class="flex flex-col items-center text-center"&gt;
    &lt;img src="{{ $perfil-&gt;foto_url }}" alt="Foto de {{ $perfil-&gt;nombre }}"
         class="h-40 w-40 rounded-full border-4 border-white object-cover shadow-lg"&gt;
    &lt;h1 class="mt-4 text-2xl font-bold uppercase tracking-wide"&gt;{{ $perfil-&gt;nombre }}&lt;/h1&gt;
    &lt;p class="text-teal-100"&gt;{{ $perfil-&gt;titulo }}&lt;/p&gt;
&lt;/div&gt;</code></pre>
@endverbatim

                <p class="mt-2"><code>partials/contacto.blade.php</code> — bloque <em>CONTACTO &amp; INFO</em> de tu CV:</p>
@verbatim
<pre><code>&lt;section&gt;
    &lt;x-titulo-seccion :claro="true"&gt;Contacto &amp; Info&lt;/x-titulo-seccion&gt;

    &lt;ul class="space-y-3 text-sm"&gt;
        @if($perfil-&gt;telefono)
            &lt;li class="flex items-center gap-3"&gt;📞 &lt;a href="tel:{{ $perfil-&gt;telefono }}"&gt;{{ $perfil-&gt;telefono }}&lt;/a&gt;&lt;/li&gt;
        @endif
        &lt;li class="flex items-center gap-3"&gt;✉️ &lt;a href="mailto:{{ $perfil-&gt;email }}" class="break-all"&gt;{{ $perfil-&gt;email }}&lt;/a&gt;&lt;/li&gt;
        @if($perfil-&gt;ubicacion)
            &lt;li class="flex items-center gap-3"&gt;📍 {{ $perfil-&gt;ubicacion }}&lt;/li&gt;
        @endif
        @if($perfil-&gt;ingles)
            &lt;li class="flex items-center gap-3"&gt;🌐 Inglés: {{ $perfil-&gt;ingles }}&lt;/li&gt;
        @endif
        @if($perfil-&gt;linkedin)
            &lt;li class="flex items-center gap-3"&gt;💼
                &lt;a href="{{ $perfil-&gt;linkedin }}" target="_blank" rel="noopener" class="underline"&gt;LinkedIn&lt;/a&gt;
            &lt;/li&gt;
        @endif
    &lt;/ul&gt;

    @if($perfil-&gt;cv_pdf)
        &lt;a href="{{ route('cv.descargar') }}"
           class="mt-5 inline-block rounded-lg bg-white px-4 py-2 text-sm font-semibold text-teal-700 hover:bg-teal-50"&gt;
            ⬇️ Descargar CV
        &lt;/a&gt;
    @endif
&lt;/section&gt;</code></pre>
@endverbatim

                <p class="mt-2"><code>partials/sobre-mi.blade.php</code>:</p>
@verbatim
<pre><code>&lt;section id="sobre-mi"&gt;
    &lt;x-titulo-seccion&gt;Sobre mí&lt;/x-titulo-seccion&gt;
    &lt;p class="text-justify leading-relaxed text-gray-700"&gt;{{ $perfil-&gt;resumen }}&lt;/p&gt;
&lt;/section&gt;</code></pre>
@endverbatim
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 5️⃣ Experiencia y educación --}}
    {{-- ============================================================ --}}
    <div id="seccion5" class="card">
        <div class="card-header">
            <h4 class="fw-bold text-primary mb-1">5️⃣ Sección "Experiencia y educación"</h4>
        </div>
        <div class="card-body">

            <p>Es el bloque más importante para reclutadores. Tu CV lista 4 experiencias; las guardamos en una sola tabla <code>experiencias</code> con un campo <code>tipo</code> (<code>trabajo</code>, <code>servicio</code>, <code>educacion</code>) y una lista de logros.</p>

            <div class="section-card bg-green">
                <h6>✅ 5.1 Migración y modelo</h6>
                <kbd>php artisan make:model Experiencia -m</kbd>
@verbatim
<pre><code>Schema::create('experiencias', function (Blueprint $table) {
    $table-&gt;id();
    $table-&gt;enum('tipo', ['trabajo', 'servicio', 'educacion'])-&gt;default('trabajo');
    $table-&gt;string('puesto');
    $table-&gt;string('organizacion');
    $table-&gt;date('inicio');
    $table-&gt;date('fin')-&gt;nullable();          // null = "Actualidad"
    $table-&gt;json('logros')-&gt;nullable();       // lista de viñetas
    $table-&gt;timestamps();
});

// app/Models/Experiencia.php
class Experiencia extends Model
{
    protected $fillable = ['tipo', 'puesto', 'organizacion', 'inicio', 'fin', 'logros'];

    protected $casts = [
        'inicio' =&gt; 'date',
        'fin'    =&gt; 'date',
        'logros' =&gt; 'array',     // JSON ⇄ array de PHP automáticamente
    ];
}</code></pre>
@endverbatim
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 5.2 Seeder con tus experiencias del CV</h6>
@verbatim
<pre><code>use App\Models\Experiencia;

public function run(): void
{
    $items = [
        [
            'tipo' =&gt; 'trabajo',
            'puesto' =&gt; 'Ingeniera de Software / Análisis de Datos (Estadía Profesional)',
            'organizacion' =&gt; 'INABISA A.C. (Investigación Aplicada para el Bienestar Social y Ambiental)',
            'inicio' =&gt; '2026-02-01', 'fin' =&gt; '2026-06-30',
            'logros' =&gt; [
                'Proyecto de investigación (600 hrs): desarrollo e implementación de un algoritmo y código de programación para el análisis sistemático de datos extraídos de artículos científicos.',
                'Modelado estadístico: análisis de correlación y Análisis por Componentes Principales (PCA) para el procesamiento de información multidimensional.',
            ],
        ],
        [
            'tipo' =&gt; 'trabajo',
            'puesto' =&gt; 'Soporte Nivel 2 (Especializado en Bases de Datos)',
            'organizacion' =&gt; 'Base de Datos de Proveedores de ANAM',
            'inicio' =&gt; '2024-04-01', 'fin' =&gt; '2025-01-31',
            'logros' =&gt; [
                'Atención y resolución de tickets de bases de datos.',
                'Diagnóstico y corrección de fallas.',
                'Consultas y actualizaciones de bases de datos autorizadas.',
                'Monitoreo y mantenimiento de bases de datos.',
                'Comunicación con usuarios y escalamiento de casos.',
                'Respaldo y recuperación de información.',
                'Actualización de procedimientos y reportes.',
            ],
        ],
        [
            'tipo' =&gt; 'trabajo',
            'puesto' =&gt; 'Desarrolladora en proyectos personales / Freelance',
            'organizacion' =&gt; 'Sistema POS e Inventarios para Abarrotes y Ferretería',
            'inicio' =&gt; '2023-02-01', 'fin' =&gt; '2024-03-31',
            'logros' =&gt; [
                'Análisis de requerimientos, diseño relacional de BD y desarrollo de módulo POS con integración de hardware (básculas y lectoras de código de barras).',
                'Alertas de reabastecimiento en tiempo real.',
                'Pruebas de seguridad, gestión de usuarios, despliegue y capacitación del personal.',
            ],
        ],
        [
            'tipo' =&gt; 'servicio',
            'puesto' =&gt; 'Servicio Social',
            'organizacion' =&gt; 'Universidad Politécnica de Pachuca',
            'inicio' =&gt; '2023-09-01', 'fin' =&gt; '2024-05-31',
            'logros' =&gt; [
                'Gestión, digitalización y optimización de archivos e infraestructura documental institucional.',
            ],
        ],
        [
            'tipo' =&gt; 'educacion',
            'puesto' =&gt; 'Ingeniería en Software',
            'organizacion' =&gt; 'Universidad Politécnica de Pachuca',
            'inicio' =&gt; '2021-09-01', 'fin' =&gt; null,     // ajusta con tus fechas reales
            'logros' =&gt; [],
        ],
    ];

    foreach ($items as $item) {
        Experiencia::updateOrCreate(
            ['puesto' =&gt; $item['puesto'], 'organizacion' =&gt; $item['organizacion']],
            $item
        );
    }
}</code></pre>
@endverbatim
                <p class="small">📌 Las fechas de las 4 experiencias salen de tu CV; la fecha de inicio de la carrera es un ejemplo: ajústala con tus datos.</p>
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 5.3 Vista tipo "línea de tiempo"</h6>
@verbatim
<pre><code>{{-- partials/experiencia.blade.php --}}
&lt;section id="experiencia"&gt;
    &lt;x-titulo-seccion&gt;Experiencia profesional y proyectos&lt;/x-titulo-seccion&gt;

    &lt;div class="space-y-8 border-l-2 border-teal-200 pl-6"&gt;
        @foreach($experiencias-&gt;except('educacion')-&gt;flatten() as $exp)
            &lt;article class="relative"&gt;
                {{-- punto de la línea de tiempo --}}
                &lt;span class="absolute -left-[33px] top-1.5 h-4 w-4 rounded-full border-2 border-white bg-teal-500"&gt;&lt;/span&gt;

                &lt;p class="text-sm text-gray-500"&gt;
                    {{ $exp-&gt;inicio-&gt;translatedFormat('M Y') }} –
                    {{ $exp-&gt;fin ? $exp-&gt;fin-&gt;translatedFormat('M Y') : 'Actualidad' }}
                &lt;/p&gt;
                &lt;h3 class="text-lg font-semibold text-gray-800"&gt;{{ $exp-&gt;puesto }}&lt;/h3&gt;
                &lt;p class="text-teal-700"&gt;{{ $exp-&gt;organizacion }}&lt;/p&gt;

                @if($exp-&gt;logros)
                    &lt;ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-gray-700"&gt;
                        @foreach($exp-&gt;logros as $logro)
                            &lt;li&gt;{{ $logro }}&lt;/li&gt;
                        @endforeach
                    &lt;/ul&gt;
                @endif
            &lt;/article&gt;
        @endforeach
    &lt;/div&gt;
&lt;/section&gt;

{{-- partials/educacion.blade.php (columna verde) --}}
&lt;section&gt;
    &lt;x-titulo-seccion :claro="true"&gt;Educación&lt;/x-titulo-seccion&gt;
    @foreach($experiencias-&gt;get('educacion', collect()) as $edu)
        &lt;p class="text-sm font-semibold uppercase"&gt;{{ $edu-&gt;organizacion }}&lt;/p&gt;
        &lt;p class="text-sm text-teal-100"&gt;{{ $edu-&gt;puesto }}&lt;/p&gt;
    @endforeach
&lt;/section&gt;</code></pre>
@endverbatim
                <p class="small">💡 <code>translatedFormat('M Y')</code> muestra "feb 2023" en español; configura <code>APP_LOCALE=es</code> en tu <code>.env</code>. Tiene el mismo CRUD de la Unidad 3: <code>Route::resource('experiencias', ...)</code> dentro del grupo <code>auth</code>.</p>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 6️⃣ Habilidades --}}
    {{-- ============================================================ --}}
    <div id="seccion6" class="card">
        <div class="card-header">
            <h4 class="fw-bold text-primary mb-1">6️⃣ Sección "Habilidades"</h4>
        </div>
        <div class="card-body">

            <p>Tu CV organiza las habilidades en 5 grupos: <strong>Tecnologías &amp; Stack</strong> (lenguajes, bases de datos, nube y herramientas), <strong>Competencias</strong> y <strong>Certificaciones</strong>. Una sola tabla con un campo <code>categoria</code> sirve para todos.</p>

            <div class="cv-box">
                <h6>📄 Tu stack, tal como aparece en tu CV</h6>
                <p class="mb-1"><span class="tag teal">Java</span><span class="tag teal">JavaScript</span><span class="tag teal">CSS</span><span class="tag teal">PHP</span><span class="tag teal">C#</span><span class="tag teal">C++</span><span class="tag teal">Python</span><span class="tag teal">Kotlin</span><span class="tag teal">HTML</span> <span class="small">Lenguajes y desarrollo</span></p>
                <p class="mb-1"><span class="tag blue">MySQL</span><span class="tag blue">MongoDB (NoSQL)</span><span class="tag blue">Diseño de BD</span> <span class="small">Bases de datos</span></p>
                <p class="mb-1"><span class="tag purple">Docker</span><span class="tag purple">AWS</span><span class="tag purple">Microsoft Azure</span> <span class="small">Nube y contenedores</span></p>
                <p class="mb-0"><span class="tag orange">Cisco Packet Tracer</span><span class="tag orange">Word / Excel / PowerPoint</span><span class="tag orange">Minitab</span> <span class="small">Herramientas</span></p>
            </div>

            <div class="section-card bg-green">
                <h6>✅ 6.1 Modelo y migración</h6>
                <kbd>php artisan make:model Habilidad -m</kbd>
@verbatim
<pre><code>Schema::create('habilidades', function (Blueprint $table) {
    $table-&gt;id();
    $table-&gt;string('nombre');
    $table-&gt;string('categoria');                       // Lenguajes, Bases de datos, ...
    $table-&gt;unsignedTinyInteger('nivel')-&gt;nullable();  // 1 a 100 (opcional)
    $table-&gt;timestamps();
});

// app/Models/Habilidad.php
class Habilidad extends Model
{
    protected $table = 'habilidades';
    protected $fillable = ['nombre', 'categoria', 'nivel'];
}</code></pre>
@endverbatim
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 6.2 Seeder con el contenido de tu CV</h6>
@verbatim
<pre><code>use App\Models\Habilidad;

public function run(): void
{
    $catalogo = [
        'Lenguajes y desarrollo' =&gt; [
            'Java', 'JavaScript', 'CSS', 'PHP', 'C#', 'C++', 'Python', 'Kotlin', 'HTML',
            'Programación en Arduino', 'Desarrollo de Alexa Skills',
            'Diseño de interfaces UI/UX', 'Metodologías ágiles',
        ],
        'Bases de datos' =&gt; [
            'Diseño de bases de datos', 'MongoDB: optimización NoSQL', 'MySQL',
        ],
        'Nube y contenedores' =&gt; [
            'Docker', 'AWS', 'Microsoft Azure',
        ],
        'Herramientas' =&gt; [
            'Cisco Packet Tracer', 'Instalación de fibra óptica',
            'Word, Excel y PowerPoint', 'Minitab: análisis de datos',
            'Gestión de documentos', 'Calidad de servicio', 'Programación de producción',
        ],
        'Competencias' =&gt; [
            'Resolución creativa', 'Trabajo en equipo', 'Liderazgo y proactividad', 'Gestión documental',
        ],
        'Certificaciones' =&gt; [
            'Ciberseguridad para profesionales de negocios', 'Curso propedéutico IA',
            'Desarrollador Back-end y Front-end', 'Líderes educativos', 'Curador de datos',
            'Desarrollador de apps móviles', 'Tester / QA', 'Sitios web y apps',
            'Administrador de BD y servidores', 'Programador orientado a objetos',
            'Desarrollador de videojuegos', 'Liderazgo y ciudadanía global', 'Educación financiera',
        ],
    ];

    foreach ($catalogo as $categoria =&gt; $nombres) {
        foreach ($nombres as $nombre) {
            Habilidad::firstOrCreate(['nombre' =&gt; $nombre, 'categoria' =&gt; $categoria]);
        }
    }
}</code></pre>
@endverbatim
                <p class="small">El campo <code>nivel</code> queda vacío a propósito: asígnalo tú, con honestidad, desde tu panel.</p>
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 6.3 Vista agrupada por categoría</h6>
@verbatim
<pre><code>{{-- partials/habilidades.blade.php (columna verde) --}}
@foreach($habilidades as $categoria =&gt; $items)
    &lt;section&gt;
        &lt;x-titulo-seccion :claro="true"&gt;{{ $categoria }}&lt;/x-titulo-seccion&gt;

        {{-- Competencias y certificaciones: lista simple --}}
        @if(in_array($categoria, ['Competencias', 'Certificaciones']))
            &lt;ul class="list-disc space-y-1 pl-5 text-sm"&gt;
                @foreach($items as $h) &lt;li&gt;{{ $h-&gt;nombre }}&lt;/li&gt; @endforeach
            &lt;/ul&gt;

        {{-- Tecnologías: etiquetas, o barra si tiene nivel --}}
        @else
            &lt;div class="flex flex-wrap gap-2"&gt;
                @foreach($items-&gt;whereNull('nivel') as $h)
                    &lt;span class="rounded-full bg-white/20 px-3 py-1 text-xs"&gt;{{ $h-&gt;nombre }}&lt;/span&gt;
                @endforeach
            &lt;/div&gt;

            @foreach($items-&gt;whereNotNull('nivel') as $h)
                &lt;div class="mt-3"&gt;
                    &lt;div class="flex justify-between text-xs"&gt;&lt;span&gt;{{ $h-&gt;nombre }}&lt;/span&gt;&lt;span&gt;{{ $h-&gt;nivel }}%&lt;/span&gt;&lt;/div&gt;
                    &lt;div class="mt-1 h-2 rounded-full bg-white/20"&gt;
                        &lt;div class="h-2 rounded-full bg-white" style="width: {{ $h-&gt;nivel }}%"&gt;&lt;/div&gt;
                    &lt;/div&gt;
                &lt;/div&gt;
            @endforeach
        @endif
    &lt;/section&gt;
@endforeach</code></pre>
@endverbatim
                <p class="small">💡 <code>groupBy('categoria')</code> (en el controlador) convierte la lista en grupos; <code>whereNull</code> / <code>whereNotNull</code> filtran la colección sin consultar otra vez la base de datos.</p>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 7️⃣ Contacto --}}
    {{-- ============================================================ --}}
    <div id="seccion7" class="card">
        <div class="card-header">
            <h4 class="fw-bold text-primary mb-1">7️⃣ Sección "Contacto": formulario funcional</h4>
        </div>
        <div class="card-body">

            <p>Un portafolio sin forma de contacto no consigue entrevistas. El formulario guarda cada mensaje en la base de datos (y opcionalmente te avisa por correo). Tiene tres defensas contra el spam: validación, límite de envíos y un campo trampa (<em>honeypot</em>).</p>

            <div class="section-card bg-green">
                <h6>✅ 7.1 Modelo y migración</h6>
                <kbd>php artisan make:model Mensaje -m</kbd>
@verbatim
<pre><code>Schema::create('mensajes', function (Blueprint $table) {
    $table-&gt;id();
    $table-&gt;string('nombre');
    $table-&gt;string('email');
    $table-&gt;string('asunto');
    $table-&gt;text('mensaje');
    $table-&gt;boolean('leido')-&gt;default(false);
    $table-&gt;timestamps();
});

// app/Models/Mensaje.php
class Mensaje extends Model
{
    protected $fillable = ['nombre', 'email', 'asunto', 'mensaje', 'leido'];
}</code></pre>
@endverbatim
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 7.2 Método del controlador</h6>
                <p>Agrégalo en <code>PortafolioController</code>:</p>
@verbatim
<pre><code>use App\Models\Mensaje;

public function contacto(Request $request)
{
    $request-&gt;validate([
        'nombre'    =&gt; 'required|string|max:100',
        'email'     =&gt; 'required|email|max:150',
        'asunto'    =&gt; 'required|string|max:150',
        'mensaje'   =&gt; 'required|string|min:10|max:2000',
        'sitio_web' =&gt; 'prohibited',       // 🍯 honeypot: los humanos lo dejan vacío
    ], [
        'nombre.required'  =&gt; 'Escribe tu nombre.',
        'email.email'      =&gt; 'Escribe un correo válido.',
        'mensaje.min'      =&gt; 'El mensaje debe tener al menos :min caracteres.',
    ]);

    Mensaje::create($request-&gt;safe()-&gt;except('sitio_web'));

    return redirect()-&gt;to(route('inicio') . '#contacto')
        -&gt;with('exito', '¡Gracias! Recibí tu mensaje y te responderé pronto.');
}</code></pre>
@endverbatim
                <p class="small">La ruta ya tiene <code>->middleware('throttle:5,1')</code> (sección 3): máximo 5 envíos por minuto desde la misma IP.</p>
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 7.3 Vista del formulario con Tailwind</h6>
@verbatim
<pre><code>{{-- partials/formulario-contacto.blade.php --}}
&lt;section id="contacto"&gt;
    &lt;x-titulo-seccion&gt;Contacto&lt;/x-titulo-seccion&gt;

    @if(session('exito'))
        &lt;div class="mb-4 rounded-lg border border-green-300 bg-green-50 p-4 text-green-800"&gt;
            {{ session('exito') }}
        &lt;/div&gt;
    @endif

    &lt;form action="{{ route('contacto.enviar') }}" method="POST" class="grid gap-4 md:grid-cols-2"&gt;
        @csrf

        {{-- 🍯 Campo trampa: oculto para humanos, los bots lo llenan --}}
        &lt;div class="hidden" aria-hidden="true"&gt;
            &lt;input type="text" name="sitio_web" tabindex="-1" autocomplete="off"&gt;
        &lt;/div&gt;

        &lt;div&gt;
            &lt;label class="mb-1 block text-sm font-medium text-gray-700"&gt;Nombre&lt;/label&gt;
            &lt;input type="text" name="nombre" value="{{ old('nombre') }}"
                   class="w-full rounded-lg border px-3 py-2 focus:border-teal-500 focus:ring-2 focus:ring-teal-200
                          {{ $errors-&gt;has('nombre') ? 'border-red-500' : 'border-gray-300' }}"&gt;
            @error('nombre') &lt;p class="mt-1 text-sm text-red-600"&gt;{{ $message }}&lt;/p&gt; @enderror
        &lt;/div&gt;

        &lt;div&gt;
            &lt;label class="mb-1 block text-sm font-medium text-gray-700"&gt;Correo&lt;/label&gt;
            &lt;input type="email" name="email" value="{{ old('email') }}"
                   class="w-full rounded-lg border px-3 py-2 focus:border-teal-500 focus:ring-2 focus:ring-teal-200
                          {{ $errors-&gt;has('email') ? 'border-red-500' : 'border-gray-300' }}"&gt;
            @error('email') &lt;p class="mt-1 text-sm text-red-600"&gt;{{ $message }}&lt;/p&gt; @enderror
        &lt;/div&gt;

        &lt;div class="md:col-span-2"&gt;
            &lt;label class="mb-1 block text-sm font-medium text-gray-700"&gt;Asunto&lt;/label&gt;
            &lt;input type="text" name="asunto" value="{{ old('asunto') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-teal-500 focus:ring-2 focus:ring-teal-200"&gt;
            @error('asunto') &lt;p class="mt-1 text-sm text-red-600"&gt;{{ $message }}&lt;/p&gt; @enderror
        &lt;/div&gt;

        &lt;div class="md:col-span-2"&gt;
            &lt;label class="mb-1 block text-sm font-medium text-gray-700"&gt;Mensaje&lt;/label&gt;
            &lt;textarea name="mensaje" rows="5"
                      class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-teal-500 focus:ring-2 focus:ring-teal-200"&gt;{{ old('mensaje') }}&lt;/textarea&gt;
            @error('mensaje') &lt;p class="mt-1 text-sm text-red-600"&gt;{{ $message }}&lt;/p&gt; @enderror
        &lt;/div&gt;

        &lt;div class="md:col-span-2"&gt;
            &lt;button type="submit"
                    class="rounded-lg bg-teal-600 px-8 py-3 font-semibold text-white transition hover:bg-teal-700"&gt;
                ✉️ Enviar mensaje
            &lt;/button&gt;
        &lt;/div&gt;
    &lt;/form&gt;
&lt;/section&gt;</code></pre>
@endverbatim
            </div>

            <div class="section-card bg-blue mt-4">
                <h6>🔷 7.4 (Opcional) Recibir un correo por cada mensaje</h6>
                <kbd>php artisan make:mail MensajeRecibido --markdown=emails.mensaje</kbd>
@verbatim
<pre><code>// Dentro de contacto(), después de Mensaje::create(...)
use Illuminate\Support\Facades\Mail;
use App\Mail\MensajeRecibido;

$mensaje = Mensaje::create($request-&gt;safe()-&gt;except('sitio_web'));
Mail::to(config('mail.from.address'))-&gt;send(new MensajeRecibido($mensaje));

// .env — para PRUEBAS el correo se escribe en storage/logs/laravel.log
MAIL_MAILER=log</code></pre>
@endverbatim
                <p class="small">En producción cambia <code>MAIL_MAILER</code> a <code>smtp</code> (Gmail, Mailtrap, Resend…) y llena las variables <code>MAIL_HOST</code>, <code>MAIL_USERNAME</code> y <code>MAIL_PASSWORD</code>.</p>
            </div>

            <div class="section-card bg-green mt-4">
                <h6>✅ 7.5 Bandeja de mensajes en tu panel (protegida con <code>auth</code>)</h6>
@verbatim
<pre><code>// app/Http/Controllers/Admin/MensajeController.php
public function index()
{
    $mensajes = Mensaje::latest()-&gt;paginate(10);
    return view('admin.mensajes.index', compact('mensajes'));
}

{{-- resources/views/admin/mensajes/index.blade.php --}}
@forelse($mensajes as $m)
    &lt;article class="mb-3 rounded-lg border bg-white p-4 shadow-sm {{ $m-&gt;leido ? '' : 'border-l-4 border-l-teal-500' }}"&gt;
        &lt;div class="flex justify-between text-sm text-gray-500"&gt;
            &lt;span&gt;{{ $m-&gt;nombre }} · &lt;a href="mailto:{{ $m-&gt;email }}" class="text-teal-600"&gt;{{ $m-&gt;email }}&lt;/a&gt;&lt;/span&gt;
            &lt;span&gt;{{ $m-&gt;created_at-&gt;diffForHumans() }}&lt;/span&gt;
        &lt;/div&gt;
        &lt;h3 class="mt-1 font-semibold"&gt;{{ $m-&gt;asunto }}&lt;/h3&gt;
        &lt;p class="text-gray-700"&gt;{{ $m-&gt;mensaje }}&lt;/p&gt;
    &lt;/article&gt;
@empty
    &lt;p class="text-gray-500"&gt;Aún no tienes mensajes.&lt;/p&gt;
@endforelse

{{ $mensajes-&gt;links() }}</code></pre>
@endverbatim
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 8️⃣ Darte a conocer --}}
    {{-- ============================================================ --}}
    <div id="seccion8" class="card">
        <div class="card-header">
            <h4 class="fw-bold text-primary mb-1">8️⃣ Darte a conocer: SEO y publicación</h4>
        </div>
        <div class="card-body">

            <p>Un portafolio solo sirve si la gente lo encuentra y le gusta lo que ve. Estos detalles hacen que tu perfil de Ingeniera en Software se vea profesional.</p>

            <div class="section-card bg-green">
                <h6>✅ 8.1 Layout del portafolio con SEO y Open Graph</h6>
                <p>Cuando compartas tu enlace en LinkedIn o WhatsApp, Open Graph decide la foto, título y descripción que se muestran:</p>
@verbatim
<pre><code>{{-- resources/views/layouts/portafolio.blade.php --}}
&lt;!DOCTYPE html&gt;
&lt;html lang="es"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;meta name="viewport" content="width=device-width, initial-scale=1"&gt;

    &lt;title&gt;{{ $perfil-&gt;nombre }} · {{ $perfil-&gt;titulo }}&lt;/title&gt;
    &lt;meta name="description" content="{{ Str::limit($perfil-&gt;resumen, 155) }}"&gt;
    &lt;link rel="canonical" href="{{ url('/') }}"&gt;

    {{-- Al compartir en LinkedIn / WhatsApp / Facebook --}}
    &lt;meta property="og:type" content="profile"&gt;
    &lt;meta property="og:title" content="{{ $perfil-&gt;nombre }} — {{ $perfil-&gt;titulo }}"&gt;
    &lt;meta property="og:description" content="{{ Str::limit($perfil-&gt;resumen, 155) }}"&gt;
    &lt;meta property="og:image" content="{{ $perfil-&gt;foto_url }}"&gt;
    &lt;meta property="og:url" content="{{ url('/') }}"&gt;
    &lt;meta name="twitter:card" content="summary"&gt;

    &lt;link rel="icon" href="{{ asset('favicon.ico') }}"&gt;
    @vite(['resources/css/app.css', 'resources/js/app.js'])
&lt;/head&gt;
&lt;body class="bg-gray-100 font-sans antialiased"&gt;
    @yield('content')
&lt;/body&gt;
&lt;/html&gt;</code></pre>
@endverbatim
                <p class="small">Esta vista usa <code>$perfil</code>; pásala desde el controlador (como en la sección 4) o con un <em>View Composer</em>.</p>
            </div>

            <h6 class="fw-semibold mt-4 mb-2">✅ 8.2 Lista de verificación antes de publicar</h6>
            <table>
                <thead><tr><th>Tema</th><th>Qué hacer</th></tr></thead>
                <tbody>
                    <tr><td>📷 Imágenes</td><td>Foto nítida y profesional; agrega <code>alt</code> descriptivo y <code>loading="lazy"</code> a las imágenes que no estén al inicio</td></tr>
                    <tr><td>📱 Responsivo</td><td>Pruébalo en el celular (DevTools → icono de móvil) en 360 px, 768 px y 1280 px</td></tr>
                    <tr><td>♿ Accesibilidad</td><td>Contraste suficiente entre texto y fondo (texto blanco sobre teal-600 cumple), <code>label</code> en cada campo, enlaces con texto claro</td></tr>
                    <tr><td>📝 Contenido</td><td>Revisa la ortografía; que Sobre mí diga qué haces y qué buscas</td></tr>
                    <tr><td>🔗 Enlaces</td><td>LinkedIn, correo, teléfono y botón de descargar CV funcionando</td></tr>
                    <tr><td>⚙️ Producción</td><td><code>APP_ENV=production</code>, <code>APP_DEBUG=false</code>, <code>npm run build</code>, <code>php artisan optimize</code></td></tr>
                    <tr><td>🔐 Seguridad</td><td>Registro público desactivado, contraseña fuerte, <code>.env</code> fuera de GitHub, HTTPS activo</td></tr>
                </tbody>
            </table>

            <h6 class="fw-semibold mt-4 mb-2">🚀 8.3 Dónde publicarlo</h6>
            <table>
                <thead><tr><th>Opción</th><th>Ideal para</th><th>Nota</th></tr></thead>
                <tbody>
                    <tr><td>Hosting compartido (Hostinger, etc.)</td><td>Presupuesto bajo</td><td>Apunta el dominio a la carpeta <code>public/</code></td></tr>
                    <tr><td>Railway / Render</td><td>Practicar despliegue con Git</td><td>Conectas el repositorio y se despliega solo</td></tr>
                    <tr><td>Laravel Forge + VPS</td><td>Control total</td><td>Aprovecha tu experiencia con Docker y AWS</td></tr>
                </tbody>
            </table>

            <div class="alert-custom alert-success-custom">
                <strong>🌟 Cómo darte a conocer:</strong>
                <ul class="mb-0">
                    <li>Un dominio tipo <code>aliciaramirez.dev</code> se ve más profesional que una URL larga.</li>
                    <li>Pon el enlace en tu LinkedIn (sección "Destacados" y "Contacto"), en tu correo y en tu CV en PDF.</li>
                    <li>Sube el código a GitHub con un README claro: es parte de tu portafolio.</li>
                    <li>Agrega un proyecto destacado con capturas: por ejemplo, tu <strong>Sistema POS e Inventarios</strong> con integración de básculas y lectoras, o el <strong>algoritmo de análisis con PCA</strong> de INABISA. Los proyectos reales convencen más que cualquier lista.</li>
                    <li>Genera un código QR con tu enlace e inclúyelo en tu CV impreso.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 9️⃣ Resumen --}}
    {{-- ============================================================ --}}
    <div id="seccion9" class="card">
        <div class="card-header">
            <h4 class="fw-bold text-primary mb-1">📝 Resumen — Lo que debes dominar al finalizar la Unidad 4</h4>
        </div>
        <div class="card-body">

            <table>
                <thead><tr><th>Tema</th><th>¿Qué debes saber hacer? ✅</th></tr></thead>
                <tbody>
                    <tr><td><strong>Tailwind CSS</strong></td><td>Compilar con <code>npm run dev</code>, usar clases de espaciado, color, flex y grid, diseño móvil primero con <code>md:</code> / <code>lg:</code>, estados <code>hover:</code> y <code>dark:</code>, personalizar el tema y crear componentes Blade</td></tr>
                    <tr><td><strong>Subida de archivos</strong></td><td>Validar imagen y PDF, usar <code>store()</code> y <code>storage:link</code>, reemplazar archivos borrando el anterior, mostrar vista previa y ofrecer descarga del CV</td></tr>
                    <tr><td><strong>Autenticación</strong></td><td>Instalar Breeze, crear tu usuario con <code>Hash::make</code>, proteger rutas con <code>auth</code>, usar <code>@@auth</code> / <code>@@guest</code>, cerrar sesión con <code>POST</code> y <code>@@csrf</code></td></tr>
                    <tr><td><strong>Sobre mí</strong></td><td>Guardar el perfil en BD, editarlo desde el panel y mostrarlo con foto y datos de contacto</td></tr>
                    <tr><td><strong>Experiencia</strong></td><td>Modelar con casts <code>array</code> y <code>date</code>, mostrar una línea de tiempo ordenada</td></tr>
                    <tr><td><strong>Habilidades</strong></td><td>Agrupar con <code>groupBy</code> y mostrar etiquetas, barras de nivel, competencias y certificaciones</td></tr>
                    <tr><td><strong>Contacto</strong></td><td>Validar, guardar mensajes, evitar spam (throttle + honeypot) y revisarlos en el panel</td></tr>
                    <tr><td><strong>Publicación</strong></td><td>Añadir SEO y Open Graph, revisar la lista de verificación y desplegar</td></tr>
                </tbody>
            </table>

            <h6 class="fw-semibold mt-4 mb-2">🛠️ Errores comunes y soluciones</h6>
            <table>
                <thead><tr><th>Síntoma</th><th>Causa probable</th><th>Solución</th></tr></thead>
                <tbody>
                    <tr><td>La página se ve sin estilos</td><td><code>npm run dev</code> detenido o falta <code>@@vite</code></td><td>Ejecuta <code>npm run dev</code> y revisa el layout</td></tr>
                    <tr><td>Una clase de Tailwind no hace nada</td><td>Error de escritura o clase armada dinámicamente (<code>'bg-'.$color</code>)</td><td>Escribe la clase completa, así Tailwind la detecta</td></tr>
                    <tr><td>La foto sube pero no se ve</td><td>Falta el enlace simbólico</td><td><code>php artisan storage:link</code></td></tr>
                    <tr><td><code>$request->file()</code> llega vacío</td><td>Falta <code>enctype="multipart/form-data"</code></td><td>Agregarlo al <code>&lt;form&gt;</code></td></tr>
                    <tr><td>"The image failed to upload"</td><td>Archivo mayor al límite de PHP</td><td>Sube <code>upload_max_filesize</code> y <code>post_max_size</code></td></tr>
                    <tr><td><code>Table 'perfils' doesn't exist</code></td><td>Plural en inglés de Laravel</td><td><code>protected $table = 'perfiles';</code></td></tr>
                    <tr><td><code>419 Page Expired</code></td><td>Falta <code>@@csrf</code></td><td>Agregarlo en cada formulario <code>POST</code></td></tr>
                    <tr><td><code>Route [login] not defined</code></td><td>No cargaste <code>routes/auth.php</code></td><td><code>require __DIR__.'/auth.php';</code></td></tr>
                    <tr><td>Se puede entrar a <code>/admin</code> sin login</td><td>Ruta fuera del grupo <code>auth</code></td><td>Mover la ruta dentro de <code>Route::middleware('auth')</code></td></tr>
                    <tr><td>Fechas en inglés ("Feb")</td><td>Idioma de la app</td><td><code>APP_LOCALE=es</code> y usar <code>translatedFormat()</code></td></tr>
                </tbody>
            </table>

            <h6 class="fw-semibold mt-4 mb-2">🏋️ Retos para practicar</h6>
            <ol>
                <li>Agrega la sección <strong>Proyectos</strong> con imagen, descripción y enlace (reutiliza el CRUD de la Unidad 3), incluyendo tu Sistema POS e Inventarios.</li>
                <li>Implementa un botón de <strong>modo claro / oscuro</strong> con clases <code>dark:</code> de Tailwind.</li>
                <li>Agrega barras de nivel a tus 5 tecnologías principales desde tu panel.</li>
                <li>Marca los mensajes como <em>leídos</em> al abrirlos y muestra el contador de pendientes.</li>
                <li>Publica tu portafolio y compártelo en LinkedIn comprobando que se vea la foto y la descripción (Open Graph).</li>
            </ol>

            <div class="alert-custom alert-success-custom mt-4 mb-0">
                <strong>🎉 ¡Felicidades!</strong> Con esta unidad conviertes tu CV en un sitio web profesional: diseñado con Tailwind, con panel privado, tu foto, tus habilidades, tu experiencia y un formulario para que los reclutadores te escriban. Es tu mejor carta de presentación. 💪😊
            </div>
        </div>
    </div>

    <script>
    (function () {
        var root = document.querySelector('.u4');
        if (!root) return;

        // Bloques de código con barra y botón Copiar
        root.querySelectorAll('pre').forEach(function (pre) {
            var wrap = document.createElement('div');
            wrap.className = 'u4-code';
            wrap.innerHTML = '<div class="u4-codebar"><span class="u4-dots"><i></i><i></i><i></i></span>' +
                             '<button type="button" class="u4-copy">Copiar</button></div>';
            pre.parentNode.insertBefore(wrap, pre);
            wrap.appendChild(pre);

            var btn = wrap.querySelector('.u4-copy');
            btn.addEventListener('click', function () {
                var text = pre.innerText;
                var done = function () {
                    btn.textContent = '¡Copiado!';
                    btn.classList.add('ok');
                    setTimeout(function () { btn.textContent = 'Copiar'; btn.classList.remove('ok'); }, 1600);
                };
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(text).then(done);
                } else {
                    var ta = document.createElement('textarea');
                    ta.value = text; document.body.appendChild(ta); ta.select();
                    document.execCommand('copy'); document.body.removeChild(ta); done();
                }
            });
        });

        // Progreso de lectura y botón subir
        var bar = document.getElementById('u4Bar');
        var top = document.getElementById('u4Top');
        function onScroll() {
            var h = document.documentElement;
            var max = h.scrollHeight - h.clientHeight;
            var pct = max > 0 ? (h.scrollTop / max) * 100 : 0;
            if (bar) bar.style.width = pct + '%';
            if (top) top.classList.toggle('show', h.scrollTop > 500);
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        if (top) top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
    })();
    </script>

</div>
@endsection

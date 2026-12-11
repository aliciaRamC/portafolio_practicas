@extends('layouts.app')

@section('title', 'Unidad 1 — Fundamentos de Laravel · Panel de Control')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('temario') }}">Temario Completo</a></li>
    <li class="breadcrumb-item active" aria-current="page">Unidad 1 — Fundamentos</li>
@endsection

@section('content')
<style>
    /* Todo el CSS está limitado a .u1 para no romper el resto del dashboard.
       No hay alturas fijas ni min-height: cada tarjeta mide lo que mide su contenido. */
    .u1 {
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
        --orange-bg: #fff7ed;  --orange-line: #ea580c; --orange-text: #9a3412;
        --violet-bg: #faf7ff;  --violet-line: #a855f7; --violet-text: #6b21a8;

        color: var(--text-main);
        line-height: 1.7;
    }

    @media (prefers-color-scheme: dark) {
        .u1 {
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
            --orange-bg: #2f2014; --orange-text: #fed7aa;
            --violet-bg: #2f2940; --violet-text: #e9d5ff;
        }
    }

    .u1 .card {
        border: 1px solid var(--border-color);
        border-radius: 1rem;
        background: var(--bg-card);
        box-shadow: 0 1px 4px rgba(124, 58, 237, 0.04);
        margin-bottom: 1.25rem;
        height: auto;
        min-height: 0;
    }
    .u1 .card-header {
        background: transparent;
        border-bottom: 1px solid var(--border-color);
        padding: 1.25rem 2rem 0.75rem;
    }
    .u1 .card-body { padding: 1.5rem 2rem; color: var(--text-main); }

    .u1 h2, .u1 h4, .u1 h5, .u1 h6 { color: var(--heading); font-weight: 700; line-height: 1.3; }
    .u1 h2 { font-size: 1.75rem; }
    .u1 h4 { font-size: 1.25rem; }
    .u1 h5 { font-size: 1.1rem; }
    .u1 h6 { font-size: 1rem; margin-bottom: 0.5rem; }
    .u1 .text-primary { color: var(--accent) !important; }
    .u1 .text-muted { color: var(--text-muted) !important; }
    .u1 p, .u1 li { color: var(--text-main); margin-bottom: 0.6rem; }
    .u1 ul, .u1 ol { padding-left: 1.4rem; }
    .u1 a { color: var(--accent); }

    .u1 .btn-primary { background: var(--violet-gradient); border: none; font-weight: 500; }
    .u1 .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(124, 58, 237, .25); }
    .u1 .btn-light { border: 1px solid var(--violet-200); background: var(--bg-card); color: var(--text-main); }
    .u1 .btn-light:hover { background: var(--violet-50); border-color: var(--violet-300); color: #1f2937; }

    /* Progreso */
    .u1 .progress { height: 8px; border-radius: 999px; background: var(--violet-100); }
    .u1 .progress-bar { background: var(--violet-gradient); border-radius: 999px; }

    /* Índice */
    .u1 .index-card {
        display: block; padding: 1.25rem; border-radius: 1rem; text-align: center;
        text-decoration: none; border: 2px solid transparent; background: var(--bg-card);
        transition: all .25s ease; height: 100%;
    }
    .u1 .index-card:hover { border-color: var(--violet-300); transform: translateY(-2px); }
    .u1 .index-card .num { display: block; font-size: 1.6rem; font-weight: 700; color: var(--accent); }
    .u1 .index-card span.t { color: var(--text-main); font-weight: 500; }

    /* Anclas con la cabecera fija del dashboard */
    .u1 .card[id] { scroll-margin-top: 90px; }

    /* Notas de color */
    .u1 .note { border-left: 3px solid; border-radius: .6rem; padding: 1rem 1.25rem; margin: 1rem 0; }
    .u1 .note p:last-child, .u1 .note ul:last-child { margin-bottom: 0; }
    .u1 .note-green  { background: var(--green-bg);  border-color: var(--green-line);  color: var(--green-text); }
    .u1 .note-red    { background: var(--red-bg);    border-color: var(--red-line);    color: var(--red-text); }
    .u1 .note-yellow { background: var(--yellow-bg); border-color: var(--yellow-line); color: var(--yellow-text); }
    .u1 .note-blue   { background: var(--blue-bg);   border-color: var(--blue-line);   color: var(--blue-text); }
    .u1 .note-orange { background: var(--orange-bg); border-color: var(--orange-line); color: var(--orange-text); }
    .u1 .note-violet { background: var(--violet-bg); border-color: var(--violet-line); color: var(--violet-text); }
    .u1 .note p, .u1 .note h6, .u1 .note li { color: inherit; }
    .u1 .note h6 { margin-top: 0; }

    /* Código */
    .u1 code {
        background: var(--code-inline-bg); color: var(--code-inline-text);
        padding: 2px 8px; border-radius: 6px; font-size: .875rem;
        font-family: Consolas, Monaco, monospace; word-wrap: break-word;
    }
    .u1 pre { margin: 1rem 0; border-radius: .5rem; overflow-x: auto; }
    .u1 pre code {
        display: block; padding: 1.25rem; background: var(--code-block-bg);
        color: var(--code-block-text); font-size: .85rem; line-height: 1.6; white-space: pre;
    }
    .u1 kbd {
        display: inline-block; background: var(--kbd-bg); color: var(--kbd-text);
        padding: .4rem .8rem; border-radius: .375rem; font-family: Consolas, monospace; font-size: .875rem;
    }

    /* Comando con botón de copiar */
    .u1 .cmd {
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .5rem;
        background: var(--code-block-bg); border-radius: .5rem; padding: .75rem 1rem; margin: .5rem 0;
    }
    .u1 .cmd code { background: transparent; color: var(--code-block-text); padding: 0; }
    .u1 .cmd button {
        border: 1px solid rgba(255, 255, 255, .35); background: transparent; color: #fff;
        border-radius: .375rem; padding: .2rem .7rem; font-size: .8rem;
    }
    .u1 .cmd button:hover { background: rgba(255, 255, 255, .15); }

    /* Tablas */
    .u1 table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
    .u1 th, .u1 td { border: 1px solid var(--table-border); padding: .7rem 1rem; text-align: left; color: var(--text-main); }
    .u1 th { background: var(--table-header-bg); color: var(--table-header-text); font-weight: 600; }
    .u1 tbody tr:nth-child(even) { background: var(--table-row-even); }

    @media (max-width: 992px) {
        .u1 .card-body { padding: 1.25rem; }
        .u1 .card-header { padding: 1rem 1.25rem .5rem; }
    }
    @media (max-width: 576px) {
        .u1 .card-body { padding: 1rem; }
        .u1 h2 { font-size: 1.4rem; }
        .u1 pre code { padding: 1rem; font-size: .75rem; }
    }
    @media print {
        .u1 .no-print { display: none !important; }
        .u1 .card { break-inside: avoid; box-shadow: none; }
    }
</style>

<div class="u1">

    {{-- ===== Encabezado ===== --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="mb-1">📘 Unidad 1 — Fundamentos de Laravel</h2>
            <p class="text-muted mb-0 small">Conocimientos previos · Instalación · Estructura · Git y GitHub</p>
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

    {{-- ===== Progreso ===== --}}
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0">📊 Progreso</h5>
                <span class="fw-bold text-primary">100%</span>
            </div>
            <div class="progress mb-2">
                <div class="progress-bar" style="width: 100%;"></div>
            </div>
            <p class="small mb-0" style="color: var(--green-text);">
                <i class="bi bi-check-circle-fill me-1"></i> ¡Unidad completada con éxito! ✅
            </p>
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
                        <span class="t">Conocimientos previos</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#seccion2" class="index-card">
                        <span class="num">2</span>
                        <span class="t">Instalación de Composer y Laravel</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#seccion3" class="index-card">
                        <span class="num">3</span>
                        <span class="t">Estructura del proyecto y archivo .env</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#seccion4" class="index-card">
                        <span class="num">4</span>
                        <span class="t">Git y GitHub</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 1. CONOCIMIENTOS PREVIOS                              --}}
    {{-- ===================================================== --}}
    <div id="seccion1" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">1️⃣ Conocimientos previos</h4>
            <p class="text-muted small mb-0">PHP · HTML · CSS · JavaScript · SQL</p>
        </div>
        <div class="card-body">
            <p>Antes de empezar con Laravel necesitas dominar estas bases:</p>

            <div class="note note-yellow">
                <h6>🟡 PHP — Lenguaje del servidor</h6>
                <p><strong>¿Qué es?</strong> Genera contenido dinámico en páginas web.</p>
                <p><strong>Conceptos clave:</strong> variables, tipos de datos, operadores, estructuras de control, funciones, arrays, programación orientada a objetos (POO), formularios, sesiones y cookies.</p>
                <p><strong>Versión recomendada:</strong> PHP 8.2 o superior. Cada versión de Laravel indica su mínimo; las más recientes piden 8.2+, y las anteriores aceptaban 8.1.</p>
            </div>

            <div class="note note-blue">
                <h6>🔵 HTML — Estructura de la web</h6>
                <p><strong>¿Qué es?</strong> Lenguaje de marcado que define la estructura de tu página.</p>
                <p><strong>Conceptos clave:</strong> etiquetas semánticas, formularios, enlaces, imágenes, listas y tablas.</p>
            </div>

            <div class="note note-orange">
                <h6>🟠 CSS — Diseño y presentación</h6>
                <p><strong>¿Qué es?</strong> Se encarga de la apariencia visual: colores, fuentes y disposición de elementos.</p>
                <p><strong>Conceptos clave:</strong> selectores, modelo de caja, Flexbox, Grid y diseño responsivo.</p>
            </div>

            <div class="note note-green">
                <h6>🟢 JavaScript — Interactividad</h6>
                <p><strong>¿Qué es?</strong> Lenguaje que permite crear páginas dinámicas e interactivas.</p>
                <p><strong>Conceptos clave:</strong> variables, funciones, eventos, manipulación del DOM y peticiones asíncronas.</p>
            </div>

            <div class="note note-violet">
                <h6>🟣 SQL — Bases de datos</h6>
                <p><strong>¿Qué es?</strong> Lenguaje estándar para gestionar y consultar bases de datos relacionales.</p>
                <p><strong>Comandos esenciales:</strong> <code>SELECT</code>, <code>INSERT</code>, <code>UPDATE</code>, <code>DELETE</code>, <code>CREATE TABLE</code> y relaciones entre tablas.</p>
                <p><em>Laravel usa Eloquent ORM para interactuar con la base de datos de forma más sencilla (lo verás en la Unidad 2).</em></p>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 2. INSTALACIÓN                                        --}}
    {{-- ===================================================== --}}
    <div id="seccion2" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">2️⃣ Instalación de Composer y Laravel</h4>
            <p class="text-muted small mb-0">Herramientas necesarias para empezar</p>
        </div>
        <div class="card-body">

            <h6>🧰 Requisitos del entorno</h6>
            <ul>
                <li><strong>PHP</strong> (con las extensiones habituales: <code>mbstring</code>, <code>openssl</code>, <code>pdo</code>, <code>xml</code>…).</li>
                <li><strong>Composer</strong>, el gestor de dependencias de PHP.</li>
                <li><strong>Un servidor de base de datos</strong> (por ejemplo MySQL), que suele venir con XAMPP o Laragon.</li>
                <li><strong>Node.js y npm</strong>, para compilar los estilos y scripts del front-end (Vite).</li>
            </ul>
            <p>Comprueba que todo responde desde la terminal:</p>
            <pre><code>php -v
composer --version
node -v</code></pre>

            <h6 class="mt-4">📦 ¿Qué es Composer?</h6>
            <p>Es el gestor de dependencias de PHP: descarga y administra las bibliotecas de código que usa tu proyecto. Laravel se instala y se gestiona completamente a través de Composer.</p>
            <div class="note note-blue">
                <p><strong>🔗 Descarga e instalación:</strong> sitio oficial <a href="https://getcomposer.org/" target="_blank" rel="noopener">getcomposer.org</a>.</p>
                <p>Verifica la instalación con <code>composer --version</code>.</p>
            </div>

            <h6 class="mt-4">🚀 ¿Qué es Laravel?</h6>
            <p>Es un framework de PHP con una sintaxis elegante y expresiva, que facilita el desarrollo de aplicaciones web modernas siguiendo el patrón de diseño <strong>MVC</strong> (Modelo · Vista · Controlador).</p>

            <h6 class="mt-4">⚡ Crear un proyecto nuevo</h6>

            <p class="mb-1"><strong>Opción A — con Composer directamente:</strong></p>
            <div class="cmd">
                <code>composer create-project laravel/laravel nombre-del-proyecto</code>
                <button type="button" data-copy="composer create-project laravel/laravel nombre-del-proyecto">Copiar</button>
            </div>

            <p class="mb-1 mt-3"><strong>Opción B — con el instalador oficial de Laravel:</strong></p>
            <div class="cmd">
                <code>composer global require laravel/installer</code>
                <button type="button" data-copy="composer global require laravel/installer">Copiar</button>
            </div>
            <div class="cmd">
                <code>laravel new nombre-del-proyecto</code>
                <button type="button" data-copy="laravel new nombre-del-proyecto">Copiar</button>
            </div>

            <h6 class="mt-4">▶️ Ejecutar el servidor de desarrollo</h6>
            <div class="cmd">
                <code>cd nombre-del-proyecto &amp;&amp; php artisan serve</code>
                <button type="button" data-copy="cd nombre-del-proyecto && php artisan serve">Copiar</button>
            </div>
            <div class="note note-green">
                <p>Abre en tu navegador: <strong>http://localhost:8000</strong>. Si ves la página de bienvenida de Laravel, la instalación quedó lista. Para detener el servidor usa <kbd>Ctrl</kbd> + <kbd>C</kbd>.</p>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 3. ESTRUCTURA Y .ENV                                  --}}
    {{-- ===================================================== --}}
    <div id="seccion3" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">3️⃣ Estructura del proyecto y archivo .env</h4>
            <p class="text-muted small mb-0">Organización de carpetas y configuración</p>
        </div>
        <div class="card-body">

            <h6>📁 Estructura principal de carpetas</h6>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Carpeta / archivo</th><th>Propósito</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><strong>app/</strong></td><td>Código principal de la aplicación (modelos, controladores, servicios)</td></tr>
                        <tr><td><strong>bootstrap/</strong></td><td>Archivo de arranque y caché del framework</td></tr>
                        <tr><td><strong>config/</strong></td><td>Archivos de configuración (base de datos, servicios, etc.)</td></tr>
                        <tr><td><strong>database/</strong></td><td>Migraciones, seeders y factories de la base de datos</td></tr>
                        <tr><td><strong>public/</strong></td><td>Archivos accesibles públicamente (imágenes, CSS, JS, <code>index.php</code>)</td></tr>
                        <tr><td><strong>resources/</strong></td><td>Vistas (Blade), archivos de idioma y assets sin compilar</td></tr>
                        <tr><td><strong>routes/</strong></td><td>Definición de rutas web, API, consola y canales</td></tr>
                        <tr><td><strong>storage/</strong></td><td>Archivos generados: logs, caché, sesiones y archivos subidos</td></tr>
                        <tr><td><strong>tests/</strong></td><td>Pruebas automatizadas (unitarias y funcionales)</td></tr>
                        <tr><td><strong>vendor/</strong></td><td>Dependencias instaladas por Composer</td></tr>
                        <tr><td><strong>.env</strong></td><td>Variables de entorno: conexión a la BD, clave de la app, etc.</td></tr>
                        <tr><td><strong>composer.json</strong></td><td>Configuración de Composer y lista de dependencias PHP</td></tr>
                        <tr><td><strong>artisan</strong></td><td>Línea de comandos de Laravel (<code>php artisan ...</code>)</td></tr>
                    </tbody>
                </table>
            </div>

            <h6 class="mt-4">⚙️ Archivo .env — variables de entorno</h6>
            <p>Contiene configuración sensible y debe mantenerse privado. <strong>Nunca lo subas a GitHub.</strong> Ejemplo típico (los nombres pueden variar un poco según la versión de Laravel):</p>
<pre><code>APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_portafolio
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120</code></pre>

            <div class="note note-yellow">
                <p><strong>⚠️ En producción:</strong> usa <code>APP_ENV=production</code> y <code>APP_DEBUG=false</code>; con el modo debug activo se muestran detalles internos de la aplicación a cualquier visitante.</p>
            </div>

            <div class="note note-blue">
                <h6>💡 Consejo importante — al clonar un proyecto</h6>
                <p>Como <code>.env</code> no se sube a GitHub, cuando descargues un proyecto tendrás que prepararlo así:</p>
                <div class="cmd">
                    <code>composer install</code>
                    <button type="button" data-copy="composer install">Copiar</button>
                </div>
                <div class="cmd">
                    <code>cp .env.example .env</code>
                    <button type="button" data-copy="cp .env.example .env">Copiar</button>
                </div>
                <div class="cmd">
                    <code>php artisan key:generate</code>
                    <button type="button" data-copy="php artisan key:generate">Copiar</button>
                </div>
                <p class="mt-2">En Windows (CMD) el segundo comando es <code>copy .env.example .env</code>. Los proyectos nuevos creados con Composer ya traen su <code>.env</code> y su clave generados.</p>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 4. GIT Y GITHUB                                       --}}
    {{-- ===================================================== --}}
    <div id="seccion4" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">4️⃣ Git y GitHub — control de versiones</h4>
            <p class="text-muted small mb-0">Guarda tu progreso y colabora en equipo</p>
        </div>
        <div class="card-body">

            <h6>🔧 ¿Qué es Git?</h6>
            <p>Sistema de control de versiones que registra cada cambio en tu código. Puedes volver a una versión anterior en cualquier momento.</p>

            <h6>🌐 ¿Qué es GitHub?</h6>
            <p>Plataforma en la nube donde alojas tus repositorios de Git. Sirve para compartir tu trabajo y colaborar con otros desarrolladores.</p>

            <h6 class="mt-4">📝 Comandos básicos paso a paso</h6>

            <p class="mb-1"><strong>1️⃣ Inicializar Git en tu proyecto</strong></p>
            <div class="cmd"><code>git init</code><button type="button" data-copy="git init">Copiar</button></div>

            <p class="mb-1 mt-3"><strong>2️⃣ Ver los archivos modificados</strong></p>
            <div class="cmd"><code>git status</code><button type="button" data-copy="git status">Copiar</button></div>

            <p class="mb-1 mt-3"><strong>3️⃣ Preparar los archivos para guardar</strong></p>
            <div class="cmd"><code>git add .</code><button type="button" data-copy="git add .">Copiar</button></div>

            <p class="mb-1 mt-3"><strong>4️⃣ Guardar los cambios con un mensaje</strong></p>
            <div class="cmd">
                <code>git commit -m "Primer commit: estructura inicial del proyecto"</code>
                <button type="button" data-copy='git commit -m "Primer commit: estructura inicial del proyecto"'>Copiar</button>
            </div>

            <p class="mb-1 mt-3"><strong>5️⃣ Asegurar que la rama principal se llame main</strong></p>
            <div class="cmd"><code>git branch -M main</code><button type="button" data-copy="git branch -M main">Copiar</button></div>

            <p class="mb-1 mt-3"><strong>6️⃣ Conectar con tu repositorio en GitHub</strong></p>
            <div class="cmd">
                <code>git remote add origin https://github.com/tu-usuario/tu-repositorio.git</code>
                <button type="button" data-copy="git remote add origin https://github.com/tu-usuario/tu-repositorio.git">Copiar</button>
            </div>

            <p class="mb-1 mt-3"><strong>7️⃣ Subir tus cambios</strong></p>
            <div class="cmd"><code>git push -u origin main</code><button type="button" data-copy="git push -u origin main">Copiar</button></div>

            <h6 class="mt-4">🔁 Comandos del día a día</h6>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Comando</th><th>¿Qué hace?</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><code>git log --oneline</code></td><td>Muestra el historial de commits de forma resumida</td></tr>
                        <tr><td><code>git pull</code></td><td>Descarga y une los cambios nuevos del repositorio remoto</td></tr>
                        <tr><td><code>git clone &lt;url&gt;</code></td><td>Copia un repositorio de GitHub a tu equipo</td></tr>
                        <tr><td><code>git checkout -b nueva-rama</code></td><td>Crea una rama nueva y cambia a ella</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="note note-green">
                <h6>💡 Buenas prácticas</h6>
                <ul>
                    <li>Haz commits pequeños y frecuentes.</li>
                    <li>Escribe mensajes claros que expliquen qué cambiaste.</li>
                    <li>Verifica que tu <code>.gitignore</code> excluya <code>.env</code>, <code>vendor/</code> y <code>node_modules/</code>. Laravel ya incluye uno con esas reglas.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- RESUMEN                                               --}}
    {{-- ===================================================== --}}
    <div class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">📝 Resumen — lo que debes dominar al finalizar la Unidad 1</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Tema</th><th>Lo que debes saber hacer ✅</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Conocimientos previos</strong></td>
                            <td>Tener bases sólidas de PHP, HTML, CSS, JavaScript y SQL.</td>
                        </tr>
                        <tr>
                            <td><strong>Instalación</strong></td>
                            <td>Instalar Composer, crear un proyecto de Laravel y levantarlo con <code>php artisan serve</code>.</td>
                        </tr>
                        <tr>
                            <td><strong>Estructura y .env</strong></td>
                            <td>Reconocer las carpetas principales, configurar la base de datos en <code>.env</code> y generar la clave de la app.</td>
                        </tr>
                        <tr>
                            <td><strong>Git y GitHub</strong></td>
                            <td>Inicializar un repositorio, hacer commits y subir el proyecto a GitHub sin exponer el <code>.env</code>.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="note note-green mb-0">
                <p><strong>💡 Consejo:</strong> crea un proyecto de práctica ahora mismo y súbelo a GitHub. Repetir el proceso completo una vez vale más que leerlo tres veces. 😊</p>
            </div>
        </div>
    </div>

</div>

<script>
    // Botones "Copiar" de los bloques de comandos
    document.querySelectorAll('.u1 [data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!navigator.clipboard) { return; }
            navigator.clipboard.writeText(btn.getAttribute('data-copy')).then(function () {
                var original = btn.textContent;
                btn.textContent = '✅ Copiado';
                setTimeout(function () { btn.textContent = original; }, 1500);
            });
        });
    });
</script>
@endsection

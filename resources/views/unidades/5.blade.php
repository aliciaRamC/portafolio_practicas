@extends('layouts.app')

@section('title', 'Unidad 5 — Buenas Prácticas · Panel de Control')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('temario') }}">Temario Completo</a></li>
    <li class="breadcrumb-item active" aria-current="page">Unidad 5 — Buenas Prácticas</li>
@endsection

@section('content')
<style>

    /* Todo el CSS está limitado a .u5 para no romper el resto del dashboard.
       No hay alturas fijas ni min-height: cada tarjeta mide lo que mide su contenido. */
    .u5 {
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
        .u5 {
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

    .u5 .card {
        border: 1px solid var(--border-color);
        border-radius: 1rem;
        background: var(--bg-card);
        box-shadow: 0 1px 4px rgba(124, 58, 237, 0.04);
        margin-bottom: 1.25rem;
        height: auto;
        min-height: 0;
    }
    .u5 .card-header {
        background: transparent;
        border-bottom: 1px solid var(--border-color);
        padding: 1.25rem 2rem 0.75rem;
    }
    .u5 .card-body { padding: 1.5rem 2rem; color: var(--text-main); }

    .u5 h2, .u5 h4, .u5 h5, .u5 h6 { color: var(--heading); font-weight: 700; line-height: 1.3; }
    .u5 h2 { font-size: 1.75rem; }
    .u5 h4 { font-size: 1.25rem; }
    .u5 h5 { font-size: 1.1rem; }
    .u5 h6 { font-size: 1rem; margin-bottom: 0.5rem; }
    .u5 .text-primary { color: var(--accent) !important; }
    .u5 .text-muted { color: var(--text-muted) !important; }
    .u5 p, .u5 li { color: var(--text-main); margin-bottom: 0.6rem; }
    .u5 ul, .u5 ol { padding-left: 1.4rem; }

    .u5 .btn-primary { background: var(--violet-gradient); border: none; font-weight: 500; }
    .u5 .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(124, 58, 237, .25); }
    .u5 .btn-light { border: 1px solid var(--violet-200); background: var(--bg-card); color: var(--text-main); }
    .u5 .btn-light:hover { background: var(--violet-50); border-color: var(--violet-300); color: #1f2937; }

    /* Índice */
    .u5 .index-card {
        display: block; padding: 1.25rem; border-radius: 1rem; text-align: center;
        text-decoration: none; border: 2px solid transparent; background: var(--bg-card);
        transition: all .25s ease; height: 100%;
    }
    .u5 .index-card:hover { border-color: var(--violet-300); transform: translateY(-2px); }
    .u5 .index-card .num { display: block; font-size: 1.6rem; font-weight: 700; color: var(--accent); }
    .u5 .index-card span.t { color: var(--text-main); font-weight: 500; }

    /* Anclas con la cabecera fija del dashboard */
    .u5 .card[id] { scroll-margin-top: 90px; }

    /* Notas de color */
    .u5 .note { border-left: 3px solid; border-radius: .6rem; padding: 1rem 1.25rem; margin: 1rem 0; }
    .u5 .note p:last-child, .u5 .note ul:last-child { margin-bottom: 0; }
    .u5 .note-green  { background: var(--green-bg);  border-color: var(--green-line);  color: var(--green-text); }
    .u5 .note-red    { background: var(--red-bg);    border-color: var(--red-line);    color: var(--red-text); }
    .u5 .note-yellow { background: var(--yellow-bg); border-color: var(--yellow-line); color: var(--yellow-text); }
    .u5 .note-blue   { background: var(--blue-bg);   border-color: var(--blue-line);   color: var(--blue-text); }
    .u5 .note p, .u5 .note h6, .u5 .note li { color: inherit; }
    .u5 .note h6 { margin-top: 0; }

    /* Letras del CRUD */
    .u5 .crud-c { color: var(--green-line);  font-weight: 700; }
    .u5 .crud-r { color: var(--blue-line);   font-weight: 700; }
    .u5 .crud-u { color: var(--yellow-line); font-weight: 700; }
    .u5 .crud-d { color: var(--red-line);    font-weight: 700; }

    /* Código */
    .u5 code {
        background: var(--code-inline-bg); color: var(--code-inline-text);
        padding: 2px 8px; border-radius: 6px; font-size: .875rem;
        font-family: Consolas, Monaco, monospace; word-wrap: break-word;
    }
    .u5 pre { margin: 1rem 0; border-radius: .5rem; overflow-x: auto; }
    .u5 pre code {
        display: block; padding: 1.25rem; background: var(--code-block-bg);
        color: var(--code-block-text); font-size: .85rem; line-height: 1.6; white-space: pre;
    }
    .u5 kbd {
        display: inline-block; background: var(--kbd-bg); color: var(--kbd-text);
        padding: .4rem .8rem; border-radius: .375rem; font-family: Consolas, monospace; font-size: .875rem;
    }

    /* Tablas */
    .u5 table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
    .u5 th, .u5 td { border: 1px solid var(--table-border); padding: .7rem 1rem; text-align: left; color: var(--text-main); }
    .u5 th { background: var(--table-header-bg); color: var(--table-header-text); font-weight: 600; }
    .u5 tbody tr:nth-child(even) { background: var(--table-row-even); }

    @media (max-width: 992px) {
        .u5 .card-body { padding: 1.25rem; }
        .u5 .card-header { padding: 1rem 1.25rem .5rem; }
    }
    @media (max-width: 576px) {
        .u5 .card-body { padding: 1rem; }
        .u5 h2 { font-size: 1.4rem; }
        .u5 pre code { padding: 1rem; font-size: .75rem; }
    }
    @media print {
        .u5 .no-print { display: none !important; }
        .u5 .card { break-inside: avoid; box-shadow: none; }
    }

    /* Casillas de la lista de verificación */
    .u5 input[type="checkbox"] { width: 1.1rem; height: 1.1rem; accent-color: var(--violet-600); cursor: pointer; }
    .u5 .note-violet { background: var(--violet-50); border-color: var(--violet-500); color: var(--violet-800); }
    @media (prefers-color-scheme: dark) { .u5 .note-violet { background: #2f2940; color: #e9d5ff; } }
    .u5 .col-lg { min-width: 0; }

</style>

<div class="u5">

    {{-- ===== Encabezado ===== --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="mb-1">📘 Unidad 5 — Buenas Prácticas</h2>
            <p class="text-muted mb-0 small">README.md · Git y GitHub · Despliegue en la nube · Código limpio y mantenible</p>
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
                <div class="col-6 col-md-4 col-lg">
                    <a href="#seccion1" class="index-card"><span class="num">1</span><span class="t">Documentación con README.md</span></a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="#seccion2" class="index-card"><span class="num">2</span><span class="t">Control de versiones con Git</span></a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="#seccion3" class="index-card"><span class="num">3</span><span class="t">Despliegue en la nube</span></a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="#seccion4" class="index-card"><span class="num">4</span><span class="t">Código limpio y mantenible</span></a>
                </div>
                <div class="col-6 col-md-4 col-lg">
                    <a href="#seccion5" class="index-card"><span class="num">5</span><span class="t">Resumen y lista de verificación</span></a>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 1. README                                             --}}
    {{-- ===================================================== --}}
    <div id="seccion1" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">1️⃣ Documentación con <code>README.md</code></h4>
        </div>
        <div class="card-body">

            <h6>📌 ¿Qué es un README?</h6>
            <p>Es el archivo principal de información de tu proyecto. Vive en la raíz y explica <strong>qué hace, cómo instalarlo, cómo usarlo y quién lo creó</strong>. Es la "cara" de tu proyecto cuando alguien lo visita en GitHub, y GitHub lo muestra automáticamente debajo de la lista de archivos. Se escribe en formato <strong>Markdown</strong> (extensión <code>.md</code>).</p>

            <div class="note note-blue">
                <p><strong>💡 Piensa en quien lo va a leer:</strong> un reclutador que tiene 30 segundos, un compañero que quiere instalar tu proyecto, o tú mismo dentro de seis meses. El README debe responder las dudas de los tres.</p>
            </div>

            <h6 class="mt-4">✅ Estructura completa de un buen README</h6>
            <p>Ejemplo para un portafolio hecho con Laravel (cámbialo por los datos de tu proyecto):</p>
@verbatim
<pre><code># 🚀 Mi Portafolio Web — Alicia Ramírez Cruz

&gt; Portafolio profesional desarrollado con Laravel y Tailwind CSS.
&gt; Muestra mi información, habilidades, proyectos y datos de contacto.

## 📖 Descripción
Sitio web de portafolio personal que incluye:
- ✅ Página de inicio y presentación
- ✅ Sección "Sobre mí" con perfil profesional
- ✅ Habilidades técnicas y competencias
- ✅ Proyectos realizados con CRUD completo
- ✅ Formulario de contacto
- ✅ Panel de administración con autenticación

## 🛠️ Tecnologías utilizadas
- **Backend:** PHP 8.2+, Laravel 11
- **Frontend:** Tailwind CSS 3, Blade
- **Base de datos:** MySQL
- **Control de versiones:** Git + GitHub
- **Entorno local:** XAMPP / Laravel Herd

## 📋 Requisitos previos
- PHP 8.2 o superior
- Composer
- Node.js y npm
- MySQL

## ⚙️ Instalación paso a paso

```bash
# 1. Clonar el repositorio
git clone https://github.com/tu-usuario/mi-portafolio.git
cd mi-portafolio

# 2. Instalar dependencias de PHP
composer install

# 3. Instalar dependencias de JavaScript
npm install

# 4. Copiar el archivo de configuración
cp .env.example .env

# 5. Generar la clave de la aplicación
php artisan key:generate

# 6. Configurar la base de datos en .env
#    DB_DATABASE=portafolio
#    DB_USERNAME=root
#    DB_PASSWORD=

# 7. Ejecutar las migraciones
php artisan migrate

# 8. Crear el enlace a la carpeta pública (imágenes subidas)
php artisan storage:link

# 9. Compilar los estilos
npm run build

# 10. Iniciar el servidor
php artisan serve
```

## 📁 Estructura del proyecto

```
mi-portafolio/
├── app/          # Código principal
├── config/       # Configuración
├── database/     # Migraciones y seeders
├── public/       # Archivos públicos
├── resources/    # Vistas y assets
├── routes/       # Rutas web y API
├── storage/      # Archivos generados
└── README.md     # ← ¡Estás aquí!
```

## 📝 Guía de uso

### Rutas principales

| Ruta           | Descripción                | Acceso                |
| -------------- | -------------------------- | --------------------- |
| `/`            | Página de inicio           | Público               |
| `/sobre-mi`    | Perfil profesional         | Público               |
| `/habilidades` | Tecnologías y competencias | Público               |
| `/proyectos`   | Portafolio de proyectos    | Público               |
| `/contacto`    | Formulario de contacto     | Público               |
| `/login`       | Panel de administración    | Solo administrador 🔒 |

## 🤝 Contribución
Este es un proyecto personal de portafolio, pero si encuentras algo que
mejorar, ¡los comentarios son bienvenidos! 😊

## 📧 Contacto
- **Autora:** Alicia Ramírez Cruz
- **Correo:** alicia.ejemplo@gmail.com
- **GitHub:** [github.com/tu-usuario](https://github.com/tu-usuario)
- **LinkedIn:** [linkedin.com/in/tu-perfil](https://linkedin.com/in/tu-perfil)

## 📄 Licencia
Este proyecto es de uso académico y personal.</code></pre>
@endverbatim
            <div class="note note-yellow">
                <p><strong>⚠️ Cuidado con los datos personales:</strong> el README es público. Pon solo un correo y perfiles que quieras mostrar, y nunca incluyas contraseñas, claves ni datos de tu <code>.env</code>.</p>
            </div>

            <h6 class="mt-4">🎯 Sintaxis básica de Markdown</h6>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Elemento</th><th>Código</th><th>Resultado</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Título</td><td><code># Título principal</code></td><td>Texto grande y en negrita</td></tr>
                        <tr><td>Subtítulo</td><td><code>## Subtítulo</code></td><td>Texto mediano (hasta <code>######</code>)</td></tr>
                        <tr><td>Negrita</td><td><code>**texto**</code></td><td><strong>texto</strong></td></tr>
                        <tr><td>Cursiva</td><td><code>*texto*</code></td><td><em>texto</em></td></tr>
                        <tr><td>Enlace</td><td><code>[texto](https://url)</code></td><td>Texto con enlace</td></tr>
                        <tr><td>Imagen</td><td><code>![descripción](ruta/imagen.png)</code></td><td>Muestra la imagen</td></tr>
                        <tr><td>Lista</td><td><code>- elemento</code></td><td>Viñetas</td></tr>
                        <tr><td>Lista numerada</td><td><code>1. elemento</code></td><td>Numeración</td></tr>
                        <tr><td>Cita</td><td><code>&gt; texto</code></td><td>Bloque de cita</td></tr>
                        <tr><td>Código en línea</td><td><code>`codigo`</code></td><td>Texto con formato de código</td></tr>
                        <tr><td>Bloque de código</td><td>Tres comillas invertidas, con el lenguaje (<code>```bash</code>)</td><td>Bloque con resaltado</td></tr>
                        <tr><td>Línea separadora</td><td><code>---</code></td><td>Una línea horizontal</td></tr>
                    </tbody>
                </table>
            </div>

            <h6 class="mt-4">✨ Ejemplo extra: agrega capturas y avisos</h6>
            <p>Un README con imágenes se entiende en segundos. Guarda las capturas en una carpeta del repositorio (por ejemplo <code>docs/</code>) y enlázalas con ruta relativa:</p>
@verbatim
<pre><code>## 📸 Capturas

![Página de inicio](docs/inicio.png)
![Panel de administración](docs/panel.png)

## 🌐 Demo en vivo
👉 https://mi-portafolio-alicia.onrender.com

## ✅ Estado del proyecto
En desarrollo activo — próxima mejora: modo oscuro.</code></pre>
@endverbatim

            <h6 class="mt-4">📝 Qué hacer después</h6>
            <ul>
                <li>Mantén el README actualizado: cada vez que cambies la instalación o agregues una función, revísalo.</li>
                <li>Prueba tus propias instrucciones en una carpeta limpia. Si algún paso falla, el README está incompleto.</li>
                <li>Agrega una <strong>licencia</strong> real (por ejemplo MIT) si quieres que otros puedan reutilizar tu código: crea un archivo <code>LICENSE</code> en la raíz.</li>
                <li>Previsualiza el resultado: GitHub y VS Code (<kbd>Ctrl</kbd> + <kbd>Shift</kbd> + <kbd>V</kbd>) muestran cómo se verá.</li>
            </ul>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 2. GIT                                                --}}
    {{-- ===================================================== --}}
    <div id="seccion2" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">2️⃣ Control de versiones con Git</h4>
        </div>
        <div class="card-body">

            <h6>📌 ¿Qué es y por qué usarlo?</h6>
            <p>Git es un sistema que <strong>registra cada cambio</strong> que haces en tus archivos. Te permite volver a versiones anteriores, trabajar sin miedo a perder nada y colaborar con otras personas. <strong>GitHub</strong> es el sitio web donde guardas una copia de tu repositorio en la nube.</p>

            <h6 class="mt-4">✅ Flujo de trabajo estándar</h6>
            <div class="note note-violet">
                <p class="mb-0"><strong>1️⃣ Modificar archivos</strong> → <strong>2️⃣ Seleccionar cambios</strong> (<code>git add</code>) → <strong>3️⃣ Confirmar</strong> (<code>git commit</code>) → <strong>4️⃣ Subir a GitHub</strong> (<code>git push</code>)</p>
            </div>
            <p>Los archivos viajan por tres zonas: tu <em>carpeta de trabajo</em>, el <em>área de preparación</em> (staging) y el <em>historial</em> (commits). <code>add</code> mueve de la primera a la segunda; <code>commit</code> de la segunda al historial.</p>

            <h6 class="mt-4">🔹 Comandos esenciales</h6>

            <p class="mb-1"><strong>Configuración inicial (solo una vez):</strong></p>
<pre><code>git config --global user.name "Alicia Ramírez Cruz"
git config --global user.email "tu-correo@ejemplo.com"</code></pre>

            <p class="mb-1"><strong>Iniciar un repositorio</strong> (en proyectos nuevos; <code>git clone</code> ya lo trae iniciado):</p>
<pre><code>git init</code></pre>

            <p class="mb-1"><strong>Ver el estado de tus archivos:</strong></p>
<pre><code>git status</code></pre>
            <ul>
                <li><code>modified</code> = archivo cambiado</li>
                <li><code>new file</code> = archivo nuevo en el área de preparación</li>
                <li><code>deleted</code> = archivo eliminado</li>
                <li><code>Untracked files</code> = archivos nuevos que Git todavía no sigue</li>
            </ul>

            <p class="mb-1"><strong>Agregar archivos al área de preparación:</strong></p>
<pre><code># Un archivo específico
git add nombre-archivo.php

# Todos los archivos
git add .</code></pre>

            <p class="mb-1"><strong>Guardar los cambios en el historial:</strong></p>
<pre><code>git commit -m "Agrega el formulario de contacto"</code></pre>

            <div class="note note-green">
                <h6>💡 Buenas prácticas en los mensajes de commit</h6>
                <ul>
                    <li>✅ Usa un solo idioma de forma consistente (español o inglés).</li>
                    <li>✅ Empieza con un verbo: "Agrega", "Corrige", "Actualiza", "Elimina".</li>
                    <li>✅ Sé breve pero descriptivo: que se entienda qué cambió sin abrir los archivos.</li>
                    <li>✅ Un commit = un cambio con sentido (no mezcles tres cosas distintas).</li>
                    <li>❌ Evita: "cambios varios", "actualización", "archivo", "asdf".</li>
                </ul>
            </div>

            <p class="mb-1 mt-3"><strong>Conectar con GitHub y subir:</strong> primero crea un repositorio vacío en github.com y copia su URL.</p>
<pre><code>git remote add origin https://github.com/tu-usuario/mi-portafolio.git
git branch -M main
git push -u origin main</code></pre>
            <p class="small">Después de la primera vez basta con <code>git push</code>. Al subir, GitHub te pedirá autenticación: usa tu cuenta mediante el navegador o un <em>token de acceso personal</em>; ya no acepta la contraseña de la cuenta.</p>

            <p class="mb-1"><strong>Ver el historial de cambios:</strong></p>
<pre><code>git log
git log --oneline      # versión resumida, una línea por commit</code></pre>
            <p>Muestra quién, cuándo, qué cambió y el mensaje de cada commit.</p>

            <p class="mb-1"><strong>Descargar cambios desde otro equipo o de GitHub:</strong></p>
<pre><code>git pull</code></pre>

            <h6 class="mt-4">🔁 Una sesión de trabajo completa (ejemplo)</h6>
<pre><code>git status                                   # ¿qué cambié?
git add .                                    # preparo todo
git commit -m "Agrega paginación al listado de proyectos"
git pull                                     # traigo lo que haya de nuevo
git push                                     # subo mis cambios</code></pre>

            <h6 class="mt-4">🌿 Ramas (branches): trabajar sin romper lo que funciona</h6>
            <p>Una rama es una línea de trabajo paralela. Haces una función nueva en una rama aparte y, cuando funciona, la unes a <code>main</code>.</p>
<pre><code>git checkout -b funcion-contacto      # crea la rama y cambia a ella
# ... trabajas y haces commits ...
git push -u origin funcion-contacto   # sube la rama

git checkout main                     # vuelve a la rama principal
git merge funcion-contacto            # une la rama a main
git branch -d funcion-contacto        # borra la rama ya unida</code></pre>
            <p>Un comando más moderno equivalente a <code>checkout -b</code> es <code>git switch -c nombre-rama</code>.</p>

            <h6 class="mt-4">↩️ Deshacer errores comunes</h6>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Situación</th><th>Comando</th></tr></thead>
                    <tbody>
                        <tr><td>Quitar un archivo del área de preparación (sin perder cambios)</td><td><code>git restore --staged archivo.php</code></td></tr>
                        <tr><td>Descartar los cambios sin guardar de un archivo</td><td><code>git restore archivo.php</code> <span class="text-muted">(⚠️ no se puede recuperar)</span></td></tr>
                        <tr><td>Corregir el mensaje del último commit (aún sin hacer push)</td><td><code>git commit --amend -m "Nuevo mensaje"</code></td></tr>
                        <tr><td>Deshacer un commit ya subido, sin reescribir el historial</td><td><code>git revert &lt;id-del-commit&gt;</code></td></tr>
                    </tbody>
                </table>
            </div>

            <h6 class="mt-4">📌 El archivo <code>.gitignore</code> — ¡muy importante!</h6>
            <p>Le dice a Git <strong>qué archivos NO debe subir</strong> a GitHub. Laravel ya trae uno configurado, pero asegúrate de que incluya:</p>
<pre><code>/vendor/
/node_modules/
/.env
/public/storage
/public/build
/storage/*.key
*.log
.DS_Store</code></pre>

            <div class="note note-red">
                <p><strong>⚠️ NUNCA subas:</strong> contraseñas, claves de API, la carpeta <code>vendor/</code> o <code>node_modules/</code> (se regeneran con <code>composer install</code> y <code>npm install</code>) ni información personal. El archivo <code>.env</code> NUNCA va a GitHub.</p>
            </div>

            <h6 class="mt-4">🚨 Si ya subiste el <code>.env</code> por error</h6>
            <p>Borrarlo en un commit nuevo <strong>no basta</strong>: el archivo sigue en el historial. Haz esto, en orden:</p>
            <ol>
                <li><strong>Cambia de inmediato</strong> todas las contraseñas y claves que contenía (base de datos, correo, APIs) y genera un nuevo <code>APP_KEY</code> con <code>php artisan key:generate</code>. Considéralas comprometidas.</li>
                <li>Deja de seguir el archivo y evita que vuelva a subirse:
<pre><code>git rm --cached .env
echo ".env" &gt;&gt; .gitignore
git add .gitignore
git commit -m "Deja de versionar el archivo .env"
git push</code></pre>
                </li>
                <li>Si el repositorio es público, limpia también el historial con una herramienta como <code>git filter-repo</code>. Pero lo realmente seguro es el paso 1.</li>
            </ol>

            <h6 class="mt-4">✨ Ejemplo extra: mensajes con prefijo</h6>
            <p>Muchos equipos anteponen el tipo de cambio al mensaje (convención <em>Conventional Commits</em>). Facilita leer el historial:</p>
<pre><code>git commit -m "feat: agrega formulario de contacto"
git commit -m "fix: corrige error 419 al enviar el formulario"
git commit -m "docs: actualiza el README con los pasos de despliegue"
git commit -m "refactor: mueve la validación a un Form Request"</code></pre>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 3. DESPLIEGUE                                         --}}
    {{-- ===================================================== --}}
    <div id="seccion3" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">3️⃣ Opciones de despliegue en la nube</h4>
        </div>
        <div class="card-body">

            <h6>📌 ¿Qué es desplegar?</h6>
            <p>Es subir tu proyecto desde tu computadora a un servidor en internet para que <strong>cualquier persona pueda visitarlo desde cualquier lugar</strong>.</p>

            <h6 class="mt-4">✅ Requisitos antes de desplegar</h6>
            <ol>
                <li>Tu código está en GitHub (sin el <code>.env</code>).</li>
                <li>Verificaste que <code>npm run build</code> funciona (genera los estilos y scripts optimizados).</li>
                <li>Actualizaste tu <code>README.md</code>.</li>
                <li>Tienes listos los datos de la base de datos y las variables de entorno de producción.</li>
                <li>Probaste el proyecto desde cero en otra carpeta (<code>composer install</code>, <code>.env</code>, <code>migrate</code>).</li>
            </ol>

            <h6 class="mt-4">⚙️ Variables de entorno para producción</h6>
            <p>En el servidor <strong>no</strong> subes tu <code>.env</code>: configuras estas variables en el panel de la plataforma.</p>
<pre><code>APP_NAME="Portafolio Alicia"
APP_ENV=production
APP_KEY=base64:...            # genera uno con: php artisan key:generate --show
APP_DEBUG=false               # ¡nunca true en producción!
APP_URL=https://mi-portafolio-alicia.onrender.com

DB_CONNECTION=mysql
DB_HOST=...                   # los datos los da tu proveedor de base de datos
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...</code></pre>
            <div class="note note-red">
                <p><strong>⚠️ <code>APP_DEBUG=true</code> en producción</strong> muestra a cualquier visitante rutas, código y datos de configuración cuando ocurre un error. Siempre en <code>false</code>.</p>
            </div>

            <h6 class="mt-4">📋 Plataformas populares para Laravel</h6>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Plataforma</th><th>Dificultad</th><th>Costo</th><th>¿Para quién?</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><strong>Laravel Forge / Vapor</strong></td><td>Fácil / Media</td><td>Pago</td><td>Proyectos profesionales</td></tr>
                        <tr><td><strong>Railway</strong></td><td>Fácil</td><td>Prueba gratuita / pago por uso</td><td>Estudiantes y proyectos pequeños ✅</td></tr>
                        <tr><td><strong>Render</strong></td><td>Fácil</td><td>Plan gratuito con límites</td><td>Excelente para portafolios ✅</td></tr>
                        <tr><td><strong>Fly.io</strong></td><td>Media</td><td>Pago por uso</td><td>Aplicaciones completas</td></tr>
                        <tr><td><strong>DigitalOcean</strong></td><td>Media-Alta</td><td>Pago</td><td>Proyectos en crecimiento</td></tr>
                        <tr><td><strong>cPanel (hosting compartido)</strong></td><td>Media</td><td>Pago económico</td><td>Sitios sencillos</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="small">Los planes gratuitos y sus límites cambian con frecuencia (por ejemplo, un sitio gratuito puede "dormirse" tras un rato sin visitas o la base de datos gratuita puede caducar). Revisa las condiciones vigentes en la página de cada plataforma antes de elegir.</p>

            <h6 class="mt-4">🧪 Ejemplo: despliegue en Render con Docker</h6>
            <div class="note note-yellow">
                <p><strong>⚠️ Nota importante:</strong> Render no ofrece un entorno de ejecución nativo para PHP. Para publicar Laravel ahí se usa <strong>Docker</strong>, y se agrega un archivo llamado <code>Dockerfile</code> al proyecto. No necesitas dominar Docker: copia el ejemplo de abajo. Tampoco conviene usar <code>php artisan serve</code> en producción, porque está pensado solo para desarrollo; en su lugar usamos Apache.</p>
            </div>

            <div class="note note-green">
                <h6>✅ Paso 1: preparar el repositorio</h6>
                <p>Tu código debe estar en GitHub y actualizado. En la raíz del proyecto crea el archivo <code>Dockerfile</code>:</p>
@verbatim
<pre><code># ---------- Etapa 1: compilar los estilos y scripts (Vite) ----------
FROM node:20-alpine AS assets
WORKDIR /app
COPY . .
RUN npm ci &amp;&amp; npm run build

# ---------- Etapa 2: aplicación PHP con Apache ----------
FROM php:8.3-apache

RUN apt-get update &amp;&amp; apt-get install -y git unzip libzip-dev libpng-dev libonig-dev \
    &amp;&amp; docker-php-ext-install pdo_mysql mbstring zip gd \
    &amp;&amp; a2enmod rewrite \
    &amp;&amp; rm -rf /var/lib/apt/lists/*

# Apache debe servir la carpeta /public de Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    &amp;&amp; chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80

# Ejecuta las migraciones al arrancar y levanta Apache
CMD ["sh", "-c", "php artisan migrate --force &amp;&amp; apache2-foreground"]</code></pre>
@endverbatim
                <p class="small">Si usas PostgreSQL (la base de datos que ofrece Render), cambia <code>pdo_mysql</code> por <code>pdo_pgsql</code> (y agrega <code>libpq-dev</code> a <code>apt-get install</code>). Sube el <code>Dockerfile</code> con <code>git add Dockerfile</code>, <code>git commit</code> y <code>git push</code>.</p>
            </div>

            <div class="note note-green">
                <h6>✅ Paso 2: crear cuenta en Render</h6>
                <p>Entra a <a href="https://render.com" target="_blank" rel="noopener">render.com</a> y regístrate con tu cuenta de GitHub.</p>
            </div>

            <div class="note note-green">
                <h6>✅ Paso 3: crear el servicio web</h6>
                <ol>
                    <li>Botón <strong>New +</strong> → <strong>Web Service</strong>.</li>
                    <li>Selecciona tu repositorio de GitHub.</li>
                    <li>Configura:
                        <ul>
                            <li><strong>Name:</strong> <code>mi-portafolio-alicia</code></li>
                            <li><strong>Language / Runtime:</strong> <code>Docker</code> (detecta tu <code>Dockerfile</code>)</li>
                            <li><strong>Branch:</strong> <code>main</code></li>
                        </ul>
                    </li>
                    <li>En <strong>Environment Variables</strong> agrega las variables de producción de la sección anterior (<code>APP_ENV</code>, <code>APP_KEY</code>, <code>APP_DEBUG=false</code>, <code>APP_URL</code> y las de la base de datos). Son las de un entorno de producción, no copies contraseñas de tu equipo local.</li>
                    <li>Haz clic en <strong>Create Web Service</strong>.</li>
                </ol>
                <p>⏳ Espera unos minutos mientras se construye la imagen y se inicia el servicio. Puedes seguir el avance en la pestaña <em>Logs</em>.</p>
            </div>

            <div class="note note-green">
                <h6>✅ Paso 4: base de datos</h6>
                <p>Render ofrece bases de datos <strong>PostgreSQL</strong> administradas. Crea una desde <strong>New +</strong>, copia los datos de conexión que te muestra y ponlos en las variables <code>DB_*</code> de tu servicio, con <code>DB_CONNECTION=pgsql</code>. Si prefieres MySQL, puedes contratarlo en otro proveedor y usar sus datos de conexión.</p>
            </div>

            <div class="note note-green">
                <h6>✅ Paso 5: ¡listo! 🎉</h6>
                <p>Tu sitio queda en vivo en la dirección <code>https://tu-servicio.onrender.com</code> que Render te asigna, con HTTPS incluido. ¡Compártelo! Cada <code>git push</code> a <code>main</code> vuelve a desplegar automáticamente.</p>
            </div>

            <h6 class="mt-4">🌐 Otras rutas de despliegue</h6>
            <ul>
                <li><strong>Railway:</strong> conectas el repositorio y detecta Laravel por sí solo; agregas una base de datos desde el panel y pones las variables de entorno.</li>
                <li><strong>Hosting compartido con cPanel:</strong> subes los archivos por FTP o el administrador de archivos, apuntas el dominio a la carpeta <code>public/</code> y creas el <code>.env</code> en el servidor. Es la opción más económica, pero con menos control.</li>
                <li><strong>Forge / VPS:</strong> un servidor propio administrado; la opción profesional cuando el proyecto crece.</li>
            </ul>

            <h6 class="mt-4">🛠️ Comandos útiles después de desplegar</h6>
<pre><code>php artisan migrate --force        # aplica migraciones sin pedir confirmación (producción)
php artisan storage:link           # enlace para archivos subidos
php artisan optimize               # cachea configuración, rutas y vistas para ir más rápido
php artisan optimize:clear         # limpia esas cachés si algo cambió y no se refleja</code></pre>
            <div class="note note-yellow">
                <p><strong>⚠️ Archivos subidos:</strong> en plataformas como Render el disco del servicio es temporal y se borra en cada despliegue, así que las imágenes que subas desde el formulario <strong>se perderán</strong>. Para producción usa almacenamiento externo (por ejemplo S3 con <code>FILESYSTEM_DISK=s3</code>) o un disco persistente de pago.</p>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 4. CÓDIGO LIMPIO                                      --}}
    {{-- ===================================================== --}}
    <div id="seccion4" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">4️⃣ Código limpio y mantenible</h4>
        </div>
        <div class="card-body">

            <h6>📌 ¿Qué es el código limpio?</h6>
            <p>Código <strong>fácil de leer, entender y modificar</strong>, por ti y por cualquier otra persona. Debe verse como si lo hubiera escrito alguien que se preocupa por quien lo va a leer después.</p>

            <h6 class="mt-4">✅ Principios clave</h6>

            <h6 class="mt-3">📝 1. Nombres claros y descriptivos</h6>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>❌ Malo</th><th>✅ Bueno</th></tr></thead>
                    <tbody>
                        <tr><td><code>$p</code></td><td><code>$proyecto</code></td></tr>
                        <tr><td><code>datos()</code></td><td><code>obtenerProyectosPublicados()</code></td></tr>
                        <tr><td><code>ctrl1.php</code></td><td><code>ProyectoController.php</code></td></tr>
                        <tr><td><code>$x = 18;</code></td><td><code>$edadMinima = 18;</code></td></tr>
                    </tbody>
                </table>
            </div>
            <div class="note note-blue">
                <p>💡 Si necesitas un comentario para explicar <em>qué hace</em> algo, probablemente el nombre no es el correcto.</p>
            </div>
            <p><strong>Convenciones de Laravel que conviene seguir:</strong> clases en <code>PascalCase</code> (<code>ProyectoController</code>), métodos y variables en <code>camelCase</code> (<code>$nombreCompleto</code>), tablas en plural y <code>snake_case</code> (<code>proyectos</code>), modelos en singular (<code>Proyecto</code>).</p>

            <h6 class="mt-4">📝 2. Estructura consistente</h6>
            <ul>
                <li>Usa sangría uniforme (4 espacios en PHP).</li>
                <li>Abre las llaves <code>{</code> siempre de la misma manera. El estándar PSR-12 de PHP las pone en línea nueva para clases y métodos, y al final de la línea para <code>if</code>, <code>foreach</code>, etc.</li>
                <li>Deja espacios entre operadores: <code>$a = $b + $c;</code>, no <code>$a=$b+$c;</code>.</li>
            </ul>
            <p>Laravel incluye una herramienta que lo ordena por ti: <strong>Pint</strong>.</p>
<pre><code>./vendor/bin/pint           # corrige el formato de todo el proyecto
./vendor/bin/pint --test    # solo muestra qué cambiaría</code></pre>
            <p class="small">En proyectos creados desde Laravel 10 Pint ya viene instalado; si no lo tienes, instálalo con <code>composer require laravel/pint --dev</code>.</p>

            <h6 class="mt-4">📝 3. Una función = una tarea</h6>
<pre><code>// ❌ Malo: hace demasiadas cosas
function gestionarProyecto() { ... }

// ✅ Bueno: cada función tiene un propósito claro
function crearProyecto() { ... }
function validarDatosProyecto() { ... }
function guardarImagenProyecto() { ... }</code></pre>

            <p><strong>Ejemplo real en Laravel — un controlador "gordo" frente a uno ordenado:</strong></p>
@verbatim
<pre><code>// ❌ Todo mezclado en el controlador
public function store(Request $request)
{
    if (! $request->nombre || strlen($request->nombre) &gt; 255) {
        return back()-&gt;with('error', 'Nombre inválido');
    }
    $ruta = null;
    if ($request-&gt;hasFile('imagen')) {
        $ruta = $request-&gt;file('imagen')-&gt;store('proyectos', 'public');
    }
    Proyecto::create(['nombre' =&gt; $request-&gt;nombre, 'imagen' =&gt; $ruta]);
    return redirect('/proyectos');
}

// ✅ Cada pieza hace una sola cosa
public function store(ProyectoRequest $request)          // 1. la validación vive en su clase
{
    $datos = $request-&gt;validated();

    if ($request-&gt;hasFile('imagen')) {
        $datos['imagen'] = $request-&gt;file('imagen')-&gt;store('proyectos', 'public');
    }

    Proyecto::create($datos);                             // 2. el modelo guarda

    return redirect()-&gt;route('proyectos.index')          // 3. rutas con nombre
                     -&gt;with('exito', 'Proyecto creado');
}</code></pre>
@endverbatim

            <h6 class="mt-4">📝 4. Comentarios útiles</h6>
            <ul>
                <li>✅ Explica el <strong>por qué</strong> de algo, no el <strong>qué</strong> (el código ya dice qué hace).</li>
                <li>❌ No comentes lo obvio.</li>
                <li>❌ No dejes código viejo comentado: para eso existe Git.</li>
            </ul>
@verbatim
<pre><code>// ❌ Innecesario
$nombre = $request-&gt;input('nombre'); // Asigno el nombre

// ✅ Útil: explica una decisión que no es evidente
// La API externa solo acepta nombres de hasta 50 caracteres.
$nombre = Str::limit($request-&gt;input('nombre'), 50, '');</code></pre>
@endverbatim

            <h6 class="mt-4">📝 5. No repitas código — principio DRY</h6>
            <p><strong>Don't Repeat Yourself</strong>: si escribes lo mismo más de dos veces, conviértelo en una función, un componente o una plantilla.</p>
@verbatim
<pre><code>{{-- ❌ Repetido en cada página --}}
&lt;footer&gt;
    &lt;p&gt;&amp;copy; 2026 Alicia Ramírez Cruz. Todos los derechos reservados.&lt;/p&gt;
&lt;/footer&gt;

{{-- ✅ Se escribe una vez en: resources/views/components/footer.blade.php --}}
{{-- y se usa en cualquier vista así: --}}
&lt;x-footer /&gt;</code></pre>
@endverbatim
            <p>Lo mismo aplica en PHP: si las mismas reglas de validación aparecen en <code>store()</code> y <code>update()</code>, muévelas a un <em>Form Request</em> (Unidad 3).</p>

            <h6 class="mt-4">📝 6. Manejo de errores</h6>
            <ul>
                <li>✅ Valida siempre los datos que vienen del usuario.</li>
                <li>✅ Usa mensajes claros y no muestres errores técnicos al usuario final.</li>
                <li>✅ Registra el error técnico en el log, pero muestra algo amigable.</li>
            </ul>
@verbatim
<pre><code>use Illuminate\Support\Facades\Log;

try {
    Proyecto::create($datos);
} catch (\Exception $e) {
    // Para el desarrollador: queda en storage/logs/laravel.log
    Log::error('Error al crear proyecto: ' . $e-&gt;getMessage());

    // Para el usuario: un mensaje amigable
    return back()
        -&gt;withInput()
        -&gt;with('error', 'No se pudo guardar el proyecto. Inténtalo más tarde.');
}</code></pre>
@endverbatim
            <p class="small">Un <code>try/catch</code> sirve para fallos <em>inesperados</em> (base de datos caída, disco lleno). Los errores de datos del usuario se resuelven con <code>validate()</code>, no con <code>try/catch</code>.</p>

            <h6 class="mt-4">📝 7. Seguridad básica</h6>
            <ul>
                <li>✅ Nunca confíes en los datos del usuario: valida siempre (<code>validate()</code>).</li>
                <li>✅ Usa <code>@@csrf</code> en todos los formularios que no sean GET.</li>
                <li>✅ No pongas contraseñas ni claves en el código: van en el <code>.env</code>.</li>
                <li>✅ Usa HTTPS en producción y <code>APP_DEBUG=false</code>.</li>
                <li>✅ Protege las rutas privadas con el middleware <code>auth</code>.</li>
            </ul>
            <p>Laravel ya te protege de dos de los ataques más comunes, siempre que lo uses como se espera:</p>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Ataque</th><th>Cómo te defiende Laravel</th><th>Qué debes evitar</th></tr></thead>
                    <tbody>
                        <tr>
                            <td><strong>Inyección SQL</strong></td>
                            <td>Eloquent y el constructor de consultas usan parámetros preparados.</td>
                            <td>Armar consultas uniendo texto del usuario: <code>DB::select("... WHERE id = $id")</code></td>
                        </tr>
                        <tr>
                            <td><strong>XSS</strong> (inyectar scripts en la página)</td>
                            <td>Blade escapa el contenido con <code>@{{ $variable }}</code>.</td>
                            <td>Usar <code>@{!! $variable !!}</code> con texto que escribió un usuario.</td>
                        </tr>
                        <tr>
                            <td><strong>CSRF</strong> (formularios falsos)</td>
                            <td>El token de <code>@@csrf</code> en cada formulario.</td>
                            <td>Quitar el middleware o excluir rutas sin motivo.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="note note-yellow">
                <p><strong>💡 Una aclaración frecuente:</strong> <code>htmlspecialchars()</code> protege contra XSS, <em>no</em> contra inyección SQL. De la inyección SQL te protegen los parámetros preparados. Como Blade ya escapa por ti, normalmente no necesitas llamar a <code>htmlspecialchars()</code> a mano.</p>
            </div>

            <h6 class="mt-4">✨ Ejemplo extra: antes y después de una vista</h6>
@verbatim
<pre><code>{{-- ❌ Lógica de negocio dentro de la vista --}}
@php
    $total = 0;
    foreach ($pedidos as $p) { $total += $p-&gt;precio * 1.16; }
@endphp
&lt;p&gt;Total: {{ $total }}&lt;/p&gt;

{{-- ✅ El cálculo vive en el modelo o el controlador; la vista solo muestra --}}
&lt;p&gt;Total: {{ $totalConIva }}&lt;/p&gt;</code></pre>
@endverbatim

            <h6 class="mt-4">📌 Lista de verificación de buenas prácticas</h6>
            <p>Antes de considerar tu proyecto terminado, revisa (puedes marcar las casillas mientras avanzas):</p>
            <div class="table-responsive">
                <table>
                    <thead><tr><th style="width:3.5rem;">✅</th><th>Punto</th></tr></thead>
                    <tbody>
                        <tr><td><input type="checkbox" aria-label="README completo"></td><td>Tengo un archivo <code>README.md</code> completo y claro</td></tr>
                        <tr><td><input type="checkbox" aria-label="Git"></td><td>Uso Git con mensajes de commit descriptivos</td></tr>
                        <tr><td><input type="checkbox" aria-label="Sin archivos sensibles"></td><td>No subí archivos sensibles a GitHub (<code>.env</code>, contraseñas)</td></tr>
                        <tr><td><input type="checkbox" aria-label="Variables de entorno"></td><td>Mis variables de entorno están configuradas</td></tr>
                        <tr><td><input type="checkbox" aria-label="Nombres claros"></td><td>Los nombres de mis archivos, clases y variables son claros</td></tr>
                        <tr><td><input type="checkbox" aria-label="Sin repetición"></td><td>No repito el mismo código en varios lugares</td></tr>
                        <tr><td><input type="checkbox" aria-label="Validación"></td><td>Valido los datos que ingresa el usuario</td></tr>
                        <tr><td><input type="checkbox" aria-label="Otro equipo"></td><td>Mi código funciona en otro equipo que no sea el mío</td></tr>
                        <tr><td><input type="checkbox" aria-label="Desplegado"></td><td>Mi sitio está desplegado y accesible en internet</td></tr>
                        <tr><td><input type="checkbox" aria-label="Debug apagado"></td><td>En producción tengo <code>APP_DEBUG=false</code></td></tr>
                        <tr><td><input type="checkbox" aria-label="Seis meses"></td><td>Si regreso en 6 meses, entenderé qué hice</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- 5. RESUMEN                                            --}}
    {{-- ===================================================== --}}
    <div id="seccion5" class="card">
        <div class="card-header">
            <h4 class="text-primary mb-1">📝 Resumen — lo que debes dominar al finalizar la Unidad 5</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Tema</th><th>Lo que aprendiste ✅</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>README.md</strong></td>
                            <td>Crear documentación clara de tu proyecto: descripción, tecnologías, instalación, uso y contacto, escrita en Markdown.</td>
                        </tr>
                        <tr>
                            <td><strong>Git y GitHub</strong></td>
                            <td>Controlar versiones y historial, escribir buenos commits, trabajar con ramas, usar <code>.gitignore</code> y reaccionar si se sube el <code>.env</code> por error.</td>
                        </tr>
                        <tr>
                            <td><strong>Despliegue</strong></td>
                            <td>Conocer las opciones en la nube, configurar variables de producción y publicar un proyecto Laravel (por ejemplo, en Render con Docker).</td>
                        </tr>
                        <tr>
                            <td><strong>Código limpio</strong></td>
                            <td>Escribir código legible, sin repeticiones, con manejo de errores y seguridad básica, siguiendo las convenciones de Laravel.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="note note-green mb-0">
                <p><strong>🎯 Meta final:</strong> tu portafolio no solo funciona: está bien documentado, respaldado, publicado y escrito con calidad profesional. ¡Exactamente lo que buscan los empleadores! 💪😊</p>
            </div>
        </div>
    </div>

</div>
@endsection

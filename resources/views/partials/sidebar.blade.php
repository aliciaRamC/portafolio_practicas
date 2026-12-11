{{-- Botón para mostrar/ocultar sidebar --}}
<button id="sidebarToggle" class="btn btn-primary position-fixed" style="top: 1rem; left: 1rem; z-index: 1050; transition: all 0.3s ease;">
    <i class="bi bi-list fs-4"></i>
</button>

{{-- Barra Lateral --}}
<aside class="sidebar" id="sidebar" style="width: 280px; transition: transform 0.3s ease, width 0.3s ease;">
  {{-- Logo / Marca --}}
  <a href="{{ route('dashboard') }}" class="brand d-flex align-items-center gap-3 px-3 py-4 mb-2 text-decoration-none">
    <span class="brand-logo d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 42px; height: 42px; background: linear-gradient(135deg, var(--violet-500), var(--violet-700));">
      <i class="bi bi-graph-up-arrow text-white fs-5"></i>
    </span>
    <span class="brand-text fw-semibold fs-6">{{ config('app.name', 'Violeta Admin') }}</span>
  </a>

  {{-- Navegación --}}
  <nav class="nav flex-column px-2">
    {{-- Sección: Principal --}}
    <div class="nav-caption small fw-semibold text-uppercase px-3 py-2 mt-2 mb-1" style="color: var(--violet-400);">Principal</div>

    <a class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 mb-1 {{ request()->routeIs('dashboard') ? 'active' : '' }}"
       href="{{ route('dashboard') }}">
      <i class="bi bi-house-door fs-5"></i>
      <span>Panel de Control</span>
    </a>

    {{-- Sección: UI Componentes --}}
    <div class="nav-caption small fw-semibold text-uppercase px-3 py-2 mt-4 mb-1" style="color: var(--violet-400);">Componentes UI</div>

    <a class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 mb-1 {{ request()->routeIs('ui.color') ? 'active' : '' }}"
       href="{{ route('ui.color') }}">
      <i class="bi bi-palette fs-5"></i>
      <span>Paleta de Colores</span>
    </a>

    <a class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 mb-1 {{ request()->routeIs('ui.tipografia') ? 'active' : '' }}"
       href="{{ route('ui.tipografia') }}">
      <i class="bi bi-type fs-5"></i>
      <span>Tipografía</span>
    </a>

    <a class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 mb-1 {{ request()->routeIs('ui.iconos') ? 'active' : '' }}"
       href="{{ route('ui.iconos') }}">
      <i class="bi bi-grid-3x3-gap fs-5"></i>
      <span>Iconos</span>
    </a>

    {{-- Sección: Páginas de Ejemplo --}}
    <div class="nav-caption small fw-semibold text-uppercase px-3 py-2 mt-4 mb-1" style="color: var(--violet-400);">Páginas</div>

    <a class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 mb-1 {{ request()->routeIs('ejemplo') ? 'active' : '' }}"
       href="{{ route('ejemplo') }}">
      <i class="bi bi-file-earmark-text fs-5"></i>
      <span>Página de Ejemplo</span>
    </a>

    {{-- Sección: Unidades --}}
    <div class="nav-caption small fw-semibold text-uppercase px-3 py-2 mt-4 mb-1" style="color: var(--violet-400);">Contenido</div>

    <a class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 mb-1 {{ request()->is('*/unidad/1') ? 'active' : '' }}"
       href="{{ url('/unidad/1') }}">
      <i class="bi bi-book fs-5"></i>
      <span>Unidad 1 — Fundamentos</span>
    </a>

    {{-- Sección: Menú Anidado --}}
    <div class="nav-caption small fw-semibold text-uppercase px-3 py-2 mt-4 mb-1" style="color: var(--violet-400);">Menús</div>

    <a class="nav-link d-flex align-items-center justify-content-between px-3 py-2 rounded-3 mb-1"
       data-bs-toggle="collapse" href="#menuNiveles" role="button" aria-expanded="false" aria-controls="menuNiveles">
      <div class="d-flex align-items-center gap-3">
        <i class="bi bi-folder2-open fs-5"></i>
        <span>Niveles de Menú</span>
      </div>
      <i class="bi bi-chevron-right chevron small transition-icon"></i>
    </a>

    <div class="collapse submenu ps-4" id="menuNiveles">
      <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 mb-1 small" href="#">
        <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>Opción 2.1
      </a>
      <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 mb-1 small" href="#">
        <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>Opción 2.2
      </a>
    </div>
  </nav>

  {{-- Espaciado flexible --}}
  <div class="flex-grow-1"></div>

  {{-- Sección: Sesión --}}
  <div class="px-3 py-3 mt-4 border-top mx-3" style="border-color: var(--violet-100) !important;">
    <a class="nav-link d-flex align-items-center gap-3 px-3 py-2 rounded-3 text-danger"
       href="{{ route('login') }}"
       onclick="event.preventDefault();document.getElementById('logout-form').submit();">
      <i class="bi bi-box-arrow-right fs-5"></i>
      <span>Cerrar Sesión</span>
    </a>
  </div>

  {{-- Formulario de logout --}}
  <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
</aside>

{{-- JavaScript para mostrar/ocultar --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    let sidebarHidden = false;

    // Posición inicial del botón
    toggleBtn.style.left = '1rem';

    toggleBtn.addEventListener('click', function() {
        if (!sidebarHidden) {
            // Ocultar sidebar
            sidebar.style.transform = 'translateX(-100%)';
            toggleBtn.style.left = '0.5rem';
            toggleBtn.innerHTML = '<i class="bi bi-list fs-4"></i>';
        } else {
            // Mostrar sidebar
            sidebar.style.transform = 'translateX(0)';
            toggleBtn.style.left = 'calc(280px + 0.5rem)';
            toggleBtn.innerHTML = '<i class="bi bi-x-lg fs-4"></i>';
        }
        sidebarHidden = !sidebarHidden;
    });

    // Ajustar automáticamente en pantallas pequeñas
    function checkScreenSize() {
        if (window.innerWidth < 768 && !sidebarHidden) {
            sidebar.style.transform = 'translateX(-100%)';
            toggleBtn.style.left = '0.5rem';
            sidebarHidden = true;
        } else if (window.innerWidth >= 768 && sidebarHidden) {
            sidebar.style.transform = 'translateX(0)';
            toggleBtn.style.left = 'calc(280px + 0.5rem)';
            sidebarHidden = false;
        }
    }

    window.addEventListener('resize', checkScreenSize);
    checkScreenSize();
});
</script>

<style>
/* Estilo base de la barra lateral */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    z-index: 1040;
    overflow-y: auto;
    background: linear-gradient(180deg, #3b0764 0%, #2e1065 100%);
    color: white;
    transform: translateX(0);
    transition: transform 0.3s ease-in-out;
}

/* Cuando está oculta */
.sidebar.hidden {
    transform: translateX(-100%);
}

/* Enlaces de navegación */
.sidebar .nav-link {
    color: rgba(255, 255, 255, 0.7);
    transition: all 0.2s ease;
}

.sidebar .nav-link:hover {
    color: white;
    background: rgba(139, 92, 246, 0.25);
}

.sidebar .nav-link.active {
    color: white;
    background: rgba(139, 92, 246, 0.4);
}

/* Submenú */
.sidebar .submenu .nav-link {
    color: rgba(255, 255, 255, 0.6);
}

.sidebar .submenu .nav-link:hover {
    color: white;
}

/* Botón toggle */
#sidebarToggle {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    border: none;
    color: white;
    box-shadow: 0 2px 8px rgba(124, 58, 237, 0.3);
}

#sidebarToggle:hover {
    background: linear-gradient(135deg, #7c3aed, #6d28d9);
    color: white;
}

/* Ajustar el contenido principal */
@media (min-width: 768px) {
    .main-content {
        margin-left: 280px;
        transition: margin-left 0.3s ease;
    }

    .main-content.sidebar-hidden {
        margin-left: 0;
    }
}
</style>

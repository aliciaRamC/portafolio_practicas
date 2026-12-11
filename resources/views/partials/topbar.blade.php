<header class="topbar px-4 py-3 d-flex align-items-center justify-content-between bg-white border-bottom shadow-sm" style="border-color: var(--violet-100) !important;">
  {{-- Lado izquierdo: Menú y título --}}
  <div class="d-flex align-items-center gap-3">
    <button class="btn-icon p-2 rounded-3" id="menuToggle" aria-label="Menú" style="background: var(--violet-50);">
      <i class="bi bi-list fs-5" style="color: var(--violet-600);"></i>
    </button>

    <button class="btn-icon p-2 rounded-3 d-none d-md-flex" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="Buscar" style="background: var(--violet-50);">
      <i class="bi bi-search" style="color: var(--violet-600);"></i>
    </button>

    <div class="d-none d-lg-block ms-2">
      <span class="text-muted small">Hola, </span>
      <span class="fw-semibold" style="color: var(--violet-800);">{{ auth()->user()->name ?? 'Usuario' }}</span>
    </div>
  </div>

  {{-- Lado derecho: Acciones --}}
  <div class="d-flex align-items-center gap-2">
    {{-- 🌙 Cambio de Tema --}}
    <button class="btn-icon p-2 rounded-3 position-relative" id="themeToggle" title="Cambiar tema" style="background: var(--violet-50);">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="var(--violet-600)" viewBox="0 0 16 16" class="theme-icon-light">
        <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 0a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
      </svg>
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="var(--violet-600)" viewBox="0 0 16 16" class="theme-icon-dark d-none">
        <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.328 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .817.073.732.732 0 0 1 .088 1.065A8.155 8.155 0 0 1 8.125 16C3.438 16 0 12.588 0 7.208 0 3.122 2.114.736 5.125.07A.752.752 0 0 1 6 .278z"/>
      </svg>
    </button>

    {{-- 🔔 Notificaciones --}}
    <div class="dropdown">
      <button class="btn-icon p-2 rounded-3 position-relative" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notificaciones" style="background: var(--violet-50);">
        <i class="bi bi-bell" style="color: var(--violet-600);"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; padding: 2px 5px;">3</span>
      </button>
      <div class="dropdown-menu dropdown-menu-end p-0 shadow-lg border-0 rounded-3" style="width: 340px;">
        <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom" style="border-color: var(--violet-100) !important;">
          <h6 class="mb-0 fw-semibold">🔔 Notificaciones</h6>
          <a href="#" class="small text-decoration-none" style="color: var(--violet-600);">Marcar leídas</a>
        </div>
        <div class="py-2">
          <a href="#" class="dropdown-item px-4 py-3 border-bottom">
            <div class="d-flex align-items-start gap-3">
              <span class="d-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; background: var(--violet-100); color: var(--violet-600);">
                <i class="bi bi-person-check"></i>
              </span>
              <div class="flex-grow-1">
                <p class="mb-1 small fw-medium">Nuevo usuario registrado</p>
                <span class="small text-muted">Hace 5 minutos</span>
              </div>
            </div>
          </a>
          <a href="#" class="dropdown-item px-4 py-3 border-bottom">
            <div class="d-flex align-items-start gap-3">
              <span class="d-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; background: rgba(20, 184, 166, 0.1); color: var(--teal);">
                <i class="bi bi-cart-check"></i>
              </span>
              <div class="flex-grow-1">
                <p class="mb-1 small fw-medium">Nueva venta confirmada</p>
                <span class="small text-muted">Hace 1 hora</span>
              </div>
            </div>
          </a>
          <a href="#" class="dropdown-item px-4 py-3">
            <div class="d-flex align-items-start gap-3">
              <span class="d-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; background: rgba(245, 158, 11, 0.1); color: var(--amber);">
                <i class="bi bi-exclamation-triangle"></i>
              </span>
              <div class="flex-grow-1">
                <p class="mb-1 small fw-medium">Revisa tu suscripción</p>
                <span class="small text-muted">Ayer</span>
              </div>
            </div>
          </a>
        </div>
        <div class="px-4 py-2 border-top bg-light rounded-bottom-3" style="border-color: var(--violet-100) !important;">
          <a href="#" class="d-block text-center small fw-medium" style="color: var(--violet-600);">Ver todas las notificaciones</a>
        </div>
      </div>
    </div>

    {{-- ⚙️ Ajustes --}}
    <div class="dropdown">
      <button class="btn-icon p-2 rounded-3" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ajustes" style="background: var(--violet-50);">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="var(--violet-600)" viewBox="0 0 16 16">
          <path d="M8 15a7 7 0 1 1 0-14 7 7 0 0 1 0 14zM8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0z"/>
          <path d="M9.143 6.716l-.273-.935A2 2 0 0 0 8.05 5a2 2 0 0 0-.82.181l-.274.935a.5.5 0 0 1-.34.342l-.935.274A2 2 0 0 0 5 7.95a2 2 0 0 0 .181.82l.935.273a.5.5 0 0 1 .342.341l.274.935A2 2 0 0 0 7.95 11a2 2 0 0 0 .82-.181l.273-.935a.5.5 0 0 1 .341-.342l.935-.274A2 2 0 0 0 11 8.05a2 2 0 0 0-.181-.82l-.935-.273a.5.5 0 0 1-.342-.341zM8.5 8.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
        </svg>
      </button>
      <ul class="dropdown-menu dropdown-menu-end p-3 shadow-lg border-0 rounded-3" style="min-width: 280px;">
        <li>
          <h6 class="dropdown-header fw-semibold mb-2 px-1">⚙️ Configuración</h6>
        </li>
        <li><hr class="dropdown-divider mb-2"></li>
        <li>
          <a class="dropdown-item d-flex align-items-center gap-3 py-2 px-2 rounded-2 mb-1" href="#" style="transition: background 0.2s;">
            <i class="bi bi-person fs-5" style="color: var(--violet-500);"></i>
            <span>Mi Perfil</span>
          </a>
        </li>
        <li>
          <button class="dropdown-item d-flex align-items-center justify-content-between py-2 px-2 rounded-2 mb-1 w-100 text-start" onclick="document.getElementById('themeToggle').click()">
            <span class="d-flex align-items-center gap-3">
              <i class="bi bi-moon fs-5" style="color: var(--violet-500);"></i>
              Tema
            </span>
            <span class="badge rounded-pill" style="background: var(--violet-100); color: var(--violet-700); font-size: 0.7rem;" id="themeLabel">Claro</span>
          </button>
        </li>
        <li>
          <a class="dropdown-item d-flex align-items-center gap-3 py-2 px-2 rounded-2 mb-1" href="#">
            <i class="bi bi-shield-check fs-5" style="color: var(--violet-500);"></i>
            Seguridad
          </a>
        </li>
        <li>
          <a class="dropdown-item d-flex align-items-center gap-3 py-2 px-2 rounded-2 mb-1" href="#">
            <i class="bi bi-translate fs-5" style="color: var(--violet-500);"></i>
            Idioma: <span class="fw-medium">Español</span>
          </a>
        </li>
        <li><hr class="dropdown-divider my-2"></li>
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item d-flex align-items-center gap-3 py-2 px-2 rounded-2 text-danger w-100">
              <i class="bi bi-box-arrow-right"></i>
              Cerrar sesión
            </button>
          </form>
        </li>
      </ul>
    </div>

    {{-- 👤 Perfil --}}
    <div class="dropdown ms-1">
      <button class="btn-icon d-flex align-items-center gap-2 p-1 ps-3 pe-3 rounded-3" data-bs-toggle="dropdown" aria-expanded="false" style="background: var(--violet-50);">
        <span class="d-flex align-items-center justify-content-center rounded-circle text-white" style="width: 32px; height: 32px; background: var(--violet-gradient);">
          {{ mb_substr(auth()->user()->name ?? 'U', 0, 1) }}
        </span>
        <span class="d-none d-sm-inline small fw-medium" style="color: var(--violet-800);">{{ explode(' ', auth()->user()->name ?? 'Usuario')[0] }}</span>
        <i class="bi bi-chevron-down small" style="color: var(--violet-500);"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end p-3 shadow-lg border-0 rounded-3" style="min-width: 240px;">
        <li class="px-2 py-2 mb-2">
          <div class="d-flex align-items-center gap-3">
            <span class="d-flex align-items-center justify-content-center rounded-circle text-white fs-5" style="width: 44px; height: 44px; background: var(--violet-gradient);">
              {{ mb_substr(auth()->user()->name ?? 'U', 0, 1) }}
            </span>
            <div>
              <div class="fw-semibold">{{ auth()->user()->name ?? 'Usuario' }}</div>
              <div class="small text-muted">{{ auth()->user()->email ?? '' }}</div>
            </div>
          </div>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="#"><i class="bi bi-person-gear"></i> Mi cuenta</a></li>
        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="#"><i class="bi bi-gear"></i> Preferencias</a></li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2 text-danger w-100">
              <i class="bi bi-box-arrow-right"></i> Cerrar sesión
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</header>

{{-- 🔍 Modal de Búsqueda --}}
<div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-body p-4">
        <div class="d-flex align-items-center gap-3">
          <i class="bi bi-search fs-4" style="color: var(--violet-500);"></i>
          <input type="search" class="form-control flex-grow-1 border-0 shadow-none fs-5" placeholder="¿Qué buscas hoy?..." autofocus style="outline: none; box-shadow: none;">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
      </div>
    </div>
  </div>
</div>

// =============================================
// 🌙 GESTOR DE TEMA — CLARO / OSCURO
// =============================================

const themeToggle = document.getElementById('themeToggle');
const htmlElement = document.documentElement;
const STORAGE_KEY = 'dashboard-theme';

// Detectar tema guardado o preferencia del sistema
function getPreferredTheme() {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (saved) return saved;
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

// Aplicar tema
function setTheme(theme) {
    if (theme === 'dark') {
        htmlElement.setAttribute('data-bs-theme', 'dark');
    } else {
        htmlElement.setAttribute('data-bs-theme', 'light');
    }
    localStorage.setItem(STORAGE_KEY, theme);
}

// Inicializar tema al cargar
setTheme(getPreferredTheme());

// Cambiar tema al hacer clic
if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        const current = htmlElement.getAttribute('data-bs-theme');
        setTheme(current === 'dark' ? 'light' : 'dark');
    });
}

// Escuchar cambios del sistema (opcional)
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
    if (!localStorage.getItem(STORAGE_KEY)) {
        setTheme(e.matches ? 'dark' : 'light');
    }
});

<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    /**
     * Muestra el panel principal del portafolio
     */
    public function index()
    {
        // 📊 Estadísticas generales del portafolio
        $estadisticas = $this->obtenerEstadisticas();

        // 🛠️ Habilidades y competencias
        $habilidades = $this->obtenerHabilidades();

        // 📁 Proyectos destacados
        $proyectos = $this->obtenerProyectos();

        // 📝 Actividad reciente
        $actividad = $this->obtenerActividadReciente();

        return view('dashboard.index', compact(
            'estadisticas',
            'habilidades',
            'proyectos',
            'actividad'
        ));
    }

    /**
     * 📊 Métricas del portafolio
     */
    private function obtenerEstadisticas()
    {
        return [
            [
                'titulo' => 'Proyectos Completados',
                'valor' => '12',
                'icono' => 'bi-folder-check',
                'sube' => true,
                'pct' => 20,
                'color' => 'primary'
            ],
            [
                'titulo' => 'Horas de Práctica',
                'valor' => '245',
                'icono' => 'bi-clock-history',
                'sube' => true,
                'pct' => 15,
                'color' => 'violet'
            ],
            [
                'titulo' => 'Habilidades',
                'valor' => '8',
                'icono' => 'bi-lightbulb',
                'sube' => true,
                'pct' => 3,
                'color' => 'success'
            ],
            [
                'titulo' => 'Visitas al Portafolio',
                'valor' => '1,248',
                'icono' => 'bi-eye',
                'sube' => true,
                'pct' => 42,
                'color' => 'info'
            ],
        ];
    }

    /**
     * 🛠️ Habilidades técnicas con progreso
     */
    private function obtenerHabilidades()
    {
        return [
            [
                'nombre' => 'Laravel / PHP',
                'nivel' => 75,
                'color' => 'violet',
                'icono' => 'bi-code-slash'
            ],
            [
                'nombre' => 'HTML / CSS / Bootstrap',
                'nivel' => 90,
                'color' => 'primary',
                'icono' => 'bi-file-code'
            ],
            [
                'nombre' => 'JavaScript / Vue',
                'nivel' => 60,
                'color' => 'success',
                'icono' => 'bi-braces'
            ],
            [
                'nombre' => 'Base de Datos MySQL',
                'nivel' => 70,
                'color' => 'warning',
                'icono' => 'bi-database'
            ],
            [
                'nombre' => 'Git / Control de Versiones',
                'nivel' => 55,
                'color' => 'info',
                'icono' => 'bi-git-branch'
            ],
        ];
    }

    /**
     * 📁 Proyectos del portafolio
     */
    private function obtenerProyectos()
    {
        return [
            [
                'titulo' => 'Sistema de Gestión de Tareas',
                'descripcion' => 'Aplicación web con Laravel y MySQL para organizar actividades.',
                'estado' => 'Completado',
                'fecha' => '10 Nov 2026',
                'tecnologias' => ['Laravel', 'MySQL', 'Bootstrap'],
                'icono' => 'bi-list-check'
            ],
            [
            ],
            [
                'titulo' => 'Calculadora con JavaScript',
                'descripcion' => 'Herramienta interactiva con operaciones básicas.',
                'estado' => 'Completado',
                'fecha' => '25 Oct 2026',
                'tecnologias' => ['HTML', 'CSS', 'JavaScript'],
                'icono' => 'bi-calculator'
            ],
            [
                'titulo' => 'Página de Registro de Usuarios',
                'descripcion' => 'Formulario con validación y almacenamiento en base de datos.',
                'estado' => 'Completado',
                'fecha' => '05 Nov 2026',
                'tecnologias' => ['PHP', 'MySQL', 'Validación'],
                'icono' => 'bi-person-plus'
            ],
        ];
    }

    /**
     * 📝 Actividad reciente del alumno
     */
    private function obtenerActividadReciente()
    {
        return [
            [
                'accion' => 'Completó el proyecto: Sistema de Tareas',
                'fecha' => 'Hace 2 horas',
                'tipo' => 'exito',
                'icono' => 'bi-check-circle'
            ],
            [
                'accion' => 'Actualizó sus habilidades: Vue.js',
                'fecha' => 'Hace 5 horas',
                'tipo' => 'info',
                'icono' => 'bi-pencil'
            ],
            [
                'accion' => 'Subió el portafolio a su repositorio',
                'fecha' => 'Ayer',
                'tipo' => 'exito',
                'icono' => 'bi-github'
            ],
            [
                'accion' => 'Inició el componente de iconos y colores',
                'fecha' => 'Hace 2 días',
                'tipo' => 'info',
                'icono' => 'bi-palette'
            ],
            [
                'accion' => 'Finalizó la sección de tipografía',
                'fecha' => 'Hace 3 días',
                'tipo' => 'exito',
                'icono' => 'bi-type'
            ],
        ];
    }
}

<?php

namespace App\Http\Controllers;

class UnidadController extends Controller
{
    // Unidades: resources/views/unidades/1.blade.php, 2.blade.php...
    public function show(string $numero)
    {
        $vista = "unidades.{$numero}";

        abort_unless(view()->exists($vista), 404, "Página no encontrada: {$vista}");

        return view($vista);
    }

    // Módulos API: resources/views/unidades/api-1.blade.php ... api-6-7.blade.php
    public function showApi(string $numero)
    {
        $vista = "unidades.api-{$numero}";

        abort_unless(view()->exists($vista), 404, "Página no encontrada: {$vista}");

        return view($vista);
    }
}
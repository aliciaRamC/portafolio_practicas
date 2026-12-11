<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portafolio de Prácticas</title>
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    <style>
        body {
            font-family: system-ui, sans-serif;
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem;
            background: #f8fafc;
        }
        h1 { color: #1e293b; }
    </style>
</head>
<body>
    <h1>📂 Portafolio de Prácticas</h1>
    <p>Laravel + Vue + React — funcionando desde USB</p>
    <hr style="margin: 1.5rem 0; border: none; border-top: 1px solid #ddd;">

    <div id="app-vue"></div>

    <div id="app-react" style="margin-top: 2rem;">
        Cargando React...
    </div>
</body>
</html>

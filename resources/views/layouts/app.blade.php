<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Proyectos</title>
    <!-- BOOTSTRAP CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- BOOTSTRAP ICONS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI';
            background: #f4f6f9;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: #1f2937;
            color: white;
            height: 100vh;
            position: fixed;
            transition: width .3s;
        }

        .sidebar h3 {
            padding: 20px;
            margin: 0;
            text-align: center;
            border-bottom: 1px solid #374151;
        }

        .sidebar a {
            display: block;
            padding: 15px 20px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 14px;
        }

        .sidebar a:hover {
            background: #374151;
            color: white;
        }

        /* MAIN */
        .main {
            margin-left: 240px;
            width: calc(100% - 240px);
        }

        header {
            background: white;
            padding: 15px 30px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .container {
            padding: 30px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f9fafb;
            text-align: left;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>📁 Gestión</h3>
    <a href="{{ route('dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('proyectos.index') }}">📁 Proyectos</a>
    <a href="{{ route('usuarios.index') }}">👥 Usuarios</a>
    <!-- <a href="{{ route('tareas.index') }}">📝 Tareas</a> -->
    <a href="{{ route('categorias.index') }}">🏷 Categorías</a>
    <a href="{{ route('areas.index') }}">🏢 Áreas</a>
    <a href="{{ route('estados.index') }}">🔄 Estados</a>
    <a href="{{ route('roles.index') }}">🧩 Rol</a>
    
</div>

<!-- MAIN -->
<div class="main">
    <header>
        <strong>Dashboard – Gestión de Proyectos</strong>
        <span>Usuario: Invitado</span>
    </header>

    <div class="container">
        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

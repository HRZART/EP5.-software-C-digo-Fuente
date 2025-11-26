<?php
    $message = '';
    $type = '';

    if (isset($_GET['success'])) {
        $message = htmlspecialchars($_GET['success']);
        $type = 'success';
    } elseif (isset($_GET['error'])) {
        $message = htmlspecialchars($_GET['error']);
        $type = 'error';
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Panel de Administrador - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/AdminDashboard.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">Admin IAulaNova</div>
        <nav class="sidebar-nav">
            <a href="#" class="active"> <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span> </a>
            <a href="AdminUsuarios.php"> <i class="fa-solid fa-users-cog"></i> <span>Gestión de Usuarios</span> </a>
            <a href="../Controlador/gestionPublicaciones.php"> <i class="active"> </i > <span>Gestión de Contenido</span> </a>
            <a href="AdminCategorias.php"> <i class="fa-solid fa-list-alt"></i> <span>Gestión de Categorías</span> </a>
            <a href="AdminHerramientas.php"> <i class="fa-solid fa-tools"></i> <span>Gestión de Herramientas</span> </a>
            <a href="AdminReportes.php"> <i class="fa-solid fa-chart-bar"></i> <span>Reportes</span> </a>
        </nav>
        <div class="sidebar-bottom">
            <a href="../Controlador/CerrarSesion.php" style="color: var(--accent-red);"> <i class="fa-solid fa-sign-out-alt"></i> <span>Cerrar Sesión</span> </a>
        </div>
    </div>
    <div class="main-content">
        <?php if ($message): ?>
        <div id="statusMessage" style="
            padding: 15px; 
            margin-bottom: 20px; 
            border-radius: 8px; 
            font-weight: 600;
            animation: fadeIn 0.5s ease-out;
            background-color: <?php echo ($type == 'success' ? 'rgba(56, 178, 172, 0.2)' : 'rgba(229, 62, 62, 0.2)'); ?>;
            border: 1px solid <?php echo ($type == 'success' ? 'var(--accent-green)' : 'var(--accent-red)'); ?>;
            color: <?php echo ($type == 'success' ? 'var(--accent-green)' : 'var(--accent-red)'); ?>;
        ">
            <?php echo ($type == 'success' ? ' Éxito: ' : ' Error: ') . $message; ?>
        </div>
        <script>
            window.history.replaceState(null, null, window.location.pathname);
        </script>
        <?php endif; ?>
        <div class="top-bar">
            <div>
                <h1>Panel de Administración</h1>
                <p>Bienvenido de vuelta, Administrador. Tienes tareas pendientes.</p>
            </div>
            <a href="#" style="color: var(--accent-yellow); font-size: 1.1em; text-decoration: none;">
                <i class="fa-solid fa-user-circle"></i> Ver Perfil Admin
            </a>
        </div>
        <div class="stats-grid">
            <div class="stat-card users">
                <div>
                    <h3>Total de Usuarios</h3>
                    <span class="value" id="totalUsuariosValue">...</span> 
                </div>
                <i class="fa-solid fa-users icon"></i>
            </div>
            <div class="stat-card categories">
                <div>
                    <h3>Categorías Activas</h3>
                    <span class="value" id="totalCategoriasValue">...</span> 
                </div>
                <i class="fa-solid fa-sitemap icon"></i>
            </div>
            <div class="stat-card tools">
                <div>
                    <h3>Total Herramientas</h3>
                    <span class="value" id="totalHerramientasValue">...</span>
                </div>
                <i class="fa-solid fa-robot icon"></i>
            </div>
            <div class="stat-card new">
                <div>
                    <h3>Registros Nuevos (Hoy)</h3>
                    <span class="value" id="registrosNuevosValue">...</span>
                </div>
                <i class="fa-solid fa-user-plus icon"></i>
            </div>
        </div>
        <div class="tasks-and-management">
            <div class="quick-tasks">
                <h2>Tareas Rápidas</h2>
                <a href="AdminHerramientas.php" class="task-link"><i class="fa-solid fa-plus-circle"></i> Añadir Nueva Herramienta</a>
                <a href="AdminUsuarios.php" class="task-link"><i class="fa-solid fa-user-slash"></i> Revisar Usuarios Bloqueados</a>
                <a href="../Controlador/CopiaSeguridad.php?action=backup" class="task-link" style="border-left-color: var(--accent-purple);"
                onclick="return confirm('¿Estás seguro de que deseas iniciar un respaldo de la base de datos ahora?');"><i 
                class="fa-solid fa-database"></i> Crear Respaldo BD</a>
                <a href="../Controlador/CopiaSeguridad.php?action=restaurar" class="task-link" style="border-left-color: var(--accent-purple);"
                onclick="return confirm('Advertencia: La restauración reemplazará los datos actuales. ¿Estás seguro de que deseas iniciar una restauracion de la base de datos ahora?');"><i 
                class="fa-solid fa-database"></i> Resturar BD</a>
                <a href="AdminReportes.php" class="task-link"><i class="fa-solid fa-file-export"></i> Exportar Datos de Usuarios</a>
            </div>
            <div class="management-table-container">
                <h2>Últimas Categorías Creadas</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>F. Creación</th>
                            <th>Creado por</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="ultimasCategoriasBody">
                        <tr><td colspan="5" style="text-align: center;">Cargando...</td></tr>
                    </tbody>
                </table>
                <p style="text-align: right; margin-top: 15px; font-size: 0.9em;">
                    <a href="AdminCategorias.html" style="color: var(--accent-blue);">Ver todas las categorías <i class="fa-solid fa-arrow-right"></i></a>
                </p>
            </div>
        </div>
    </div>
    <script src="../js/AdminDashboard.js"></script>
</body>
</html>
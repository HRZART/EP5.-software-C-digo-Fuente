<?php
// AdminReportes.php
ini_set('session.cookie_path', '/');
session_start();
$nombre = htmlspecialchars($_SESSION['nombre'] ?? '');
$apellido = htmlspecialchars($_SESSION['apellido'] ?? '');
$usuario_id = htmlspecialchars($_SESSION['usuario_id'] ?? '');
$rol = htmlspecialchars($_SESSION['rol'] ?? '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Panel de Reportes - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="../css/AdminReportes.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">Admin IAulaNova</div>
        <nav class="sidebar-nav">
            <a href="AdminDashboard.php"> <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span> </a>
            <a href="AdminUsuarios.php"> <i class="fa-solid fa-users-cog"></i> <span>Gestión de Usuarios</span> </a>
            <a href="../Controlador/gestionPublicaciones.php"> <i class="active"> </i > <span>Gestión de Contenido</span> </a>
            <a href="AdminCategorias.php"> <i class="fa-solid fa-list-alt"></i> <span>Gestión de Categorías</span> </a>
            <a href="AdminHerramientas.php"> <i class="fa-solid fa-tools"></i> <span>Gestión de Herramientas</span> </a>
            <a href="#" class="active"> <i class="fa-solid fa-chart-bar"></i> <span>Reportes</span> </a>
       
        </nav>
        <div class="sidebar-bottom">
            <a href="../Controlador/CerrarSesion.php" style="color: var(--accent-red);"> <i class="fa-solid fa-sign-out-alt"></i> <span>Cerrar Sesión</span> </a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1>Gestión de Reportes</h1>
                <p>Genera y previsualiza reportes de actividad del sistema para su descarga en PDF.</p>
            </div>
            <a href="#" style="color: var(--accent-yellow); font-size: 1.1em; text-decoration: none;">
                <i class="fa-solid fa-user-circle"></i> <?= ($nombre || $apellido) ? $nombre . ' ' . $apellido : 'Ver Perfil Admin' ?>
            </a>
        </div>

        <div class="tasks-and-management">

            <div class="quick-tasks">
                <h2>Opciones de Reporte</h2>

                <a href="javascript:void(0)" class="task-link report-link" data-report="top-ias">
                    <i class="fa-solid fa-medal"></i> Reporte Top 3 IAs (Popularidad)
                </a>

                <a href="javascript:void(0)" class="task-link report-link" data-report="reviews">
                    <i class="fa-solid fa-eye"></i> Reporte de Reseñas/Publicaciones Vistas
                </a>

                <a href="javascript:void(0)" class="task-link report-link" data-report="users">
                    <i class="fa-solid fa-users"></i> Reporte Total de Usuarios
                </a>

            </div>


            <div class="management-table-container">
                <h2>Vista Previa del Reporte (Simulación PDF)</h2>
                <div id="reportPreview" style="min-height: 400px;">
                    <p style="text-align: center; font-size: 1.2em;">Selecciona un reporte del menú izquierdo para generar la vista previa aquí. <i class="fa-solid fa-file-pdf"></i></p>
                </div>
            </div>
        </div>

    </div>

 <script src="../js/AdminReportes.js"></script>
</body>
</html>

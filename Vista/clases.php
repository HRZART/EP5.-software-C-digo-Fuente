<?php
// PHP no proporcionado, asumo que debe estar al inicio para controlar la sesión
ini_set('session.cookie_path', '/');
session_start();

// Simulación de control de acceso si es necesario (ajustar la ruta según su estructura)
if (!isset($_SESSION['usuario_id'])) {
    header("Location: Menu_de_inicio.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mis Clases - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/clases.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">IAulaNova</div>
        <div class="sidebar-nav-wrapper">
            <nav class="sidebar-nav">
                <a href="panelPrincipalMaestro.php"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a>
                <a href="../Vista/clases.php" class="active"><i class="fa-solid fa-chalkboard"></i><span>Mis Clases</span></a>
                <a href="../Controlador/obtenerCatalogoController.php"><i class="fa-solid fa-robot"></i><span>Catálogo IA</span></a>
                <a href="recomendaciones.php"><i class="fa-solid fa-lightbulb"></i><span>Recomendaciones</span></a>
                <a href="foro.php"><i class="fa-solid fa-comments"></i><span>Foro</span></a>
                <a href="miPerfil.php"><i class="fa-solid fa-user-circle"></i><span>Mi Perfil</span></a>
                <a href="../Controlador/CerrarSesion.php" class="logout-link"><i class="fa-solid fa-sign-out-alt"></i><span>Cerrar Sesión</span></a>
            </nav>
        </div>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h1>Mis Clases</h1>
            <div class="action-container">
                <div class="search-bar">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" placeholder="Buscar clase..." id="searchInput">
                </div>
                <a href="#" class="btn-create-class" id="show-create-form"><i class="fa-solid fa-plus-circle"></i> Crear Clase</a>
            </div>
        </div>
        <div id="create-class-form">
            <h2>Nueva Clase</h2>
            <form id="formCrearClase">
                <label for="nombre_clase">Nombre de la Clase:</label>
                <input type="text" id="nombre_clase" name="nombre_clase" required>
                <label for="codigo_clase">Código de la Clase:</label>
                <input type="text" id="codigo_clase" name="codigo_clase" required>
                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" rows="4"></textarea>
                <button type="submit">Guardar Clase</button>
            </form>
        </div>
        <div class="classes-grid" id="listaClases">
            <p style="color: var(--text-muted);">Cargando clases...</p>
        </div>
        <script src="../js/clases.js"></script>
    </div>
</body>
</html>
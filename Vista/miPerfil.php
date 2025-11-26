<?



?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/miPerfil.css">
</head>
<body onload="cargarDatosPerfil()">

<div class="sidebar">
    <div class="logo">IAulaNova</div>
    <div class="sidebar-nav-wrapper">
        <nav class="sidebar-nav">
            <a href="<?php echo $dashboard_url; ?>"><i class="fa-solid fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?php echo $clases_url; ?>"><i class="fa-solid fa-book"></i><span>Mis Clases</span></a>
            <a href="../Controlador/obtenerCatalogoController.php"><i class="fa-solid fa-robot"></i><span>Catálogo IA</span></a>
            <a href="foro.php"><i class="fa-solid fa-comments"></i><span>Foro</span></a>
            <a href="recomendaciones.php"><i class="fa-solid fa-cog"></i><span>Recomendaciones</span></a>
            <a href="#" class="active"><i class="fa-solid fa-user-circle"></i><span>Mi Perfil</span></a>
            
            <a href="../Controlador/CerrarSesion.php" class="logout-link">
                <i class="fa-solid fa-sign-out-alt"></i>
                <span>Salir</span>
            </a>
        </nav>
    </div>
</div>

<div class="main-content">
    <div class="top-bar">
        <h1><i class="fa-solid fa-user-circle"></i> Mi Perfil</h1>
    </div>

    <div class="profile-container">

        <div class="profile-card">
            <i class="fa-solid fa-user-circle avatar-icon"></i>
            <h2 id="perfilNombre">Cargando...</h2> 
            <p id="perfilRolDisplay">Cargando rol...</p>
            <p class="text-muted" style="color: var(--text-muted); font-size: 0.9em;">ID: #<span id="perfilId">...</span></p>
            
            <button id="editarBtn" class="edit-btn"><i class="fa-solid fa-pen"></i> Editar perfil</button>
        </div>

        <div class="detail-card">
            <h3>Información Personal</h3>
            
            <div class="detail-item">
                <strong>Correo:</strong>
                <span id="perfilCorreo">...</span>
            </div>

            <div class="detail-item">
                <strong>Matrícula:</strong>
                <span id="perfilMatricula">...</span>
            </div>

            <div class="detail-item">
                <strong id="tituloDatoExtra">Carrera/Título:</strong>
                <span id="perfilDatoExtra">...</span>
            </div>
            <div class="detail-item">
                <strong>Rol:</strong>
                <span id="perfilRol">...</span>
            </div>

        </div>
    </div>

</div> 

<div class="editar-modal" id="modalEditar">
    <div id="modalContent">
        <form id="formEditarPerfil"> 
            <h3>Editar Perfil</h3>
            <div id="alerta"></div>

            <label for="inputNombre">Nombre:</label>
            <input type="text" id="inputNombre" name="nombre" class="editable" required>

            <label for="inputApellido">Apellido:</label>
            <input type="text" id="inputApellido" name="apellido" class="editable" required>

            <label for="inputCorreo">Correo:</label>
            <input type="email" id="inputCorreo" name="correo" class="editable" required>

            <label for="inputMatricula">Matrícula:</label>
            <input type="text" id="inputMatricula" name="matricula" class="editable" required>

            <div id="modal-dato-extra">
                <label for="inputDatoExtra" id="labelDatoExtra">Carrera/Título:</label>
                <input type="text" id="inputDatoExtra" name="dato_extra" class="editable" required>
            </div>
            <label for="inputContrasena">Contraseña (Dejar vacío para no cambiar):</label>
            <input type="password" id="inputContrasena" name="contrasena" class="editable" placeholder="Nueva Contraseña">

            <button type="submit" class="submit-btn">Guardar Cambios</button>
            <button type="button" id="cerrar" class="cancel-btn">Cancelar</button>
        </form>
    </div>
</div>

  <script src="../js/miPerfil.js"></script>
  
</body>
</html>
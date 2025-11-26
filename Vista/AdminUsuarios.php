<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Usuarios (Alumnos, Maestros y Admin) - IAulaNova Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/AdminUsuarios.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">Admin IAulaNova</div>
        <nav class="sidebar-nav">
            <a href="AdminDashboard.php"> <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span> </a>
            <a href="#" class="active"> <i class="fa-solid fa-users-cog"></i> <span>Gestión de Usuarios</span> </a>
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
        <div class="header-section">
            <h1>Gestión de Usuarios</h1>
            <button id="addNewUserBtn"><i class="fa-solid fa-user-plus"></i> Añadir Nuevo Usuario</button>
        </div>

        <div class="controls-section">
            <label for="roleFilter">Filtrar por Rol:</label>
            <select id="roleFilter">
                <option value="all">Todos (Alumnos, Maestros y Administradores)</option>
                <option value="student">Alumnos</option>
                <option value="teacher">Maestros</option>
                <option value="admin">Administradores</option> </select>

            <label for="searchQuery">Buscar por Nombre/Email:</label>
            <input type="text" id="searchQuery" placeholder="Escribe para buscar...">
        </div>
        
        <div class="table-container">
            <h2>Lista de Usuarios</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Correo Electrónico</th>
                        <th>Rol</th>
                        <th>ID/Matrícula</th>
                        <th>Carrera/Ingeniería</th> 
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    <tr><td colspan="7" style="text-align: center;">Cargando datos de usuarios...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-overlay" id="addEditUserModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Añadir Nuevo Usuario</h2>
                <button class="close-btn" id="closeModalBtn">&times;</button>
            </div>
            <div id="feedbackMessage" class="feedback-message"></div>
            <form id="userForm">
                <input type="hidden" name="action" id="formAction" value="crear">
                <input type="hidden" name="Id" id="userId">
                
                <div class="form-group">
                    <label for="Rol">Rol del Usuario <span style="color: var(--accent-red);">*</span></label>
                    <select name="Rol" id="Rol" required>
                        <option value="student">Alumno</option>
                        <option value="teacher">Maestro</option>
                        <option value="admin">Administrador</option> </select>
                </div>
                
                <div class="form-group">
                    <label for="Nombre">Nombre <span style="color: var(--accent-red);">*</span></label>
                    <input type="text" name="Nombre" id="Nombre" required>
                </div>

                <div class="form-group">
                    <label for="Apellido">Apellido <span style="color: var(--accent-red);">*</span></label>
                    <input type="text" name="Apellido" id="Apellido" required>
                </div>

                <div class="form-group">
                    <label for="Correo">Correo Electrónico <span style="color: var(--accent-red);">*</span></label>
                    <input type="email" name="Correo" id="Correo" required>
                </div>

                <div class="form-group dynamic-field" id="matriculaGroup">
                    <label for="Matricula">Matrícula</label>
                    <input type="text" name="Matricula" id="Matricula">
                </div>

                <div class="form-group dynamic-field" id="carreraGroup">
                    <label for="Carrera">Carrera/Ingeniería/ID Personal</label>
                    <input type="text" name="Carrera" id="Carrera">
                </div>
                
                <div class="form-group" id="contrasenaGroup">
                    <label for="Contrasena">Contraseña (Obligatoria para nuevo, dejar vacío para no cambiar)</label>
                    <input type="password" name="Contrasena" id="Contrasena">
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-cancel" id="cancelFormBtn">Cancelar</button>
                    <button type="submit" class="btn-save" id="saveUserBtn">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>
    
<script src="../js/AdminUsuarios.js"></script>
</body>
</html>
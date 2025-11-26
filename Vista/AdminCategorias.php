<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Categorías - IAulaNova Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/AdminCategorias.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">Admin IAulaNova</div>
        <nav class="sidebar-nav">
            <a href="AdminDashboard.php"><i class="fa-solid fa-chart-line"></i> <span>Dashboard</span></a>
            <a href="AdminUsuarios.php"><i class="fa-solid fa-users-cog"></i> <span>Gestión de Usuarios</span></a>
            <a href="../Controlador/gestionPublicaciones.php"> <i class="active"> </i > <span>Gestión de Contenido</span> </a>
            <a href="#" class="active"><i class="fa-solid fa-list-alt"></i> <span>Gestión de Categorías</span></a>
            <a href="AdminHerramientas.php"><i class="fa-solid fa-tools"></i> <span>Gestión de Herramientas</span></a>
              <a href="AdminReportes.php"> <i class="fa-solid fa-chart-bar"></i> <span>Reportes</span> </a>
           
        </nav>
        <div class="sidebar-bottom">
            <a href="../Controlador/CerrarSesion.php" style="color: var(--accent-red);"><i class="fa-solid fa-sign-out-alt"></i> <span>Cerrar Sesión</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1>Gestión de Categorías</h1>
                <p>Administra, edita y modera todas las categorías disponibles para las herramientas.</p>
            </div>
            <a href="#" style="color: var(--accent-yellow); font-size: 1.1em; text-decoration: none;">
                <i class="fa-solid fa-user-circle"></i> Administrador
            </a>
        </div>

        <div class="action-bar">
            <div class="search-input-group">
                <input type="text" id="searchInput" placeholder="Buscar categoría por nombre o ID...">
                <i class="fa-solid fa-search"></i>
            </div>
            <button class="add-button" id="addNewCategoryBtn">
                <i class="fa-solid fa-plus-circle"></i> Añadir Nueva Categoría
            </button>
        </div>

        <div class="management-table-container">
            <h2>Lista de Categorías (<span id="categoryCount">0</span> Resultados)</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Creado por</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="categoriesTableBody">
                    <tr>
                        <td colspan="5" style="text-align: center;">Cargando categorías...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-overlay" id="addEditModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Añadir Nueva Categoría</h2>
                <button class="close-btn" id="closeModalBtn">&times;</button>
            </div>
            <div id="feedbackMessage" class="feedback-message"></div>
            <form id="categoryForm">
                <input type="hidden" name="action" id="formAction" value="crear">
                <input type="hidden" name="Id" id="categoryId">
                <input type="hidden" name="Creado_por" id="creadoPor" value="Admin_Sistema"> 

                <div class="form-group">
                    <label for="Nombre">Nombre de la Categoría <span style="color: var(--accent-red);">*</span></label>
                    <input type="text" name="Nombre" id="Nombre" required maxlength="100">
                </div>

                <div class="form-group">
                    <label for="Descripcion">Descripción</label>
                    <textarea name="Descripcion" id="Descripcion" rows="3" maxlength="255"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn-cancel" id="cancelFormBtn">Cancelar</button>
                    <button type="submit" class="btn-save" id="saveCategoryBtn">Guardar Categoría</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../js/AdminCategorias.js"></script>
</body>
</html>
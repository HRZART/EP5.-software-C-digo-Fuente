<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Herramientas - IAulaNova Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/AdminHerramientas.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">Admin IAulaNova</div>
        <nav class="sidebar-nav">
            <a href="AdminDashboard.php"><i class="fa-solid fa-chart-line"></i> <span>Dashboard</span></a>
            <a href="AdminUsuarios.php"><i class="fa-solid fa-users-cog"></i> <span>Gestión de Usuarios</span></a>
            <a href="../Controlador/gestionPublicaciones.php"> <i class="active"> </i > <span>Gestión de Contenido</span> </a>
            <a href="AdminCategorias.php"><i class="fa-solid fa-list-alt"></i> <span>Gestión de Categorías</span></a>
            <a href="#" class="active"><i class="fa-solid fa-tools"></i> <span>Gestión de Herramientas</span></a>
            <a href="AdminReportes.php"> <i class="fa-solid fa-chart-bar"></i> <span>Reportes</span> </a>
            
        </nav>
        <div class="sidebar-bottom">
            <a href="../Controlador/CerrarSesion.php" style="color: var(--accent-red);"><i class="fa-solid fa-sign-out-alt"></i> <span>Cerrar Sesión</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1>Gestión de Herramientas</h1>
                <p>Administra, edita y modera todas las herramientas disponibles en el catálogo.</p>
            </div>
            <a href="#" style="color: var(--accent-yellow); font-size: 1.1em; text-decoration: none;">
                <i class="fa-solid fa-user-circle"></i> Administrador
            </a>
        </div>

        <div class="action-bar">
            <div class="search-input-group">
                <input type="text" id="searchInput" placeholder="Buscar herramienta por nombre o ID...">
                <i class="fa-solid fa-search"></i>
            </div>
            <button class="add-button" id="addNewToolBtn">
                <i class="fa-solid fa-plus-circle"></i> Añadir Nueva Herramienta
            </button>
        </div>

        <div class="management-table-container">
            <h2>Lista de Herramientas (<span id="toolCount">0</span> Resultados)</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Logo</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>URL</th>
                        <th>Costo</th>
                        <th>Creado por</th>
                        <th>Fecha Adición</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="toolsTableBody">
                    <tr>
                        <td colspan="9" style="text-align: center;">Cargando herramientas...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-overlay" id="addEditModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Añadir Nueva Herramienta</h2>
                <button class="close-btn" id="closeModalBtn">&times;</button>
            </div>
            <div id="feedbackMessage" class="feedback-message"></div>
            <form id="toolForm" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="crear">
                <input type="hidden" name="Id" id="toolId">
                <input type="hidden" name="Creado_por" id="creadoPor" value="Admin_Sistema">
                <input type="hidden" name="Logo_URL" id="Logo_URL">

                <div class="form-group">
                    <label for="Categoria_Id">Categoría <span style="color: var(--accent-red);">*</span></label>
                    <select name="Categoria_Id" id="Categoria_Id" required></select>
                </div>
                
                <div class="form-group">
                    <label for="Nombre">Nombre de la Herramienta <span style="color: var(--accent-red);">*</span></label>
                    <input type="text" name="Nombre" id="Nombre" required maxlength="255">
                </div>

                <div class="form-group">
                    <label for="Logo_File">Logo de la Herramienta (Opcional, máx. 2MB)</label>
                    <input type="file" name="Logo_File" id="Logo_File" accept="image/*">
                    <div id="imagePreviewContainer" class="image-preview-container" style="display: none;">
                        <img id="imagePreview" src="" alt="Previsualización del Logo" class="image-preview">
                    </div>
                </div>

                <div class="form-group">
                    <label for="Descripcion">Descripción</label>
                    <textarea name="Descripcion" id="Descripcion" rows="4"></textarea>
                    </div>
                
                <div class="form-group">
                    <label for="URL">URL del Servicio <span style="color: var(--accent-red);">*</span></label>
                    <input type="url" name="URL" id="URL" required maxlength="255">
                </div>

                <div class="form-group">
                    <label for="Costo">Tipo de Costo</label>
                    <select name="Costo" id="Costo">
                        <option value="Gratuita">Gratuita</option>
                        <option value="Pago">Pago</option>
                        <option value="Mixta">Mixta</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-cancel" id="cancelFormBtn">Cancelar</button>
                    <button type="submit" class="btn-save" id="saveToolBtn">Guardar Herramienta</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../js/AdminHerramientas.js"></script>
</body>
</html>
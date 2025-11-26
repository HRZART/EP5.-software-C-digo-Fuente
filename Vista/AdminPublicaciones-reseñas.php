<?php
$filtro_nombre_herramienta = $_GET['search_resena'] ?? ''; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Contenido - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/AdminPublicaciones-reseñas.css">

</head>
<body>
    <div class="sidebar">
        <div class="logo">Admin IAulaNova</div>
        <nav class="sidebar-nav">
            <a href="../Vista/AdminDashboard.php"> <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span> </a>
            <a href="../Vista/AdminUsuarios.php"> <i class="fa-solid fa-users-cog"></i> <span>Gestión de Usuarios</span> </a>
            <a href="#" class="active"> <i class="fa-solid fa-file-alt"></i> <span>Gestión de Contenido</span> </a>
            <a href="../Vista/AdminCategorias.php"> <i class="fa-solid fa-list-alt"></i> <span>Gestión de Categorías</span> </a>
            <a href="../Vista/AdminHerramientas.php"> <i class="fa-solid fa-tools"></i> <span>Gestión de Herramientas</span> </a>
            <a href="../Vista/AdminReportes.php"> <i class="fa-solid fa-chart-bar"></i> <span>Reportes</span> </a>
        </nav>
        <div class="sidebar-bottom">
            <a href="../Controlador/CerrarSesion.php" style="color: var(--accent-red);"> <i class="fa-solid fa-sign-out-alt"></i> <span>Cerrar Sesión</span> </a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1>Gestión de Contenido y Reseñas</h1>
                <p>Crea, edita y elimina publicaciones del foro y modera las reseñas de herramientas IA.</p>
            </div>
            <a href="?accion=crear" class="action-btn publish-btn" style="text-decoration: none; padding: 10px 20px;">
                <i class="fa-solid fa-plus"></i> Crear Nueva Publicación
            </a>
        </div>

        <?php 
        // Mostrar mensajes de estado (éxito/error/advertencia)
        if (!empty($mensaje_estado)) {
            echo $mensaje_estado;
        } 
        ?>

        <?php if ($publicacion_a_editar || (isset($_GET['accion']) && $_GET['accion'] === 'crear')) : ?>
        <div class="form-section">
            <h2><?php echo $publicacion_a_editar ? '✏️ Editar Publicación ID: ' . htmlspecialchars($publicacion_a_editar->Id) : '🆕 Crear Nueva Publicación'; ?></h2>
            
            <form action="gestionPublicaciones.php" method="POST">
                
                <?php if ($publicacion_a_editar) : ?>
                    <input type="hidden" name="accion" value="actualizar">
                    <input type="hidden" name="id_publicacion" value="<?php echo htmlspecialchars($publicacion_a_editar->Id); ?>">
                <?php else : ?>
                    <input type="hidden" name="accion" value="crear">
                <?php endif; ?>

                <div class="form-group">
                    <label for="titulo">Título</label>
                    <input type="text" id="titulo" name="titulo" required 
                           value="<?php echo $publicacion_a_editar ? htmlspecialchars($publicacion_a_editar->Titulo) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="contenido">Contenido</label>
                    <textarea id="contenido" name="contenido" rows="8" required><?php echo $publicacion_a_editar ? htmlspecialchars($publicacion_a_editar->Contenido) : ''; ?></textarea>
                </div>

                <div class="form-actions">
                    <a href="gestionPublicaciones.php" class="cancel-btn">Cancelar</a>
                    <button type="submit" class="submit-btn">
                        <i class="fa-solid <?php echo $publicacion_a_editar ? 'fa-save' : 'fa-plus'; ?>"></i> 
                        <?php echo $publicacion_a_editar ? 'Guardar Cambios' : 'Crear Publicación'; ?>
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <?php if ($resena_a_editar || (isset($_GET['accion']) && $_GET['accion'] === 'editar_resena' && isset($_GET['id_resena']))) : 
            
            $id_resena_actual = htmlspecialchars($resena_a_editar['Id'] ?? $_GET['id_resena']);
            $herramienta_nombre = htmlspecialchars($resena_a_editar['Nombre_Herramienta'] ?? 'Error al cargar');
            $usuario_info = htmlspecialchars($resena_a_editar['Usuario_Tipo_ID'] ?? 'Anónimo (Error)');
            $puntuacion_actual = htmlspecialchars($resena_a_editar['Puntuacion'] ?? '');
            $comentario_actual = htmlspecialchars($resena_a_editar['Comentario'] ?? '');
        ?>
        <div class="form-section" style="border-left: 5px solid var(--accent-yellow);">
            <h2>✏️ Editar Reseña ID: <?php echo $id_resena_actual; ?></h2>
            
            <form action="gestionPublicaciones.php" method="POST">
                <input type="hidden" name="accion" value="actualizar_resena">
                <input type="hidden" name="id_resena" value="<?php echo $id_resena_actual; ?>">
                
                <p style="color: var(--text-light);">Herramienta: <?php echo $herramienta_nombre; ?></p>
                <p style="color: var(--text-light);">Usuario: <?php echo $usuario_info; ?></p>

                <div class="form-group">
                    <label for="puntuacion">Puntuación (1-5)</label>
                    <input type="number" id="puntuacion" name="puntuacion" required min="1" max="5"
                           value="<?php echo $puntuacion_actual; ?>"> 
                </div>

                <div class="form-group">
                    <label for="comentario_resena">Comentario</label>
                    <textarea id="comentario_resena" name="comentario" rows="4"><?php echo $comentario_actual; ?></textarea>
                </div>

                <div class="form-actions">
                    <a href="gestionPublicaciones.php" class="cancel-btn">Cancelar</a>
                    <button type="submit" class="submit-btn">
                        <i class="fa-solid fa-save"></i> Guardar Cambios Reseña
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>
        
        <div class="table-section">
            
            <div class="management-table-container">
                <h2>Listado de Publicaciones</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Tipo</th>
                            <th>Fecha</th>
                            <th>Vistas</th>
                            <th>Respuestas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="publicacionesBody">
                        <?php if (empty($publicaciones)) : ?>
                            <tr>
                                <td colspan="8" style="text-align: center; color: var(--text-muted);">No hay publicaciones para mostrar.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($publicaciones as $pub) : ?>
                            <tr>
                                <td><?php echo htmlspecialchars($pub->Id); ?></td>
                                <td><?php echo htmlspecialchars($pub->Titulo); ?></td>
                                <td><?php echo htmlspecialchars($pub->Autor_Nombre); ?></td>
                                <td><span style="color: <?php 
                                    echo ($pub->Autor_Tipo == 'Admin') ? 'var(--accent-red)' : 
                                         (($pub->Autor_Tipo == 'Maestro') ? 'var(--accent-blue)' : 'var(--accent-green)'); 
                                    ?>; font-weight: 600;"><?php echo htmlspecialchars($pub->Autor_Tipo); ?></span></td>
                                <td><?php echo htmlspecialchars($pub->Fecha_Publicacion); ?></td>
                                <td><?php echo htmlspecialchars($pub->Vistas); ?></td>
                                <td><?php echo htmlspecialchars($pub->Respuestas); ?></td>
                                <td>
                                    <a href="gestionPublicaciones.php?accion=editar&id=<?php echo $pub->Id; ?>" class="action-btn edit-btn" title="Editar"><i class="fa-solid fa-edit"></i></a>
                                    
                                    <form class="action-form" method="POST" action="gestionPublicaciones.php" onsubmit="return confirm('¿Estás seguro de que quieres eliminar la publicación ID: <?php echo $pub->Id; ?>? Esto eliminará todos sus comentarios asociados.');">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id_eliminar" value="<?php echo htmlspecialchars($pub->Id); ?>">
                                        <button type="submit" class="action-btn delete-btn" title="Eliminar"><i class="fa-solid fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="management-table-container">
                <h2>Reseñas de Herramientas IA</h2>
                
                <form method="GET" action="gestionPublicaciones.php" style="margin-bottom: 20px;">
                    <div class="form-group" style="display: flex; gap: 10px; align-items: flex-end;">
                        <div style="flex-grow: 1;">
                            <label for="search_resena">Buscar por Nombre de Herramienta</label>
                            <input type="text" id="search_resena" name="search_resena" 
                                   placeholder="Ej: Azure Cognitive Services"
                                   value="<?php echo htmlspecialchars($filtro_nombre_herramienta); ?>" 
                                   style="width: 100%;">
                        </div>
                        <button type="submit" class="action-btn edit-btn" style="padding: 10px 15px;">
                            <i class="fa-solid fa-search"></i> Buscar
                        </button>
                        <?php if (!empty($filtro_nombre_herramienta)): ?>
                            <a href="gestionPublicaciones.php" class="action-btn delete-btn" style="padding: 10px 15px; background: #6c757d;">
                                <i class="fa-solid fa-times"></i> Limpiar
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>HERRAMIENTA</th>
                            <th>VALORACIÓN</th> 
                            <th>COMENTARIO (EXTRACTO)</th>
                            <th>FECHA</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody id="reviewsBody">
                        <?php if (empty($resenas_moderacion)) : ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--text-muted);">
                                    <?php echo !empty($filtro_nombre_herramienta) ? 
                                        'No se encontraron reseñas para la herramienta: "' . htmlspecialchars($filtro_nombre_herramienta) . '".' : 
                                        'No hay reseñas para moderar.'; 
                                    ?>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($resenas_moderacion as $resena) : ?>
                            <tr>
                                <td><?php echo htmlspecialchars($resena['Id']); ?></td>
                                <td><?php echo htmlspecialchars($resena['Nombre_Herramienta']); ?></td>
                                
                                <td>
                                    <span class="rating-stars">
                                        <?php 
                                            $puntuacion = $resena['Puntuacion'];
                                            for ($i = 1; $i <= 5; $i++) {
                                                echo ($i <= $puntuacion) ? '★' : '☆';
                                            }
                                        ?>
                                    </span>
                                    (<?php echo htmlspecialchars($puntuacion); ?>)
                                </td>
                                
                                <td title="<?php echo htmlspecialchars($resena['Comentario'] ?? ''); ?>"><?php echo htmlspecialchars(substr($resena['Comentario'] ?? '', 0, 50)) . '...'; ?></td>
                                
                                <td><?php echo htmlspecialchars($resena['Fecha_puntuacion'] ?? '...'); ?></td>
                                
                                <td>
                                    <a href="gestionPublicaciones.php?accion=editar_resena&id_resena=<?php echo $resena['Id']; ?>" 
                                       class="action-btn edit-btn" title="Editar Reseña"><i class="fa-solid fa-star"></i> <i class="fa-solid fa-edit"></i></a>
                                    
                                    <form class="action-form" method="POST" action="gestionPublicaciones.php" 
                                          onsubmit="return confirm('¿Estás seguro de que quieres ELIMINAR la reseña ID: <?php echo $resena['Id']; ?>?');">
                                        <input type="hidden" name="accion" value="eliminar_resena">
                                        <input type="hidden" name="id_eliminar" value="<?php echo htmlspecialchars($resena['Id']); ?>">
                                        <button type="submit" class="action-btn delete-btn" title="Eliminar Reseña"><i class="fa-solid fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


$nombre = htmlspecialchars($_SESSION['nombre'] ?? '');
$apellido = htmlspecialchars($_SESSION['apellido'] ?? '');
$usuario_id = htmlspecialchars($_SESSION['usuario_id'] ?? '');
$rol = htmlspecialchars($_SESSION['rol'] ?? '');

$dashboard_url = '#';
$clases_url = '#';
$catalogo_url = '../Controlador/obtenerCatalogoController.php';
$recomendaciones_url = 'recomendaciones.php'; 

if ($rol === 'alumno') {
    $dashboard_url = '../Vista/panelPrincipalAlumno.php';
    $clases_url = '../Vista/clases_alumno.php';
} elseif ($rol === 'maestro') {
    $dashboard_url = '../Vista/panelPrincipalMaestro.php';
    $clases_url = '../Vista/clases.php';
}


$mensaje_exito = $_SESSION['exito_mensaje'] ?? null;
$mensaje_error = $_SESSION['error_mensaje'] ?? null;
unset($_SESSION['exito_mensaje'], $_SESSION['error_mensaje']);

$publicacion_id = htmlspecialchars($_GET['id'] ?? ''); 


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Publicación - Foro</title> <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/foroDetalle.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">IAulaNova</div>
        
        <div class="sidebar-nav-wrapper">
            <nav class="sidebar-nav">
                <a href="<?php echo $dashboard_url; ?>"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a>
                <a href="<?php echo $clases_url; ?>"><i class="fa-solid fa-chalkboard"></i><span>Mis Clases</span></a>
                <a href="<?php echo $catalogo_url; ?>"><i class="fa-solid fa-robot"></i><span>Catálogo IA</span></a>
                <a href="../Vista/foro.php" class="active"><i class="fa-solid fa-comments"></i><span>Foro</span></a>
                
                <a href="<?php echo $recomendaciones_url; ?>"><i class="fa-solid fa-lightbulb"></i><span>Recomendaciones</span></a>
                <a href="miPerfil.php"><i class="fa-solid fa-user-circle"></i><span>Mi Perfil</span></a>

                
                <a href="../Controlador/CerrarSesion.php" class="logout-link">
                    <i class="fa-solid fa-sign-out-alt"></i><span>Cerrar Sesión</span>
                </a>
            </nav>
        </div>
        <div class="sidebar-bottom">
            </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Detalle de la Publicación 📖</h1>
            <a href="../Vista/foro.php" class="new-topic-btn"><i class="fa-solid fa-arrow-left"></i> Volver al Foro</a>
        </div>

        <?php if ($mensaje_exito): ?>
            <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?php echo $mensaje_exito; ?></div>
        <?php endif; ?>
        <?php if ($mensaje_error): ?>
            <div class="alert alert-error"><i class="fa-solid fa-times-circle"></i> <?php echo $mensaje_error; ?></div>
        <?php endif; ?>

        <div id="post-content-wrapper">
            <h2 id="loading-message" style="color:var(--text-muted); text-align:center;"><i class="fa-solid fa-spinner fa-spin"></i> Cargando detalles de la publicación...</h2>
            
            <div id="post-detail-container" style="display: none;">
                
                <div class="post-detail">
                    <h2 class="post-title" id="post-title-js"></h2>
                    <div class="post-meta" id="post-meta-js"></div>
                    <div id="post-image-js"></div> <div class="post-content" id="post-content-js"></div>
                </div>

                <h2 class="comment-section-header" id="comment-header-js"></h2>
                
                <div class="comment-list" id="comment-list-js">
                    </div>
                
            </div>

            <div id="error-message-container" class="alert alert-error" style="display: none; opacity: 1; animation: none;">
                <h2><i class="fa-solid fa-exclamation-triangle"></i> Publicación no encontrada</h2>
                <p>Lo sentimos, la publicación que intentas ver no existe o el enlace es incorrecto.</p>
                <p>Asegúrate de que la URL contenga un ID de publicación válido.</p>
                <p style="font-size: 0.9em; margin-top: 15px;">ID de la URL: <strong><span id="url-id-display"><?php echo empty($publicacion_id) ? '[Vacío o No Numérico]' : $publicacion_id; ?></span></strong></p>
                <p style="font-size: 0.9em;">**Paso de Depuración:** Verifica el archivo **`Controlador/obtenerDetallePublicacionControlador.php`**.</p>
            </div>
        </div>
            
        <div id="main-comment-form-wrapper" style="display: none; min-height: 330px; margin-top: 30px;"> 
            <div class="comment-form-container" id="main-comment-form-container">
                <h3 id="form-title"><i class="fa-solid fa-comment-dots"></i> Publicar Respuesta</h3>
                
                <div id="reply-to-notification" style="display: none;"> 
                    <span>Respondiendo a: **<span id="reply-to-author"></span>**</span>
                    <button type="button" onclick="cancelReply()">Cancelar</button>
                </div>
                
                <form id="comment-form" action="../Controlador/crearComentarioControlador.php" method="POST" enctype="multipart/form-data">
                    
                    <input type="hidden" name="publicacion_id" id="publicacion_id_hidden" value="<?php echo $publicacion_id; ?>">
                    <input type="hidden" name="autor_id" value="<?php echo $usuario_id; ?>">
                    <input type="hidden" name="autor_tipo" value="<?php echo $rol; ?>">
                    <input type="hidden" name="comentario_padre_id" id="comentario_padre_id" value=""> 

                    <label for="contenido" class="visually-hidden">Tu Respuesta</label>
                    <textarea name="contenido" id="contenido" placeholder="Escribe tu respuesta aquí. Mantén un tono respetuoso y constructivo." required></textarea>
                    
                    <div class="form-controls-footer">
                        <label for="imagen_comentario" class="custom-file-upload">
                            <i class="fa-solid fa-image"></i> Adjuntar Imagen (Opcional)
                        </label>
                        <input type="file" name="imagen" id="imagen_comentario" accept="image/jpeg, image/png, image/gif" class="visually-hidden">
                        
                        <span id="file-name-display" class="file-name-display">Ningún archivo seleccionado</span>

                        <button type="submit" class="submit-comment-btn"><i class="fa-solid fa-paper-plane"></i> Enviar Comentario</button>
                    </div>
                </form>
                <div style="clear:both;"></div>
            </div>
        </div>
        
    </div>

    <div id="imageLightbox" class="lightbox-modal">
        <span class="lightbox-close">&times;</span>
        <img class="lightbox-content" id="lightboxImage">
    </div>

    <script>
        // --- UTILIDADES ---
        function getUrlParam(name) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(name);
        }

        function nl2br(str) {
            if (typeof str !== 'string') return '';
            const safeStr = str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            return safeStr.replace(/\n/g, '<br>');
        }
        
        function safeText(str) {
            if (typeof str !== 'string') return '';
            return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        // --- LÓGICA DE DATOS Y RENDERIZADO ---

        function buildCommentTreeJS(comentarios_raw) {
            const commentsById = {};
            const rootComments = [];
            
            comentarios_raw.forEach(comment => {
                comment.replies = []; 
                commentsById[comment.ID] = comment;
            });

            comentarios_raw.forEach(comment => {
                const parentId = comment.Comentario_Padre_Id ? parseInt(comment.Comentario_Padre_Id) : null;
                
                if (parentId !== null && commentsById[parentId]) {
                    commentsById[parentId].replies.push(comment);
                } else {
                    rootComments.push(comment);
                }
            });
            
            return rootComments;
        }

        function createCommentHTML(com, is_reply = false) {
            const com_id = com.ID || ''; 
            const autor_tipo_lower = safeText(com.Autor_Tipo || '').toLowerCase();
            const com_tag_class = autor_tipo_lower === 'alumno' ? 'tag-alumno' : 'tag-maestro';
            const full_author_name = safeText(com.Autor_Nombre || 'Anónimo');
            const com_contenido = com.Contenido || '';
            const com_imagen_ruta = com.Imagen_Ruta || null;
            const autorTipoDisplay = safeText(autor_tipo_lower.charAt(0).toUpperCase() + autor_tipo_lower.slice(1));
            
            const style_class = is_reply ? 'comment-item comment-reply' : 'comment-item';
            
            let html = `<div class='${style_class}' id='comment-${com_id}'>`;
            html += `    <div class='comment-author-meta'>`;
            html += `        <span class='tag ${com_tag_class}'>${autorTipoDisplay}</span>`;
            html += `        <span>**${full_author_name}** - ${safeText(com.Fecha_Comentario || 'N/A')}</span>`;
            html += `    </div>`;
            
            if (com_imagen_ruta) { 
                const fullImagePath = safeText('../' + com_imagen_ruta);
                html += `<img src='${fullImagePath}' 
                             alt='Imagen adjunta al comentario' 
                             class='comment-image' 
                             onclick='openLightbox(this)'
                         />`;
            }
            
            html += `    <div class='comment-body'>`;
            html += nl2br(com_contenido); 
            html += `    </div>`;
            
            html += `    <div style='margin-top: 10px;'>`;
            html += `        <a href='#' 
                                   class='reply-btn reply-btn-inline' 
                                   data-comment-id='${com_id}' 
                                   data-comment-author='${full_author_name}'
                                >`;
            html += `            <i class='fa-solid fa-reply'></i> Responder`;
            html += `        </a>`;
            html += `    </div>`;

            html += `<div id='reply-form-container-${com_id}' class='inline-reply-container'></div>`;
            
            html += `</div>`; 

            const div = document.createElement('div');
            div.innerHTML = html.trim();
            
            if (com.replies && com.replies.length > 0) {
                const repliesContainer = document.createElement('div');
                repliesContainer.className = 'comment-replies-container';
                com.replies.forEach(reply => {
                    // Nota: el método appendChild mueve el elemento, no lo copia.
                    repliesContainer.appendChild(createCommentHTML(reply, true));
                });
                div.firstChild.appendChild(repliesContainer); 
            }
            
            return div.firstChild;
        }

        function renderCommentsSection(comentarios_arbol, respuestas_count) {
            const commentList = document.getElementById('comment-list-js');
            const commentHeader = document.getElementById('comment-header-js');
            commentList.innerHTML = ''; 

            commentHeader.textContent = `Respuestas (${respuestas_count})`;

            if (comentarios_arbol.length === 0) {
                commentList.innerHTML = '<p style="color: var(--text-muted);" id="no-comments-message">Sé el primero en responder a esta publicación.</p>';
                return;
            }

            comentarios_arbol.forEach(com => {
                commentList.appendChild(createCommentHTML(com, false));
            });

            // Es fundamental re-adjuntar los listeners después de inyectar el HTML
            attachReplyButtonListeners();
        }

        function renderPostDetail(publicacion) {
            document.title = safeText(publicacion.titulo) + ' - Foro';
            
            const postTitle = document.getElementById('post-title-js');
            const postMeta = document.getElementById('post-meta-js');
            const postImageContainer = document.getElementById('post-image-js');
            const postContent = document.getElementById('post-content-js');

            const autorTipoLower = safeText(publicacion.autor_tipo).toLowerCase();
            const tagClass = autorTipoLower === 'alumno' ? 'tag-alumno' : 'tag-maestro';
            const autorTipoDisplay = safeText(autorTipoLower.charAt(0).toUpperCase() + autorTipoLower.slice(1));
            
            postTitle.textContent = safeText(publicacion.titulo || 'Publicación sin título');
            
            postMeta.innerHTML = `
                <span class="tag ${tagClass}">${autorTipoDisplay}</span>
                <span><i class="fa-solid fa-user-circle"></i> Publicado por: **${safeText(publicacion.autor_nombre || 'Anónimo')}**</span>
                <span><i class="fa-solid fa-calendar"></i> Fecha: ${safeText(publicacion.fecha_publicacion || 'N/A')}</span>
                <span><i class="fa-solid fa-eye"></i> Vistas: ${publicacion.visitas || 0}</span>
            `;

            postContent.innerHTML = nl2br(publicacion.contenido || 'No hay contenido para mostrar.');

            postImageContainer.innerHTML = ''; 
if (publicacion.imagen_ruta) {
    const fullImagePath = safeText(publicacion.imagen_ruta); // ← CORREGIDO
    const imgElement = document.createElement('img');
    imgElement.src = fullImagePath;
    imgElement.alt = 'Imagen adjunta a la publicación';
    imgElement.className = 'post-image';
    imgElement.onclick = () => window.openLightbox(imgElement);
    imgElement.onerror = function() {
        this.style.display = 'none';
        console.error('Error al cargar la imagen de la publicación: ' + fullImagePath);
    };
    postImageContainer.appendChild(imgElement);
}

        }

        async function fetchPostDetails() {
            const publicacionId = getUrlParam('id');
            const loadingMessage = document.getElementById('loading-message');
            const detailContainer = document.getElementById('post-detail-container');
            const errorMessageContainer = document.getElementById('error-message-container');
            const mainCommentForm = document.getElementById('main-comment-form-wrapper');

            loadingMessage.style.display = 'block';
            detailContainer.style.display = 'none';
            errorMessageContainer.style.display = 'none';
            mainCommentForm.style.display = 'none';

            if (!publicacionId) {
                loadingMessage.style.display = 'none';
                errorMessageContainer.style.display = 'block';
                document.getElementById('url-id-display').textContent = '[Vacío o No Numérico]';
                return;
            }
            
            document.getElementById('publicacion_id_hidden').value = publicacionId;

            try {
                const url = `../Controlador/obtenerDetallePublicacionControlador.php?id=${publicacionId}`;
                const response = await fetch(url);
                const data = await response.json();

                loadingMessage.style.display = 'none';

                if (data.status === 'success' && data.publicacion) {
                    detailContainer.style.display = 'block';
                    mainCommentForm.style.display = 'block';
                    
                    // Asegúrate de que los comentarios sean tratados como un array para el procesador
                    const comentariosArray = data.publicacion.comentarios || [];
                    
                    renderPostDetail({
                        // Mapeo de campos del JSON a las variables esperadas por renderPostDetail
                        titulo: data.publicacion.titulo,
                        autor_nombre: data.publicacion.autor_nombre,
                        autor_tipo: data.publicacion.autor_tipo,
                        fecha_publicacion: data.publicacion.fecha_publicacion,
                        visitas: data.publicacion.visitas, // Asumo que el JSON devuelve visitas
                        imagen_ruta: data.publicacion.imagen_ruta,
                        contenido: data.publicacion.contenido,
                    }); 
                    
                    const comentariosArbol = buildCommentTreeJS(comentariosArray);
                    renderCommentsSection(comentariosArbol, comentariosArray.length);

                } else {
                    errorMessageContainer.style.display = 'block';
                    document.getElementById('url-id-display').textContent = publicacionId;
                }

            } catch (error) {
                console.error("Error al cargar la publicación:", error);
                loadingMessage.style.display = 'none';
                errorMessageContainer.style.display = 'block';
                mainCommentForm.style.display = 'none'; 
                document.getElementById('url-id-display').textContent = publicacionId + ' (Error de Conexión)';
            }
        }
        
        // --- LÓGICA DE INTERACCIÓN (Original con correcciones mínimas) ---
        
        const parentIdField = document.getElementById('comentario_padre_id');
        const replyNotification = document.getElementById('reply-to-notification');
        const replyAuthorSpan = document.getElementById('reply-to-author');
        const formTitle = document.getElementById('form-title');
        const mainFormContainer = document.getElementById('main-comment-form-container'); 
        const mainFormWrapper = document.getElementById('main-comment-form-wrapper'); 
        const contentTextarea = document.getElementById('contenido'); 
        const fileInput = document.getElementById('imagen_comentario');
        const fileNameDisplay = document.getElementById('file-name-display');
        
        const originalPlaceholder = contentTextarea ? contentTextarea.placeholder : '';
        const originalFormTitle = formTitle ? formTitle.innerHTML : '';
        let activeReplyContainerId = null; 

        // LIGHTBOX
        const lightboxModal = document.getElementById('imageLightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        const closeButton = document.getElementsByClassName('lightbox-close')[0];

        window.openLightbox = function(imgElement) {
            lightboxModal.style.display = 'block';
            lightboxImage.src = imgElement.src;
            document.body.style.overflow = 'hidden'; 
        }

        function closeLightbox() {
            lightboxModal.style.display = 'none';
            document.body.style.overflow = 'auto'; 
        }
        if (closeButton) closeButton.onclick = closeLightbox;
        if (lightboxModal) {
            lightboxModal.onclick = function(event) {
                if (event.target === lightboxModal) closeLightbox();
            }
        }
        
        // RESPUESTA INLINE
        function activateInlineReply(parentId, parentAuthor) {
            if (!mainFormContainer || !mainFormWrapper) return;
            
            if (activeReplyContainerId) {
                cancelReply();
            }

            const targetContainerId = `reply-form-container-${parentId}`;
            const targetContainer = document.getElementById(targetContainerId);

            if (!targetContainer) return;
            
            targetContainer.appendChild(mainFormContainer);
            activeReplyContainerId = targetContainerId;

            parentIdField.value = parentId;
            replyAuthorSpan.textContent = parentAuthor;
            replyNotification.style.display = 'flex'; 

            formTitle.innerHTML = '<i class="fa-solid fa-reply-all"></i> Respondiendo a un Comentario';
            contentTextarea.placeholder = `Escribe tu respuesta pública para ${parentAuthor}...`;
            mainFormContainer.classList.add('is-inline');
            targetContainer.classList.add('active');

            targetContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            contentTextarea.focus(); 
        }
        
        window.cancelReply = function() {
            if (!mainFormContainer || !mainFormWrapper) return;
            
            mainFormWrapper.appendChild(mainFormContainer);

            if (activeReplyContainerId) {
                const activeContainer = document.getElementById(activeReplyContainerId);
                if (activeContainer) {
                    activeContainer.classList.remove('active');
                }
                activeReplyContainerId = null;
            }

            parentIdField.value = '';
            replyNotification.style.display = 'none';
            replyAuthorSpan.textContent = '';
            
            formTitle.innerHTML = originalFormTitle;
            contentTextarea.placeholder = originalPlaceholder;
            mainFormContainer.classList.remove('is-inline');
            
            if (fileInput) fileInput.value = '';
            if (fileNameDisplay) {
                fileNameDisplay.textContent = 'Ningún archivo seleccionado';
                fileNameDisplay.style.color = 'var(--text-muted)';
            }
            
            setTimeout(() => mainFormContainer.scrollIntoView({ behavior: 'smooth' }), 50);
            setTimeout(() => contentTextarea.focus(), 500);
        }
        
        function attachReplyButtonListeners() {
            document.querySelectorAll('.reply-btn-inline').forEach(button => {
                if (!button.dataset.listenerAttached) {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        const parentId = this.getAttribute('data-comment-id');
                        const parentAuthor = this.getAttribute('data-comment-author');
                        activateInlineReply(parentId, parentAuthor);
                    });
                    button.dataset.listenerAttached = 'true';
                }
            });
        }


        document.addEventListener('DOMContentLoaded', function() {
            
            fetchPostDetails();

            if (fileInput && fileNameDisplay) {
                fileInput.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        fileNameDisplay.textContent = this.files[0].name;
                        fileNameDisplay.style.color = 'var(--accent-green)'; 
                    } else {
                        fileNameDisplay.textContent = 'Ningún archivo seleccionado';
                        fileNameDisplay.style.color = 'var(--text-muted)';
                    }
                });
            }

            document.getElementById('comment-form').addEventListener('submit', function() {
                if (activeReplyContainerId && mainFormWrapper && mainFormContainer) {
                    mainFormWrapper.appendChild(mainFormContainer);
                }
            });
        });
    </script>
</body>
</html>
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
  const urlParams = new URLSearchParams(window.location.search);
        let claseId = urlParams.get('id'); // 'claseId' ahora es let
        const feedContainer = document.getElementById('feed-container');
        const classTitle = document.getElementById('class-title');
        const maestroId = window.AppConfig.maestroId;
        const editPostModal = document.getElementById('editPostModal');

        // Referencias a la nueva modal de entregas
        const deliveriesModal = document.getElementById('deliveries-modal');
        const deliveriesModalTitle = document.getElementById('deliveries-modal-title');
        const deliveriesListContainer = document.getElementById('deliveries-list-container');
        
        // Nueva variable global para las herramientas IA
        let herramientasIA = []; 

        if (claseId) {
            document.getElementById('clase-id-input').value = claseId;
            cargarContenidoClase();
    
            document.addEventListener('DOMContentLoaded', () => {
                attachPostFormListener();
                attachFileUploadListener();
            });
        } else {
            classTitle.textContent = 'Clase no encontrada';
            feedContainer.innerHTML = `<p style="color: var(--accent-red); text-align: center;">El ID de la clase no se encontró en la URL.</p>`;
        }

        async function cargarContenidoClase() {
            try {
                const res = await fetch(`../Controlador/obtener_publicaciones.php?clase_id=${claseId}`);
                
                if (!res.ok) {
                    throw new Error(`HTTP error! status: ${res.status}`);
                }

                const data = await res.json();
                
                if (data.status === 'success') {
                    // Cargar los datos de la clase
                    classTitle.textContent = data.clase.Nombre;
                    
                    // Almacenar las herramientas IA y renderizar los <select>
                    herramientasIA = data.herramientas || [];
                    renderizarHerramientasIA(); // LLAMADA A LA FUNCIÓN
                    
                    // Renderizar el resto del contenido
                    renderizarPublicaciones(data.publicaciones);
                    renderizarMiembros(data.miembros);
                } else {
                    classTitle.textContent = 'Error';
                    feedContainer.innerHTML = `<p style="color: var(--accent-red); text-align: center;">${data.message}</p>`;
                }
            } catch (err) {
                console.error('Error al cargar la clase:', err);
                classTitle.textContent = 'Error de conexión';
                feedContainer.innerHTML = `<p style="color: var(--accent-red); text-align: center;">No se pudo conectar con el servidor.</p>`;
            }
        }
        
        /**
         * Rellena los selectores de IA en el formulario de publicación y la modal de edición.
         */
        function renderizarHerramientasIA() {
            // Se usa el ID ia-select para la publicación
            const selectPublicar = document.getElementById('ia-select');
            const selectEditar = document.getElementById('edit-ia-select');

            // Limpiar selectores
            selectPublicar.innerHTML = '<option value="">-- No recomendar IA --</option>';
            selectEditar.innerHTML = '<option value="">-- No recomendar IA --</option>';

            herramientasIA.forEach(ia => {
                const option = `<option value="${ia.Id}">${ia.Nombre}</option>`;
                selectPublicar.innerHTML += option;
                selectEditar.innerHTML += option;
            });
        }


        // --- FUNCIÓN PRINCIPAL DE RENDERIZADO (MODIFICADA: SE ELIMINA EL CONTADOR DE ENTREGAS) ---
        function renderizarPublicaciones(publicaciones) {
            feedContainer.innerHTML = '';
            if (publicaciones.length === 0) {
                feedContainer.innerHTML = `<p style="color: var(--text-muted); text-align: center;">No hay publicaciones todavía. ¡Sé el primero en publicar!</p>`;
                return;
            }

            publicaciones.forEach(publicacion => {
                // --- 1. ARCHIVOS ---
                let archivosHtml = '';
                if (publicacion.archivos && publicacion.archivos.length > 0) {
                    archivosHtml = publicacion.archivos.map(archivo => 
                        // Se usa la clase post-attachment-btn (el nuevo estilo de botón)
                        `<a href="../${archivo.Ruta}" target="_blank" class="post-attachment-btn"><i class="fa-solid fa-file-pdf"></i> ${archivo.Nombre_original}</a>`
                    ).join('');
                    archivosHtml = `<div class="post-attachments">${archivosHtml}</div>`;
                }


        let iaHtml = '';

        if (publicacion.Nombre_IA_Recomendada) {
            iaHtml = `
                <div class="post-ia-recommended">
                    <i class="fa-solid fa-robot"></i>
                    IA recomendada: <a href="${publicacion.URL_IA_Recomendada}" target="_blank" rel="noopener noreferrer">
                ${publicacion.Nombre_IA_Recomendada}
            </a>
                </div>
            `;
        }
// ...
                // --- 3. SECCIÓN DE ENTREGAS Y FECHA LÍMITE (MODIFICADO) ---
                let taskInfoHtml = '';
                let fechaEntregaHtml = '';
                
                if (publicacion.Fecha_entrega) {
                    const fecha = new Date(publicacion.Fecha_entrega); 
                    const fechaFormateada = fecha.toLocaleDateString('es-ES', { 
                        year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' 
                    });
                    fechaEntregaHtml = `<span><i class="fa-solid fa-calendar-alt"></i> Fecha Límite: ${fechaFormateada}</span>`;
                    
                    // Solo se mantiene el botón dentro del contenedor para mantener el estilo
                    taskInfoHtml = `
                        <div class="task-delivery-summary">
                            <button type="button" class="btn-view-deliveries" 
                                    onclick="openDeliveriesModal('${publicacion.Id}', '${publicacion.Titulo.replace(/'/g, "\\'")}', event)">
                                <i class="fa-solid fa-eye"></i> Ver Entregas
                            </button>
                        </div>
                    `;
                }
                
                let actionButtonsHtml = '';
                if (publicacion.Usuario_Id == maestroId) {
                    actionButtonsHtml = `
                        <div class="post-actions-meta">
                            <button class="edit-post-btn" data-post='${JSON.stringify(publicacion)}'><i class="fa-solid fa-edit"></i></button>
                            <button class="delete-post-btn" data-post-id="${publicacion.Id}"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    `;
                }


                feedContainer.innerHTML += `
                    <div class="post-card" data-post-id="${publicacion.Id}">
                        <h3>${publicacion.Titulo}</h3>
                        <p>${publicacion.Contenido}</p>
                        ${iaHtml}
                        ${archivosHtml}
                        ${taskInfoHtml} <div class="post-meta">
                            <span><i class="fa-solid fa-clock"></i> Publicado: ${publicacion.Fecha_publicacion}</span>
                            ${fechaEntregaHtml}
                            ${actionButtonsHtml}
                        </div>
                    </div>
                `;
            });
            attachDeletePostListeners();
            attachEditPostListeners();
        }

        // --- FUNCIONES DE LA MODAL ---

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.add('active');
            modal.style.display = 'flex';
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.remove('active');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300); 
        }
        
        function closeDeliveriesModal() {
            deliveriesModal.classList.remove('active');
            setTimeout(() => {
                deliveriesModal.style.display = 'none';
            }, 300); 
        }

        /**
         * Abre la modal de entregas y hace la llamada para obtener el listado y los totales.
         */
        async function openDeliveriesModal(publicacionId, titulo, event) {
            if (event) event.stopPropagation();

            deliveriesModalTitle.textContent = titulo;
            deliveriesListContainer.innerHTML = '<p style="text-align: center; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin"></i> Cargando entregas...</p>';
            deliveriesModal.classList.add('active');
            deliveriesModal.style.display = 'flex';

            try {
              
                const response = await fetch(`../Controlador/obtener_entregas_publicacion.php?publicacion_id=${publicacionId}&clase_id=${claseId}`);
                
                if (!response.ok) throw new Error('Error al obtener los datos del servidor.');

                const data = await response.json();

                if (data.status === 'success' && data.totales) {
                    renderDeliveriesList(data.entregas, data.totales);
                } else {
                    deliveriesListContainer.innerHTML = `<p style="text-align: center; color: var(--accent-red);">Error: ${data.message}</p>`;
                }

            } catch (error) {
                console.error('Error al cargar entregas:', error);
                deliveriesListContainer.innerHTML = `<p style="text-align: center; color: var(--accent-red);">No se pudo conectar con el servidor.</p>`;
            }
        }
        
        /**
         * Renderiza la lista de entregas, incluyendo los contadores de totales.
         * @param {Array} entregas - Lista de alumnos y sus entregas.
         * @param {Object} totales - Objeto con TotalAlumnos y TotalEntregas.
         */
        function renderDeliveriesList(entregas, totales) {
            const deliveriesListContainer = document.getElementById('deliveries-list-container'); 
            
            // --- Mostrar los totales arriba del listado ---
            let totalesHtml = '';
            if (totales) {
                totalesHtml = `
                    <div style="display: flex; justify-content: space-around; background: var(--bg-secondary); padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid var(--accent-purple);">
                        <div style="text-align: center;">
                            <span style="display: block; font-size: 1.8em; font-weight: 700; color: var(--accent-green);">${totales.TotalEntregas || 0}</span>
                            <span style="font-size: 0.9em; color: var(--text-muted);">Entregas Realizadas</span>
                        </div>
                        <div style="text-align: center;">
                            <span style="display: block; font-size: 1.8em; font-weight: 700; color: var(--accent-blue);">${totales.TotalAlumnos || 0}</span>
                            <span style="font-size: 0.9em; color: var(--text-muted);">Total de Alumnos</span>
                        </div>
                    </div>
                `;
            }

            if (!entregas || entregas.length === 0) {
                deliveriesListContainer.innerHTML = totalesHtml + `<p style="text-align: center; color: var(--text-muted);">No hay alumnos asignados o no hay entregas registradas.</p>`;
                return;
            }

            let listHtml = totalesHtml + '<ul class="delivery-list">'; // Añade los totales al inicio

            entregas.forEach(entrega => {
                
                const rutaArchivo = entrega.Ruta_Archivo || entrega.Ruta_archivo || entrega.ruta_archivo; 
                
                // Se considera entregado si la ruta existe y no está vacía.
                const entregado = rutaArchivo && rutaArchivo.trim().length > 0; 
                
                const iconoStatus = entregado ? 
                    '<i class="fa-solid fa-check-circle delivery-status-icon submitted"></i>' :
                    '<i class="fa-solid fa-clock delivery-status-icon missing"></i>';
                
                // Formato de fecha
                let fechaDisplay = `<span style="font-size: 0.85em; color: var(--text-muted);">Pendiente</span>`;
                // Usamos entrega.Fecha_Entrega (o la capitalización que te devuelva el JSON)
                if (entregado && entrega.Fecha_Entrega) { 
                    const fechaEntrega = new Date(entrega.Fecha_Entrega).toLocaleDateString('es-ES', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
                    fechaDisplay = `<span style="font-size: 0.85em; color: var(--accent-green);">${fechaEntrega}</span>`;
                }

                // Botón para descargar/ver el archivo
                const botonEntrega = entregado ? 
                    // Usamos la variable rutaArchivo que ya fue determinada correctamente
                    `<a href="../${rutaArchivo}" target="_blank" class="btn-task" style="padding: 8px 15px; background-color: var(--accent-blue); border-radius: 8px; font-weight: 600; text-decoration: none;"><i class="fa-solid fa-download"></i> Descargar</a>` :
                    `<span style="color: var(--text-muted); font-size: 0.9em;">-</span>`;

                listHtml += `
                    <li>
                        <div style="display: flex; align-items: center;">
                            ${iconoStatus}
                            <span style="font-weight: 600; margin-right: 15px;">${entrega.Nombre_alumno} ${entrega.Apellido_alumno}</span>
                            ${fechaDisplay}
                        </div>
                        ${botonEntrega}
                    </li>
                `;
            });

            listHtml += '</ul>';
            deliveriesListContainer.innerHTML = listHtml;
        }


        // Funciones existentes (renderizarMiembros, attachDeletePostListeners, etc.)
        // --------------------------------------------------------------------------

        function attachEditPostListeners() {
            document.querySelectorAll('.edit-post-btn').forEach(button => {
                if (button.dataset.listenerAttachedEdit) return; 

                button.addEventListener('click', function() {
                    const publicacion = JSON.parse(this.dataset.post); 
                    
                    document.getElementById('edit-post-id').value = publicacion.Id;
                    document.getElementById('edit-titulo').value = publicacion.Titulo;
                    document.getElementById('edit-contenido').value = publicacion.Contenido;
                    
                    // Asignamos el ID de IA al select. La función renderizarHerramientasIA() ya se encargó de poblar las opciones.
                    document.getElementById('edit-ia-select').value = publicacion.IA_Recomendada || '';

                    let fechaEntrega = '';
                    if (publicacion.Fecha_entrega) {
                        const date = new Date(publicacion.Fecha_entrega);
                        fechaEntrega = date.toISOString().slice(0, 16);
                    }
                    document.getElementById('edit-fecha-entrega').value = fechaEntrega;

                    openModal('editPostModal');
                });

                button.dataset.listenerAttachedEdit = 'true';
            });
            
            document.getElementById('editForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                try {
                    const res = await fetch(this.action, {
                        method: 'POST',
                        body: formData
                    });

                    const data = await res.json();
                    alert(data.message);

                    if (data.status === 'success') {
                        closeModal('editPostModal');
                        cargarContenidoClase(); 
                    }
                } catch (err) {
                    console.error("Error al editar la publicación:", err);
                    alert("Ocurrió un error de conexión al intentar guardar.");
                }
            });
        }


        function renderizarMiembros(miembros) {
            const memberList = document.querySelector('.member-list');
            memberList.innerHTML = '';
            
            if (!miembros || miembros.length === 0) {
                memberList.innerHTML = `<p style="color: var(--text-muted); font-size: 0.9em;">No hay miembros en esta clase.</p>`;
                return;
            }
            
            let miembrosHtml = '';
            miembros.forEach(miembro => {
                const rolDisplay = (miembro.Tipo === 'Maestro' || miembro.Tipo === 'Profesor') ? 'Maestro' : 'Alumno';
                
                const inicialNombre = miembro.Nombre ? miembro.Nombre.charAt(0) : '';
                const inicialApellido = miembro.Apellido ? miembro.Apellido.charAt(0) : '';
                const iniciales = (inicialNombre + inicialApellido).toUpperCase();
                
                miembrosHtml += `
                    <li>
                        <div class="member-avatar">${iniciales}</div>
                        <div class="member-info">
                            <div class="name">${miembro.Nombre} ${miembro.Apellido}</div>
                            <div class="role">${rolDisplay}</div>
                        </div>
                    </li>
                `;
            });
            memberList.innerHTML = miembrosHtml;
        }

        function attachDeletePostListeners() {
            document.querySelectorAll('.delete-post-btn').forEach(button => {
                
                if (button.dataset.listenerAttached) return;

                button.addEventListener('click', async function() {
                
                    const postCard = this.closest('.post-card');
                    const postId = this.dataset.postId;

                    if (!postId) {
                        console.error("Error: No se pudo encontrar el ID de la publicación.");
                        alert("Error: No se pudo encontrar el ID. Recarga la página.");
                        return;
                    }

                    if (confirm('¿Estás seguro de que deseas eliminar esta publicación?')) {
                        try {
                            const res = await fetch(`../Controlador/eliminar_publicacion.php?id=${postId}`);
                            const data = await res.json();
                            
                            if (data.status === 'success') {
                                
                                postCard.remove();
                                alert(data.message);
                            } else {
                            
                                alert('Error: ' + data.message);
                            }
                        } catch (err) {
                            console.error("Error en la petición fetch:", err);
                            alert('Ocurrió un error de conexión al intentar eliminar.');
                        }
                    }
                });

                button.dataset.listenerAttached = 'true';
            });
        }

        function attachPostFormListener() {
            document.getElementById('publicarForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                try {
                    const res = await fetch('../Controlador/crear_publicacion.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await res.json();
                    alert(data.message);
                    if (data.status === 'success') {
                        this.reset();
                        document.getElementById('file-name').textContent = '';
                        cargarContenidoClase();
                    }
                } catch (err) {
                    console.error(err);
                    alert("Ocurrió un error al intentar publicar.");
                }
            });
        }
        

        function attachFileUploadListener() {
            document.getElementById('file-upload').addEventListener('change', function() {
                const fileName = this.files.length > 0 ? this.files[0].name : '';
                document.getElementById('file-name').textContent = fileName;
            });
        }
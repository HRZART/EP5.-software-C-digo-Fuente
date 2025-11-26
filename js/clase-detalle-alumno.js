 const urlParams = new URLSearchParams(window.location.search);
    const claseId = urlParams.get('id');
    const feedContainer = document.getElementById('feed-container');
    const classTitle = document.getElementById('class-title');
    
    // El ID del estudiante (obtenido de PHP en la sesión)
    const estudianteId = window.AppConfig.estudianteId;

    if (claseId) {
        cargarContenidoClase();
    } else {
        classTitle.textContent = 'Clase no encontrada';
        feedContainer.innerHTML = `<p style="color: var(--accent-red); text-align: center;">El ID de la clase no se encontró en la URL.</p>`;
    }

    async function cargarContenidoClase() {
        try {
            // 1. CORRECCIÓN: Se envía el alumno_id para que el controlador verifique la entrega
            const res = await fetch(`../Controlador/obtener_publicaciones.php?clase_id=${claseId}&alumno_id=${estudianteId}`); 
            
            if (!res.ok) {
                throw new Error(`HTTP error! status: ${res.status}`);
            }

            const data = await res.json();
            
            if (data.status === 'success') {
                classTitle.textContent = data.clase.Nombre;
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

function renderizarPublicaciones(publicaciones) {
    const feedContainer = document.getElementById('feed-container'); 
    const claseId = urlParams.get('id'); // Asegúrate de que claseId esté accesible
    
    feedContainer.innerHTML = '';
    
    if (publicaciones.length === 0) {
        feedContainer.innerHTML = '<p class="text-center">No hay publicaciones en esta clase todavía.</p>';
        return;
    }

    publicaciones.forEach(publicacion => {
        // --- 1. ARCHIVOS ---
        let archivosHtml = '';
        if (publicacion.archivos && publicacion.archivos.length > 0) {
            
            archivosHtml = publicacion.archivos.map(archivo => 
                `<a href="../${archivo.Ruta}" target="_blank" class="post-attachment-btn"><i class="fa-solid fa-file-pdf"></i> ${archivo.Nombre_original}</a>`
            ).join('');
            // Se envuelve en el contenedor 'post-attachments'
            archivosHtml = `<div class="post-attachments">${archivosHtml}</div>`;
        }

        // --- 2. IA RECOMENDADA ---
let iaHtml = '';

const iaName = String(publicacion.IA_Recomendada ?? '').trim().toLowerCase();
const iaNombre = String(publicacion.Nombre_IA_Recomendada ?? '').trim();
const iaUrl = publicacion.URL_IA_Recomendada ?? '#';

// Si el nombre o IA no son válidos (null, "null", vacío, undefined)
if (!iaName || iaName === 'null' || iaName === 'undefined' || iaName === '') {
    iaHtml = `
        <div class="ia-tag ia-tag-none" style="opacity: 0.6; border-color: var(--text-muted); background: var(--bg-tertiary);">
            <i class="fa-solid fa-robot" style="color: var(--text-muted); animation: none;"></i>
            Sin IA Recomendada
        </div>
    `;
} else {
    iaHtml = `
        <div class="ia-tag">
            <i class="fa-solid fa-robot"></i>
            IA Recomendada:
            <a href="${iaUrl}" target="_blank" rel="noopener noreferrer">
                ${iaNombre}
            </a>
        </div>
    `;
}




        // --- 3. BOTÓN DE TAREA Y FECHA LÍMITE ---
        let fechaEntregaHtml = '';
        let taskButtonHtml = '';
        const tareaYaEntregada = publicacion.Fecha_Entrega_Alumno;
        
        if (publicacion.Fecha_entrega) {
            const fecha = new Date(publicacion.Fecha_entrega); 
            const fechaFormateada = fecha.toLocaleDateString('es-ES', { 
                year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' 
            });
            fechaEntregaHtml = `<span><i class="fa-solid fa-calendar-alt"></i> Fecha Límite: ${fechaFormateada}</span>`;
            
            if (tareaYaEntregada) {
                const fechaEntregaAlumno = new Date(tareaYaEntregada);
                const fechaEntregadaFormateada = fechaEntregaAlumno.toLocaleDateString('es-ES', { 
                    day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' 
                });

                taskButtonHtml = `
                    <button type="button" class="btn-task btn-entregado" disabled 
                            style="background-color: var(--accent-green); cursor: default; opacity: 0.8; box-shadow: none;">
                        <i class="fa-solid fa-check-circle"></i> Tarea Entregada el ${fechaEntregadaFormateada}
                    </button>
                `;
            } else {
                taskButtonHtml = `
                    <button type="button" class="btn-task" onclick="openModal('${publicacion.Id}', '${publicacion.Titulo.replace(/'/g, "\\'")}', '${claseId}', event)">
                        <i class="fa-solid fa-upload"></i> Entregar Tarea
                    </button>
                `;
            }
        }
        
        // --- 4. RENDERIZADO FINAL ---
        feedContainer.innerHTML += `
            <div class="post-card" data-post-id="${publicacion.Id}">
                <h3>${publicacion.Titulo}</h3>
                <p>${publicacion.Contenido}</p>
                ${iaHtml} 
                ${archivosHtml}
                ${taskButtonHtml}
                <div class="post-meta">
                    <span><i class="fa-solid fa-clock"></i> Publicado el ${publicacion.Fecha_publicacion}</span>
                    ${fechaEntregaHtml}
                </div>
            </div>
        `;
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
        // ...
    }
    
    
    const taskModal = document.getElementById('task-modal');
    const modalTitle = document.getElementById('modal-task-title');
    const modalPublicacionId = document.getElementById('modal-publicacion-id');
    const modalClaseId = document.getElementById('modal-clase-id');

    function openModal(publicacionId, titulo, claseId, event) {
        event.preventDefault(); 
        modalTitle.textContent = titulo;
        modalPublicacionId.value = publicacionId;
        modalClaseId.value = claseId;
        taskModal.classList.add('show');
        setTimeout(() => document.getElementById('task-file').focus(), 300);
    }

    function closeModal() {
        taskModal.classList.remove('show');
        document.getElementById('task-upload-form').reset(); 
    }
    
    taskModal.addEventListener('click', (e) => {
        if (e.target === taskModal) {
            closeModal();
        }
    });

    

    const taskUploadForm = document.getElementById('task-upload-form');
    
    taskUploadForm.addEventListener('submit', async (e) => {
        e.preventDefault(); 

        const formData = new FormData(taskUploadForm);
        const submitButton = taskUploadForm.querySelector('button[type="submit"]');
        
        // Asegurar que el ID del alumno vaya al controlador de entrega
        formData.append('alumno_id', estudianteId); 

        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Subiendo...';

        try {
            const response = await fetch('../Controlador/subir_entrega.php', {
                method: 'POST',
                body: formData 
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                alert('✅ ¡Tarea entregada con éxito!');
                
                // Recargar contenido. Esto llama a obtener_publicaciones.php con el estado actualizado
                await cargarContenidoClase(); 
                
                closeModal(); 
                
            } else {
                alert('❌ Error al subir la tarea: ' + data.message);
            }

        } catch (error) {
            console.error('Error de conexión o de red:', error);
            alert('❌ Error de conexión con el servidor. Inténtalo de nuevo.');

        } finally {
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="fa-solid fa-upload"></i> Subir Entrega';
        }
    });
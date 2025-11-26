       
       // Elementos DOM para la tabla y mensajes
        const topicsTableBody = document.getElementById('topicsTableBody');
        const noDataMessage = document.getElementById('noDataMessage');
        const topicTable = document.getElementById('topicTable');
        
        // Variable PHP para la construcción de enlaces, accesible en JS
       const linkBase = window.AppConfig.linkBase;

        // Elementos del Modal
        const modal = document.getElementById("newTopicModal");
        const btn = document.getElementById("openModalBtn");
        const span = document.getElementsByClassName("close-btn")[0];
        const newTopicForm = document.getElementById("newTopicForm"); // Obtenemos el formulario

        /**
         * Función para validar el formulario antes de enviarlo.
         * Muestra una alerta si los campos requeridos están vacíos.
         * @returns {boolean} - true si la validación es exitosa, false en caso contrario.
         */
        function validateForm(event) {
            const tituloInput = document.getElementById('titulo');
            const contenidoTextarea = document.getElementById('contenido');

            // Limpiar clases de error previas
            tituloInput.classList.remove('invalid');
            contenidoTextarea.classList.remove('invalid');

            let isValid = true;

            if (tituloInput.value.trim() === "") {
                alert("El título del tema no puede estar vacío.");
                tituloInput.classList.add('invalid');
                tituloInput.focus();
                isValid = false;
            } else if (contenidoTextarea.value.trim() === "") {
                alert("El contenido de la publicación no puede estar vacío.");
                contenidoTextarea.classList.add('invalid');
                contenidoTextarea.focus();
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault(); // Detiene el envío del formulario si falla la validación
            }
            return isValid;
        }

        // Asignar el evento de validación al envío del formulario
        newTopicForm.addEventListener('submit', validateForm);

        /**
         * Renderiza la lista de publicaciones en la tabla.
         * @param {Array<Object>} publications - Lista de publicaciones obtenida del controlador.
         */
        function renderPublications(publications) {
            topicsTableBody.innerHTML = ''; // Limpiar contenido existente
            
            if (!publications || publications.length === 0) {
                topicTable.style.display = 'none';
                noDataMessage.style.display = 'block';
                return;
            }

            topicTable.style.display = 'table';
            noDataMessage.style.display = 'none';

            publications.forEach(pub => {
                // Sanitización básica para evitar XSS si los datos no están limpios del lado del controlador.
                // Idealmente, el controlador debería devolver HTML seguro, pero se hace un escape básico aquí.
                const titulo = pub.Titulo ? pub.Titulo.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;') : 'Tema sin título';
                const autorNombre = pub.Autor_Nombre ? pub.Autor_Nombre.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;') : 'N/A';
                const autorTipo = pub.Autor_Tipo ? pub.Autor_Tipo.toLowerCase() : '';
                
                const tagClass = autorTipo === 'alumno' ? 'tag-alumno' : 'tag-maestro';
                const temaLink = linkBase + encodeURIComponent(pub.Id || '');
                const autorTipoText = autorTipo.charAt(0).toUpperCase() + autorTipo.slice(1);

                const row = document.createElement('tr');
                row.className = 'topic-row';
                // El enlace se construye con la variable PHP $link_base para mantener el ID de usuario si es necesario
                row.setAttribute('onclick', `window.location.href='${temaLink}'`);

                row.innerHTML = `
                    <td>
                        <span class="tag ${tagClass}">${autorTipoText || 'N/A'}</span>
                        <span class="topic-link">${titulo}</span>
                    </td>
                    <td class="topic-meta">${autorNombre}</td>
                    <td class="topic-meta response-count" style="text-align:center;">${pub.Respuestas || 0}</td>
                    <td class="topic-meta view-count" style="text-align:center;">${pub.Vistas || 0}</td>
                    <td class="topic-meta">${pub.Fecha_Publicacion || 'N/A'}</td>
                `;

                topicsTableBody.appendChild(row);
            });
        }

        /**
         * Función asíncrona para obtener las publicaciones por AJAX.
         */
        async function fetchPublications() {
            try {
                // Se asume que '../Controlador/obtenerPublicacionesControlador.php' ahora devuelve un JSON.
                const response = await fetch('../Controlador/obtenerPublicacionesControlador.php'); 
                
                if (!response.ok) {
                    throw new Error('Error de red: ' + response.statusText);
                }

                const data = await response.json();
                
                // Asumo que el JSON de respuesta es un array de publicaciones o tiene una clave 'publicaciones' que contiene el array.
                renderPublications(data.publicaciones || data); 

            } catch (error) {
                console.error("Error al cargar las publicaciones:", error);
                topicsTableBody.innerHTML = '';
                topicTable.style.display = 'none';
                noDataMessage.textContent = 'Error al cargar los temas: ' + error.message;
                noDataMessage.style.display = 'block';
            }
        }

        // Lógica del buscador
        document.getElementById('searchInput').addEventListener('input', function() {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.topic-row').forEach(row => {
                // Asegura que row.cells existe antes de acceder a sus elementos
                if (row.cells.length > 1) {
                    const title = row.querySelector('.topic-link').textContent.toLowerCase();
                    const author = row.cells[1].textContent.toLowerCase();
                    
                    row.style.display = (title.includes(term) || author.includes(term)) ? 'table-row' : 'none';
                }
            });
        });

        //  Cargar las publicaciones al cargar la página
        document.addEventListener('DOMContentLoaded', fetchPublications);

        

        // Cuando el usuario hace clic en el botón, abre el modal
        btn.onclick = function() {
            modal.style.display = "block";
        }

        // Cuando el usuario hace clic en (x), cierra el modal
        span.onclick = function() {
            modal.style.display = "none";
        }

        // Cuando el usuario hace clic fuera del modal, también lo cierra
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display  = "none";
            }
        }
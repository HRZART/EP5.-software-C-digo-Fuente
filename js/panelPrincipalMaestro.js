       function renderCompactClassCard(clase) {
            
            const alumnos = clase.TotalEstudiantes !== undefined ? clase.TotalEstudiantes : (Math.floor(Math.random() * (50 - 20 + 1)) + 20); 

            return `
                <a href="../Vista/clase-detalle.php?id=${clase.Id}" class="class-item">
                    <h3>${clase.Nombre}</h3>
                    <p>Alumnos: ${alumnos}</p>
                    <p>Código: ${clase.Codigo_clase}</p>
                </a>
            `;
        }

        async function loadDashboardClasses() {
            const contenedor = document.getElementById('dashboardActiveClassesList');
            const totalAlumnosElement = document.getElementById('totalAlumnosValue'); 
            const activeClassesElement = document.getElementById('clasesActivasValue');

            try {
                const res = await fetch("../Controlador/listar_clases.php");
                
                if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
                
                const data = await res.json();
                
                contenedor.innerHTML = '';
                
                if (data.status === 'success') {
                    // 1. Actualizar el valor del total de alumnos
                    if (totalAlumnosElement) {
                        // El dato se devuelve en 'totalAlumnosMaestro' (ver listar_clases.php)
                        totalAlumnosElement.textContent = data.totalAlumnosMaestro !== undefined ? data.totalAlumnosMaestro : '- -';
                    }
                    
                    // 2. Actualizar el número de clases activas
                    const numClasesActivas = data.data ? data.data.length : 0;
                    if (activeClassesElement) {
                        activeClassesElement.textContent = numClasesActivas;
                    }

                    if (numClasesActivas > 0) {
                        const topThreeClasses = data.data.slice(0, 3); 
                        
                        topThreeClasses.forEach(clase => {
                            contenedor.innerHTML += renderCompactClassCard(clase);
                        });
                    } else {
                        contenedor.innerHTML = '<p style="text-align: center; color: var(--text-muted); opacity: 0.7;">No hay clases activas para mostrar.</p>';
                    }
                } else {
                    // Manejar error de base de datos
                    if (totalAlumnosElement) totalAlumnosElement.textContent = '...';
                    if (activeClassesElement) activeClassesElement.textContent = '...';
                    contenedor.innerHTML = `<p style="text-align: center; color: var(--danger-color);">Error al cargar: ${data.message}</p>`;
                }
            } catch (err) {
                console.error('Error al cargar clases en dashboard:', err);
                // Manejar error de conexión
                if (totalAlumnosElement) totalAlumnosElement.textContent = '- -';
                if (activeClassesElement) activeClassesElement.textContent = '- -';
                contenedor.innerHTML = `<p style="text-align: center; color: var(--danger-color);">Error de conexión: No se pudieron cargar las clases.</p>`;
            }
        }

        // ----------------------------------------------------------------------
        // LÓGICA PARA CARGAR RECOMENDACIONES DE IA (Restaurada)
        // ----------------------------------------------------------------------

        function getStarRating(score) {
            const fullStar = '★';
            const emptyStar = '☆';
            const scoreInt = parseInt(score) || 0;
            const fullStars = fullStar.repeat(scoreInt);
            const emptyStars = emptyStar.repeat(5 - scoreInt);
            return `${fullStars}${emptyStars} (${scoreInt}.0)`;
        }

        function renderAIRecommendationCard(rec) {
            const ratingHtml = getStarRating(rec.puntuacion);
            const description = rec.comentario_herramienta || 'Herramienta altamente valorada por la comunidad de maestros.';
            
            return `
                <div class="ai-rec-item">
                    <h4>${rec.herramienta}</h4>
                    <div class="rating">${ratingHtml}</div>
                    <p>${description}</p>
                    <a href="../Controlador/obtenerCatalogoController.php" class="rec-link">Ver detalles y reseñas</a>
                </div>
            `;
        }

        async function loadAIRecommendations() {
            const contenedor = document.getElementById('aiRecommendationsList');
            const endpoint = "../Controlador/obtenerListaRecomendaciones.php";

            // Inicializar con un mensaje de carga
            contenedor.innerHTML = '<p style="grid-column: 1 / -1; text-align: center; color: var(--text-muted);">Cargando recomendaciones de la comunidad...</p>';

            try {
                const res = await fetch(endpoint);
                
                if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
                
                const data = await res.json();
                
                contenedor.innerHTML = ''; // Limpiar para el contenido real
                
                if (data.status === 'OK' && data.recomendaciones && data.recomendaciones.length > 0) {
                    
                    data.recomendaciones.forEach(rec => {
                        contenedor.innerHTML += renderAIRecommendationCard(rec);
                    });
                    
                } else {
                    // Fallback: Mostrar IAs predeterminadas si no hay datos o error

                }
            } catch (err) {
                console.error('Error al cargar recomendaciones de IA:', err);
                // Error de conexión al endpoint
                contenedor.innerHTML = `<p style="grid-column: 1 / -1; text-align: center; color: var(--danger-color); opacity: 0.8;">Error de conexión: No se pudieron cargar las IAs destacadas.</p>`;
            }
        }
        
        // Llamada a las funciones
        loadDashboardClasses();
        loadAIRecommendations(); // Llamada restaurada al controlador real
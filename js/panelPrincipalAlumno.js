       // Lógica de carga de clases (Sin cambios importantes, solo estéticos)
        function renderCompactClassCard(clase) {
            const progreso = clase.Progreso_Temporal || 'Profesor: ' + clase.Maestro_Nombre; 

            return `
                <a href="clase-detalle-alumno.php?id=${clase.Id}" class="class-item">
                    <h3>${clase.Nombre}</h3>
                    <p>${progreso}</p>
                    <p>Código: ${clase.Codigo_clase}</p>
                </a>
            `;
        }

        async function loadDashboardClasses() {
            const contenedor = document.getElementById('dashboardActiveClassesList');
            
            try {
               
                const res = await fetch("../Controlador/listar_clases_alumno.php");
                
                if (!res.ok) throw new Error("HTTP error! status: " + res.status);
                
                const data = await res.json();
                
                contenedor.innerHTML = '';
                
                if (data.status === 'success' && data.data.length > 0) {
                  
                    const topThreeClasses = data.data.slice(0, 3); 
                    
                    topThreeClasses.forEach(clase => {
                        contenedor.innerHTML += renderCompactClassCard(clase);
                    });
                } else if (data.status === 'success' && data.data.length === 0) {
                    contenedor.innerHTML = '<p style="text-align: center; color: var(--text-muted); opacity: 0.7;">¡No estás inscrito en ninguna clase!</p>';
                } else {
                    
                    contenedor.innerHTML = `<p style="text-align: center; color: var(--accent-red);">Error: ${data.message || 'No se pudieron cargar las clases.'}</p>`;
                }
            } catch (err) {
                console.error('Error al cargar clases en dashboard:', err);
                contenedor.innerHTML = `<p style="text-align: center; color: var(--accent-red);">Error de conexión: No se pudieron cargar las clases.</p>`;
            }
        }
        


        function getStarRating(score) {
            const fullStar = '★';
            const emptyStar = '☆';
            // Asegura que la puntuación sea un número y se redondee
            const scoreInt = Math.round(parseFloat(score)) || 0;
            const fullStars = fullStar.repeat(scoreInt);
            const emptyStars = emptyStar.repeat(5 - scoreInt);
            // Muestra un decimal si el score es numérico, sino usa el 0.0 de fallback
            const scoreDisplay = parseFloat(score) ? parseFloat(score).toFixed(1) : '0.0';
            return `${fullStars}${emptyStars} (${scoreDisplay})`;
        }

        function renderAIRecommendationCard(rec) {
            const ratingHtml = getStarRating(rec.puntuacion);
            const description = rec.comentario_herramienta || rec.descripcion_corta || 'Herramienta útil para mejorar tu desempeño académico.';
            
            // Usar un nombre/título de herramienta más legible para el caso de no tenerlo
            const toolName = rec.herramienta || 'Herramienta de Estudio';

            return `
                <div class="ai-rec-item">
                    <h4>${toolName}</h4>
                    <div class="rating">${ratingHtml}</div>
                    <p>${description}</p>
                    <a href="../Controlador/obtenerCatalogoController.php" class="rec-link">Ver detalles y reseñas</a>
                </div>
            `;
        }

        async function loadAIRecommendations() {
            const contenedor = document.getElementById('aiRecommendationsList');
            
            const endpoint = "../Controlador/obtenerListaRecomendaciones.php"; 

            // Mostrar mensaje de carga
            contenedor.innerHTML = '<p style="grid-column: 1 / -1; text-align: center; color: var(--text-muted);">Cargando recomendaciones de la comunidad...</p>';

            try {
                const res = await fetch(endpoint);
                
                if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
                
                const data = await res.json();
                
                contenedor.innerHTML = ''; // Limpiar para el contenido real
                
                // Usar las recomendaciones si el status es OK y hay datos
                if (data.status === 'OK' && data.recomendaciones && data.recomendaciones.length > 0) {
                    
                    data.recomendaciones.slice(0, 3).forEach(rec => { // Mostrar solo las 3 primeras
                        contenedor.innerHTML += renderAIRecommendationCard(rec);
                    });
                    
                } else {

                }
            } catch (err) {
                console.error('Error al cargar recomendaciones de IA:', err);
                // Error de conexión al endpoint
                contenedor.innerHTML = `<p style="grid-column: 1 / -1; text-align: center; color: var(--accent-red); opacity: 0.8;">Error de conexión: No se pudieron cargar las IAs destacadas.</p>`;
            }
        }


        document.addEventListener('DOMContentLoaded', () => {
            loadDashboardClasses();
            loadAIRecommendations(); // Llamada a la nueva función
        });
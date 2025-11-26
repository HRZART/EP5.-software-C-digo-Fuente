        // Constantes predeterminadas para caso de fallback
        const DEFAULT_COLOR = '#4299e1'; 
        const DEFAULT_ICON = 'fa-robot'; 
        
        /**
         * Función para renderizar el HTML de una tarjeta de recomendación.
         * @param {Object} reco - Objeto con datos dinámicos del TopIaRecomendadas.
         */
        function renderRecommendationCard(reco) {
            
            // 1. DATOS DINÁMICOS DEL MODELO
            const tag = reco.Nombre_Categoria || 'IA General';
            const desc = reco.Descripcion || 'No hay descripción disponible. Consulta el catálogo para más detalles.';
            const url = reco.URL || '#';
            const logoUrl = reco.Logo_URL || '';
            const color = DEFAULT_COLOR; // Color genérico

         
            const iconContent = logoUrl.trim()
                ? `<img src="${logoUrl}" alt="Logo de ${reco.Nombre}">`
                : `<i class="fa-solid ${DEFAULT_ICON}"></i>`;

            // Asegura que el promedio sea un número y tiene un decimal fijo
            const rating = parseFloat(reco.promedio).toFixed(1);

            // Generar las estrellas 
            let starsHtml = '';
            const fullStars = Math.floor(rating);
            const hasHalfStar = (rating - fullStars) >= 0.25 && (rating - fullStars) < 0.75; 
            const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);

            for (let i = 0; i < fullStars; i++) { starsHtml += '<i class="fa-solid fa-star"></i>'; }
            if (hasHalfStar) { starsHtml += '<i class="fa-solid fa-star-half-stroke"></i>'; }
            for (let i = 0; i < emptyStars; i++) { starsHtml += '<i class="fa-regular fa-star"></i>'; }
            
            return `
                <div class="recommendation-card" data-tag="${tag.toLowerCase()}">
                    <div class="card-header">
                        <div class="card-icon" style="color: ${color}; border: 2px solid ${color}; box-shadow: 0 0 15px ${color};">
                            ${iconContent} </div>
                        <div class="card-title-group">
                            <h3>${reco.Nombre}</h3>
                            <div class="card-rating">
                                <span class="stars" style="color: gold;">${starsHtml}</span>
                                <span class="score">(${rating})</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p>${desc}</p> </div>
                    <div class="card-footer">
                        <span class="tag" style="background-color: ${color}; color: var(--bg-secondary);">${tag}</span> <a href="${url}" target="_blank" class="btn-go" data-id="${reco.Herramienta_Id}">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Abrir Herramienta
                        </a>
                    </div>
                </div>
            `;
        }
        
        /**
         * Función principal para cargar las recomendaciones.
         */
        async function loadRecommendations() {
            const grid = document.getElementById('recommendationGrid');
            grid.innerHTML = '<div class="loader"></div>'; // Mostrar loader
            
            try {
        
                const response = await fetch('../Controlador/RecomendacionesIA.php?limite=20');
                const result = await response.json();
                
                grid.innerHTML = ''; // Limpiar loader
                
                if (result.status === 'success' && Array.isArray(result.data) && result.data.length > 0) {
                    result.data.forEach(reco => {
                        // Convertir a números
                        reco.promedio = parseFloat(reco.promedio);
                        reco.total_resenas = parseInt(reco.total_resenas);
                        
                        grid.innerHTML += renderRecommendationCard(reco);
                    });
                } else {
                    const message = result.message || "No se encontraron recomendaciones de IA o hay un error en el servidor.";
                    grid.innerHTML = `<p style="color: var(--text-muted); text-align: center;">${message}</p>`;
                }
                
            } catch (error) {
                console.error("Error al cargar las recomendaciones:", error);
                grid.innerHTML = '<p style="color: var(--accent-red); text-align: center;">Error al conectar con el servidor para obtener las recomendaciones.</p>';
            }
        }
        
        // Ejecutar al cargar el DOM
        document.addEventListener('DOMContentLoaded', () => {
            loadRecommendations();

            // Lógica de filtrado
            document.getElementById('searchInput').addEventListener('input', function() {
                const filtro = this.value.toLowerCase();
                document.querySelectorAll('.recommendation-card').forEach(card => {
                    const titleElement = card.querySelector('h3');
                    const nombre = titleElement ? titleElement.textContent.toLowerCase() : '';
                    const tag = card.getAttribute('data-tag'); 
                    
                    card.style.display = (nombre.includes(filtro) || tag.includes(filtro)) ? 'grid' : 'none';
                });
            });
        });
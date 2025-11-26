document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('reviewModal');
    const closeBtn = modal.querySelector('.close-button');
    const reviewButtons = document.querySelectorAll('.review-button');
    const modalRatingStars = document.getElementById('modal-rating-stars');
    const submitReviewBtn = document.getElementById('submitReview');
    const reviewComment = document.getElementById('reviewComment');
    const reviewsList = document.getElementById('reviewsList');
    const noReviewsMessage = document.getElementById('noReviewsMessage');
    const modalToolName = document.getElementById('modalToolName');
    const totalReviewsCount = document.getElementById('totalReviewsCount');
    const reviewMessage = document.getElementById('reviewMessage');

    const CONTROLLER_URL = '../Controlador/obtenerCalificaciones.php';
    let selectedToolId = null;
    let selectedRating = 0;
    let userHasReviewed = false;
    let userReviewData = null;

// Acceder a las variables definidas en el HTML
    const currentUserId = window.AppConfig.userId; 
    const currentUserRole = window.AppConfig.userRole; 

    // ... el resto de tu código JS

    const setStars = (rating) => {
        selectedRating = rating;
        modalRatingStars.querySelectorAll('.star').forEach(star => {
            const v = parseInt(star.dataset.value);
            star.classList.toggle('filled', v <= rating);
        });
    };

    const updateCardRating = (toolId, promedio, total) => {
        const card = document.querySelector(`.card[data-tool-id="${toolId}"]`);
        if (card) {
            const starRatingSpan = card.querySelector('.star-rating');
            const averageTextSpan = card.querySelector('.average-text');
            const totalReviewsDiv = card.querySelector('.total-reviews');
            
            const avg = parseFloat(promedio) || 0.0;
            
            // Corrige la actualización de la visualización del promedio en la tarjeta
            starRatingSpan.style.setProperty('--rating', avg.toFixed(1)); 
            averageTextSpan.innerHTML = `**${avg.toFixed(1)}** de 5`;
            totalReviewsDiv.textContent = `(${total} valoraciones)`;
        }
    };

    const loadReviews = async (toolId) => {
        reviewsList.innerHTML = '';
        noReviewsMessage.style.display = 'none';
        totalReviewsCount.textContent = '...';
        userHasReviewed = false;
        userReviewData = null;
        setStars(0); 
        reviewComment.value = '';
        submitReviewBtn.textContent = "Enviar Reseña"; 

        if (!toolId || toolId === '0' || toolId === 'null' || toolId === '') { 
            reviewsList.innerHTML = `<p style="color:var(--accent-red);">⚠️ **Error de ID:** La herramienta no tiene un ID válido asociado (${toolId}).</p>`;
            totalReviewsCount.textContent = '0';
            return;
        }

        try {
            const response = await fetch(`${CONTROLLER_URL}?accion=obtener&herramienta_id=${toolId}`);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const result = await response.json();

            if (result.error) {
                reviewsList.innerHTML = `<p style="color:var(--accent-red);">Error: ${result.error}</p>`;
                return;
            }

            updateCardRating(toolId, result.promedio, result.total);
            
            const resenas = result.resenas || [];
            totalReviewsCount.textContent = resenas.length;

            if (resenas.length === 0) {
                reviewsList.appendChild(noReviewsMessage);
                noReviewsMessage.style.display = 'block';
                return;
            }

            resenas.forEach(review => {
                const isCurrentUserReview = (currentUserRole === 'alumno' && review.Alumno_Id == currentUserId) || 
                                             (currentUserRole === 'maestro' && review.Maestro_Id == currentUserId);

                if (isCurrentUserReview) {
                    userHasReviewed = true;
                    userReviewData = review;
                    setStars(parseInt(review.Puntuacion));
                    reviewComment.value = review.Comentario || '';
                    submitReviewBtn.textContent = "Editar Reseña";
                }

                const reviewDiv = document.createElement('div');
                reviewDiv.className = 'review-item';
                if (isCurrentUserReview) {
                    reviewDiv.style.borderLeft = '4px solid var(--accent-green)';
                    reviewDiv.style.paddingLeft = '15px';
                }

                const userName = isCurrentUserReview
                    ? `Tú (ID ${currentUserId})`
                    : (review.Alumno_Id 
                        ? `Alumno ID ${review.Alumno_Id}`
                        : (review.Maestro_Id ? `Maestro ID ${review.Maestro_Id}` : 'Usuario Anónimo'));
                        
                // USO CORREGIDO DE LA CLASE star-rating para las reseñas individuales
                const starsHtml = `<span class="star-rating" style="--rating: ${review.Puntuacion};"></span>`;
                
                reviewDiv.innerHTML = `
                    <div class="review-header">
                        <span class="review-user">${userName}</span>
                        <span class="review-date">${review.Fecha_puntuacion?.substring(0, 10) || ''}</span>
                    </div>
                    <div class="rating-display">${starsHtml}</div>
                    ${review.Comentario ? `<p class="review-comment"><strong>Comentario:</strong> ${review.Comentario}</p>` : ''}
                `;
                reviewsList.appendChild(reviewDiv);
            });
        } catch (error) {
            reviewsList.innerHTML = `<p style="color: var(--accent-red);">⚠️ No se pudieron cargar las reseñas. (${error.message})</p>`;
        }
    };

    submitReviewBtn.addEventListener('click', async () => {
        if (selectedRating === 0) {
            alert("Por favor, selecciona una puntuación antes de enviar.");
            return;
        }
        
        if (!selectedToolId || selectedToolId === '0' || selectedToolId === 'null' || selectedToolId === '') {
             alert("Error interno de ID: La herramienta seleccionada no tiene un ID válido.");
             return;
        }

        reviewMessage.textContent = userHasReviewed ? "Actualizando..." : "Enviando...";
        reviewMessage.style.display = 'block';
        reviewMessage.style.color = 'var(--accent-blue)';
        submitReviewBtn.disabled = true;

        try {
            const formData = new FormData();
            formData.append('accion', 'guardar');
            formData.append('herramienta_id', selectedToolId);
            formData.append('usuario_id', currentUserId); 
            formData.append('rol', currentUserRole); 
            formData.append('puntuacion', selectedRating);
            formData.append('comentario', reviewComment.value.trim());
            
            const response = await fetch(CONTROLLER_URL, {
                method: 'POST',
                body: formData
            });
            
            if (!response.ok) {
                let errorResult = {};
                try { errorResult = await response.json(); } catch(e) { throw new Error(`Error HTTP: ${response.status} (Respuesta no JSON)`); }
                throw new Error(errorResult.error || `Error HTTP: ${response.status}`);
            }

            const result = await response.json();

            if (result.status === "success") {
                reviewMessage.textContent = " " + result.message;
                reviewMessage.style.color = 'var(--accent-green)';
                
                await loadReviews(selectedToolId); 
                
            } else {
                reviewMessage.textContent = ` Error: ${result.error || result.message || 'Fallo al guardar/actualizar.'}`;
                reviewMessage.style.color = 'var(--accent-red)';
            }
        } catch (error) {
            reviewMessage.textContent = `Error: ${error.message}`;
            reviewMessage.style.color = 'var(--accent-red)';
        } finally {
            submitReviewBtn.disabled = false;
            setTimeout(() => reviewMessage.style.display = 'none', 5000); 
        }
    });

    const openModal = (toolId, toolName) => {
        selectedToolId = toolId;
        modalToolName.textContent = toolName;
        reviewMessage.style.display = 'none';
        submitReviewBtn.disabled = false;
        loadReviews(toolId);
        modal.style.display = 'block';
    };

    const closeModal = () => {
        modal.style.display = 'none';
        selectedToolId = null;
        userHasReviewed = false;
        userReviewData = null;
    };

    reviewButtons.forEach(button => {
        button.addEventListener('click', () => {
            const card = button.closest('.card');
            const toolId = card.dataset.toolId; 
            const toolName = card.querySelector('.card-nombre').textContent;
            openModal(toolId, toolName);
        });
    });

    closeBtn.addEventListener('click', closeModal);
    window.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

    modalRatingStars.addEventListener('mouseover', (e) => {
        if (e.target.classList.contains('star')) {
            const ratingValue = parseInt(e.target.dataset.value);
            modalRatingStars.querySelectorAll('.star').forEach(star => {
                const v = parseInt(star.dataset.value);
                star.classList.toggle('filled', v <= ratingValue);
            });
        }
    });
    modalRatingStars.addEventListener('mouseout', () => setStars(selectedRating));
    
    modalRatingStars.addEventListener('click', (e) => {
        if (e.target.classList.contains('star')) setStars(parseInt(e.target.dataset.value));
    });
});
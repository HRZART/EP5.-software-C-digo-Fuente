        document.getElementById('searchInput').addEventListener('input', function() {
            // Lógica de filtrado:
            const filtro = this.value.toLowerCase();
            document.querySelectorAll('.categoria-card').forEach(card => {
                const nombre = card.querySelector('.categoria-nombre').textContent.toLowerCase();
                // Usa un display flex/none para filtrar en lugar de modificar la animación
                card.style.display = nombre.includes(filtro) ? 'flex' : 'none';
            });
            
        });
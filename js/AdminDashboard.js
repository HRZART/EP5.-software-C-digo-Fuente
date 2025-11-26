 const API_URL_DASHBOARD = '../Controlador/procesaDashboard.php'; 
        const totalCategoriasValue = document.getElementById('totalCategoriasValue');
        const totalHerramientasValue = document.getElementById('totalHerramientasValue');
        const ultimasCategoriasBody = document.getElementById('ultimasCategoriasBody');
        const totalUsuariosValue = document.getElementById('totalUsuariosValue');
        const registrosNuevosValue = document.getElementById('registrosNuevosValue');
        
        if (totalUsuariosValue) totalUsuariosValue.textContent = '...';
        if (registrosNuevosValue) registrosNuevosValue.textContent = '...';

        function renderLatestCategories(categories) {
            ultimasCategoriasBody.innerHTML = ''; 

            if (categories.length === 0) {
                ultimasCategoriasBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">No hay categorías registradas.</td></tr>';
                return;
            }

            categories.forEach(cat => {
                const date = cat.Fecha_adicion ? new Date(cat.Fecha_adicion).toLocaleDateString() : 'N/A';
                const row = ultimasCategoriasBody.insertRow();
                row.innerHTML = `
                    <td>${cat.Id}</td>
                    <td>${cat.Nombre}</td>
                    <td>${date}</td>
                    <td>${cat.Creado_por || 'Sistema'}</td>
                    <td>
                        <a href="AdminCategorias.html?edit=${cat.Id}" class="action-btn" style="text-decoration: none; display: inline-block; background: var(--accent-blue); color: var(--text-light); padding: 5px 10px; border-radius: 5px;">
                            Ver
                        </a>
                    </td>
                `;
            });
        }
        async function loadDashboardData() {
            try {
                const response = await fetch(API_URL_DASHBOARD); 
                
                if(!response.ok) {
                    const errorText = await response.text();
                    throw new Error(`Error HTTP ${response.status}. Detalle: ${errorText.substring(0, 50)}...`);
                }
                const result = await response.json();
                
                if(result.success){
                    totalCategoriasValue.textContent = result.totalCategorias.toLocaleString('es-MX');
                    totalHerramientasValue.textContent = result.totalHerramientas.toLocaleString('es-MX');
                    renderLatestCategories(result.ultimasCategorias);
                    if (result.totalUsuarios !== undefined) totalUsuariosValue.textContent = result.totalUsuarios.toLocaleString('es-MX');
                    if (result.registrosNuevos !== undefined) registrosNuevosValue.textContent = result.registrosNuevos.toLocaleString('es-MX');
                } else {
                    totalCategoriasValue.textContent = 'Err';
                    totalHerramientasValue.textContent = 'Err';
                    if (totalUsuariosValue) totalUsuariosValue.textContent = 'Err';
                    if (registrosNuevosValue) registrosNuevosValue.textContent = 'Err';
                    ultimasCategoriasBody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--accent-red);">Error: ${result.message}</td></tr>`;
                }
            } catch(e){
                console.error("Error al cargar datos del dashboard:", e.message);
                
                totalCategoriasValue.textContent = 'Err';
                totalHerramientasValue.textContent = 'Err';
                if (totalUsuariosValue) totalUsuariosValue.textContent = 'Err';
                if (registrosNuevosValue) registrosNuevosValue.textContent = 'Err';
                
                ultimasCategoriasBody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--accent-red);">Conexión fallida. (${e.message})</td></tr>`;
            }
        }
        document.addEventListener('DOMContentLoaded', () => {
            loadDashboardData();
        });
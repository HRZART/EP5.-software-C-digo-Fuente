// Endpoints (controladores PHP que devuelven JSON)
        const URL_PUBLICACIONES = '../Controlador/obtenerPublicacionesControlador.php';
        const URL_USUARIOS = '../Controlador/totalUsuarios.php';
       const URL_CALIFICACION = '../Controlador/obtenerCalificaciones.php';
        const preview = document.getElementById('reportPreview');

        // URL base para la descarga del PDF
        const URL_DESCARGA_PDF = '../Controlador/descargarReportesPdf.php';


        const generateColors = (num) => {
            const colors = ['#4299e1', '#38b2ac', '#ecc94b', '#e53e3e', '#805ad5', '#00e0ff', '#ffc470'];
            let result = [];
            for (let i = 0; i < num; i++) result.push(colors[i % colors.length]);
            return result;
        };

        function renderChartKeyHTML(labels, data, colors) {
            const total = data.reduce((s,v) => s + v, 0);
            let keyHtml = '<ul style="list-style: none; padding: 0; margin-top: 15px;">';
            labels.forEach((label, index) => {
                const percentage = total === 0 ? 0 : ((data[index] / total) * 100).toFixed(1);
                const color = colors[index];
                keyHtml += `
                    <li style="display: flex; align-items: center; margin-bottom: 8px;">
                        <span style="display: inline-block; width: 12px; height: 12px; margin-right: 10px; background-color: ${color}; border-radius: 3px; border: 1px solid rgba(255,255,255,0.2);"></span>
                        <span style="color: var(--text-light); font-weight: 500;">${label}</span>
                        <span style="margin-left: auto; color: var(--accent-yellow); font-weight: 700;">(${percentage}%)</span>
                    </li>
                `;
            });
            keyHtml += '</ul>';
            return keyHtml;
        }

        function renderTopIARankingHTML(rankingData) {
            let itemsHtml = '';
            rankingData.forEach((ia, index) => {
                const rankColor = index === 0 ? 'var(--accent-yellow)' : (index === 1 ? 'var(--text-light)' : (index === 2 ? 'var(--accent-highlight)' : 'var(--text-muted)'));
                const nombre = ia.Nombre || ia.nombre || 'N/A';
                const promedio = parseFloat(ia.promedio || ia.promedio_general || 0).toFixed(1);
                const totalResenas = parseInt(ia.total_resenas || ia.resenas || ia.resenas_count || 0);

                itemsHtml += `
                    <div class="ranking-item" style="border-left-color: ${rankColor};">
                        <div class="ranking-number" style="color: ${rankColor};">${index + 1}</div>
                        <div class="ranking-details">
                            <h4>${nombre}</h4>
                            <p>Puntuación: ${promedio}★ | Reseñas: ${totalResenas.toLocaleString('es-MX')}</p>
                        </div>
                        <div class="ranking-stats">
                            <div class="stat-value">${promedio} ★</div>
                            <div class="stat-label">Promedio</div>
                        </div>
                    </div>
                `;
            });
            return itemsHtml;
        }

        function renderBarChart(alumnos, maestros, admins) {
            const total = alumnos + maestros + admins;
            if (total === 0) {
                 return `<p style="text-align: center; color: var(--accent-red);">No hay usuarios registrados para generar el gráfico.</p>`;
            }
            const percA = ((alumnos / total) * 100).toFixed(1);
            const percM = ((maestros / total) * 100).toFixed(1);
            const percAd = ((admins / total) * 100).toFixed(1);

            return `
                <div class="bar-chart-container">
                    <h4 style="color: var(--accent-green); margin-bottom: 15px;">Distribución de Usuarios por Rol (${total.toLocaleString('es-MX')} Total)</h4>

                    <div class="chart-bar-item">
                        <span class="bar-label">Alumnos (${alumnos.toLocaleString('es-MX')})</span>
                        <div class="bar-wrap"><div class="bar" data-role="alumno" style="width: ${percA}%;">${percA}%</div></div>
                    </div>

                    <div class="chart-bar-item">
                        <span class="bar-label">Maestros (${maestros.toLocaleString('es-MX')})</span>
                        <div class="bar-wrap"><div class="bar" data-role="maestro" style="width: ${percM}%;">${percM}%</div></div>
                    </div>

                    <div class="chart-bar-item">
                        <span class="bar-label">Administradores (${admins.toLocaleString('es-MX')})</span>
                        <div class="bar-wrap"><div class="bar" data-role="admin" style="width: ${percAd}%;">${percAd}%</div></div>
                    </div>
                </div>
            `;
        }

        function renderReportTableHTML(reportData) {
            let tableHtml = `<table style="width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.9em;">
                <thead style="background: var(--accent-yellow); color: var(--bg-primary);">
                    <tr>
                        <th style="padding: 10px; text-align: left;">#</th>
                        <th style="padding: 10px; text-align: left;">Publicación</th>
                        <th style="padding: 10px; text-align: left;">Autor</th>
                        <th style="padding: 10px; text-align: center;">Visitas</th>
                        <th style="padding: 10px; text-align: center;">Respuestas</th>
                    </tr>
                </thead>
                <tbody>`;
            
            reportData.forEach((item, index) => {
                const titulo = item.Titulo ?? item.titulo ?? item['Titulo'] ?? 'Título Desconocido';
                const autor = item.Autor_Nombre ?? item.autor_nombre ?? item['Autor_Nombre'] ?? 'Desconocido';
                const vistas = parseInt(item.Vistas ?? item.vistas ?? item['Vistas'] ?? 0).toLocaleString('es-MX');
                const respuestas = parseInt(item.Respuestas ?? item.respuestas ?? item['Respuestas'] ?? 0).toLocaleString('es-MX');
                
                tableHtml += `
                    <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05); background: var(--bg-primary);">
                        <td style="padding: 10px;">${index + 1}</td>
                        <td style="padding: 10px; color: var(--accent-highlight);">${titulo}</td>
                        <td style="padding: 10px;">${autor}</td>
                        <td style="padding: 10px; text-align: center; font-weight: bold; color: var(--accent-blue);">${vistas}</td>
                        <td style="padding: 10px; text-align: center; color: var(--accent-green);">${respuestas}</td>
                    </tr>
                `;
            });

            tableHtml += `</tbody></table>`;
            return tableHtml;
        }

        function renderPublicacionesChart(chartElementId, labels, data, colors) {
            // Destruye chart previo si existe
            const el = document.getElementById(chartElementId);
            if (!el) return;
            const existing = Chart.getChart(el);
            if (existing) existing.destroy();

            new Chart(el, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Visitas',
                        data: data,
                        backgroundColor: colors,
                        borderColor: 'var(--bg-secondary)',
                        borderWidth: 2,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        title: {
                            display: true,
                            text: 'Distribución de Visitas (Top ' + data.length + ')',
                            color: 'var(--accent-green)'
                        }
                    }
                }
            });
        }


        // Top 3 IAs (usa tu lógica actual de Top 3)
        async function loadTopIAs() {
            preview.style.justifyContent = 'flex-start';
            preview.style.alignItems = 'flex-start';
            preview.innerHTML = `<div style="text-align: center; color: var(--accent-yellow); padding: 50px;">Cargando Top 3... <i class="fa-solid fa-spinner fa-spin"></i></div>`;

            // 💡 Define la URL para la descarga
            const pdfUrl = `${URL_DESCARGA_PDF}?reporte=top-ias`;

            try {
                // Llamada al controlador que devuelve JSON (tiene que devolver top 3 o data)
                const res = await fetch(URL_CALIFICACION + '?accion=obtener_top_ias&limite=3');
                const data = await res.json();

                // Manejo flexible: buscar array en data.data, data.top, data.reporte, o data (directo)
                let topData = data.data || data.reporte || data.top || data.reporteMasVistas || data;
                // Si viene enveloped: data.status + data.data
                if (data.status && data.data) topData = data.data;

                // Asegurarse que sea array
                if (!Array.isArray(topData)) {
                    // intentar con otras keys
                    if (Array.isArray(data.reporteMasVistas)) topData = data.reporteMasVistas;
                    else topData = [];
                }

                if (topData.length === 0) {
                    preview.innerHTML = `<p style="text-align:center;color:var(--accent-red);">No se encontraron datos para Top 3.</p>`;
                    return;
                }

                // Mantener exactamente tu estructura de salida (ranking HTML)
                const rankingHtml = renderTopIARankingHTML(topData);

                const content = `
                    <div class="report-content">
                        <h3 style="color: var(--accent-yellow); margin-top: 0;">REPORTE: TOP HERRAMIENTAS IA (Popularidad)</h3>
                        <p style="color: var(--accent-green); font-weight: bold;">[Periodo: Último Año | PDF Generado: ${new Date().toLocaleDateString('es-MX')}]</p>
                        <hr style="border-color: rgba(255,255,255,0.1);">

                        ${rankingHtml}

                        <p style="margin-top: 25px;"><strong>Conclusión:</strong> El Top 3 de herramientas se basa en la puntuación promedio, priorizando aquellas con mayor número de reseñas en caso de empate.</p>
                        <a href="${pdfUrl}" target="_blank" style="background: var(--accent-red); color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 15px;"><i class="fa-solid fa-download"></i> Descargar PDF</a>
                    </div>
                `;

                preview.innerHTML = content;

            } catch (err) {
                console.error('Error al cargar Top IAs:', err);
                preview.innerHTML = `<p style="text-align:center;color:var(--accent-red);">Error al conectar con el servidor para Top 3 IAs.</p>`;
            }
        }

        // Publicaciones más vistas (usa datos devueltos por el controlador)
        async function loadPublicaciones() {
            preview.style.justifyContent = 'flex-start';
            preview.style.alignItems = 'flex-start';
            preview.innerHTML = `<div style="text-align: center; color: var(--accent-yellow); padding: 50px;">Cargando Publicaciones... <i class="fa-solid fa-spinner fa-spin"></i></div>`;

            // 💡 Define la URL para la descarga
            const pdfUrl = `${URL_DESCARGA_PDF}?reporte=reviews`;

            try {
                const res = await fetch(URL_PUBLICACIONES);
                const data = await res.json();

                // Estructuras posibles: { status, reporteMasVistas } o { status, data: { reporteMasVistas } } o { reporteMasVistas: [...] } o data.reporteMasVistas
                let publicaciones = data.reporteMasVistas || data.reporte || data.data?.reporteMasVistas || data.data || data;
                if (data.status && data.reporteMasVistas) publicaciones = data.reporteMasVistas;
                if (!Array.isArray(publicaciones)) {
                    // intentar otras keys
                    publicaciones = Array.isArray(data.reporteMasVistas) ? data.reporteMasVistas : (Array.isArray(data.data) ? data.data : []);
                }

                if (!Array.isArray(publicaciones) || publicaciones.length === 0) {
                    preview.innerHTML = `<p style="text-align:center;color:var(--accent-red);">No hay publicaciones para generar el reporte de vistas.</p>`;
                    return;
                }

                const labels = publicaciones.map(p => p.Titulo ?? p.titulo ?? 'Sin título');
                const vistas = publicaciones.map(p => parseInt(p.Vistas ?? p.vistas ?? 0));
                const colors = generateColors(vistas.length);

                const topPost = publicaciones[0] || {};
                const topPostTitle = topPost.Titulo ?? topPost.titulo ?? 'N/A';
                const topPostViews = parseInt(topPost.Vistas ?? topPost.vistas ?? 0).toLocaleString('es-MX');

                const tableHtml = renderReportTableHTML(publicaciones);
                const chartKeyHtml = renderChartKeyHTML(labels, vistas, colors);

                const content = `
                    <div class="report-content" style="padding-right: 15px;">
                        <h3 style="color: var(--accent-yellow); margin-top: 0;">REPORTE: PUBLICACIONES MÁS VISTAS (TOP ${vistas.length})</h3>
                        <p style="color: var(--accent-green); font-weight: bold;">[PDF Generado: ${new Date().toLocaleDateString('es-MX')}]</p>
                        <hr style="border-color: rgba(255,255,255,0.1);">

                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 300px; max-height: 350px;">
                                <canvas id="pieChartVisitasReport"></canvas>
                            </div>
                            <div style="flex: 1; min-width: 300px;">
                                <h4 style="color: var(--accent-highlight); border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 5px;">Resumen Estadístico</h4>
                                <p><strong>Publicaciones en Reporte:</strong> <span style="font-size: 1.1em; color: var(--accent-yellow);">${vistas.length}</span></p>
                                <p><strong>Visitas Totales:</strong> <span style="font-size: 1.5em; color: var(--accent-yellow);">${vistas.reduce((s,v)=>s+v,0).toLocaleString('es-MX')}</span></p>
                                <p><strong>Publicación más vista:</strong> 
                                    <span style="font-size: 1.1em; color: var(--accent-green); display: block; margin-top: 5px;">${topPostTitle} (${topPostViews} vistas)</span>
                                </p>
                                
                                <h4 style="color: var(--accent-highlight); border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 5px; margin-top: 20px;">Clave del Gráfico</h4>
                                ${chartKeyHtml} 

                                <p style="margin-top: 15px;"><strong>Conclusión:</strong> Reporte generado con datos actuales del modelo.</p>
                            </div>
                        </div>
                        
                        <h4 style="color: var(--accent-highlight); margin-top: 30px;">Detalle de Publicaciones</h4>
                        ${tableHtml}

                        <a href="${pdfUrl}" target="_blank" style="background: var(--accent-red); color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 25px;"><i class="fa-solid fa-download"></i> Descargar PDF</a>
                    </div>
                `;

                preview.innerHTML = content;

                // Renderizar gráfico después de insertar el canvas
                renderPublicacionesChart('pieChartVisitasReport', labels, vistas, colors);

            } catch (err) {
                console.error('Error al cargar publicaciones:', err);
                preview.innerHTML = `<p style="text-align:center;color:var(--accent-red);">Error al conectar con el servidor para publicaciones.</p>`;
            }
        }

        // Usuarios: obtiene totales desde el controlador JSON
        async function loadUsuarios() {
            preview.style.justifyContent = 'flex-start';
            preview.style.alignItems = 'flex-start';
            preview.innerHTML = `<div style="text-align: center; color: var(--accent-yellow); padding: 50px;">Cargando Usuarios... <i class="fa-solid fa-spinner fa-spin"></i></div>`;

            //  Define la URL para la descarga
            const pdfUrl = `${URL_DESCARGA_PDF}?reporte=users`;

            try {
                const res = await fetch(URL_USUARIOS);
                const data = await res.json();

                // Formatos posibles: { status, alumnos, maestros, administradores, total }
                // o { status, data: { alumnos, maestros, administradores } } 
                let alumnos = data.alumnos ?? data.data?.alumnos ?? 0;
                let maestros = data.maestros ?? data.data?.maestros ?? 0;
                let administradores = data.administradores ?? data.data?.administradores ?? data.admins ?? data.data?.admins ?? 0;
                const total = data.total ?? (alumnos + maestros + administradores);

                // Forzar a número
                alumnos = parseInt(alumnos) || 0;
                maestros = parseInt(maestros) || 0;
                administradores = parseInt(administradores) || 0;

                const content = `
                    <div class="report-content">
                        <h3 style="color: var(--accent-yellow); margin-top: 0;">REPORTE: ESTADÍSTICAS GLOBALES DE USUARIOS</h3>
                        <p style="color: var(--accent-green); font-weight: bold;">[PDF Generado: ${new Date().toLocaleDateString('es-MX')}]</p>
                        <hr style="border-color: rgba(255,255,255,0.1);">

                        ${renderBarChart(alumnos, maestros, administradores)}

                        <p style="margin-top: 25px;"><strong>Total Global:</strong> <span style="font-size: 1.5em; color: var(--accent-yellow);">${(total || (alumnos+maestros+administradores)).toLocaleString('es-MX')}</span></p>
                        <p><strong>Total de Alumnos:</strong> <span style="font-size: 1.2em; color: var(--accent-blue);">${alumnos.toLocaleString('es-MX')}</span></p>
                        <p><strong>Total de Maestros Registrados:</strong> <span style="font-size: 1.2em; color: var(--accent-green);">${maestros.toLocaleString('es-MX')}</span></p>
                        <p><strong>Total de Administradores:</strong> <span style="font-size: 1.2em; color: var(--accent-red);">${administradores.toLocaleString('es-MX')}</span></p>
                        <p><strong>Conclusión:</strong> La base de usuarios está fuertemente dominada por el segmento de alumnos, lo cual es normal para una plataforma educativa.</p>
                        <a href="${pdfUrl}" target="_blank" style="background: var(--accent-red); color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 15px;"><i class="fa-solid fa-download"></i> Descargar PDF</a>
                    </div>
                `;

                preview.innerHTML = content;

            } catch (err) {
                console.error('Error al cargar usuarios:', err);
                preview.innerHTML = `<p style="text-align:center;color:var(--accent-red);">Error al conectar con el servidor para usuarios.</p>`;
            }
        }


        document.querySelectorAll('.report-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('.report-link').forEach(l => l.classList.remove('active-report'));
                e.currentTarget.classList.add('active-report');

                const tipo = e.currentTarget.getAttribute('data-report');
                if (tipo === 'top-ias') loadTopIAs();
                else if (tipo === 'reviews') loadPublicaciones();
                else if (tipo === 'users') loadUsuarios();
            });
        });

        // Estado inicial de la vista
        document.addEventListener('DOMContentLoaded', () => {
            preview.style.justifyContent = 'center';
            preview.style.alignItems = 'center';
        });
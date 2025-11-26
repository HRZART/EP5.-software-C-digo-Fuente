            
            const classStyles = {
                'matemáticas': { icon: 'fa-calculator', style: 'math' },
                'tecnología': { icon: 'fa-laptop-code', style: 'tech' },
                'historia': { icon: 'fa-book-open', style: 'history' },
                'ciencia': { icon: 'fa-flask', style: 'science' },
                'programación': { icon: 'fa-terminal', style: 'tech' },
                'default': { icon: 'fa-chalkboard-teacher', style: 'math' }
            };

            
            const btnUnirse = document.getElementById('show-join-form');
            const formUnirse = document.getElementById('join-class-form');
            btnUnirse.addEventListener('click', function(e) {
                e.preventDefault();
                const isFormVisible = formUnirse.style.display === 'block';
                if (isFormVisible) {
                    formUnirse.style.animation = 'fadeOut 0.5s ease-out';
                    setTimeout(() => { formUnirse.style.display = 'none'; }, 500);
                } else {
                    formUnirse.style.display = 'block';
                    formUnirse.style.animation = 'fadeIn 0.5s ease-out';
                }
            });

            
            async function cargarClasesInscritas() {
                try {
                    
                    const res = await fetch(`../Controlador/listar_clases_alumno.php?alumno_id=<?php echo $alumno_id; ?>`);
                    const data = await res.json();
                    const contenedor = document.getElementById('listaClasesInscritas');
                    contenedor.innerHTML = '';
                    
                    if (data.status === 'success' && data.data.length > 0) {
                        data.data.forEach(clase => {
                            const lowerName = clase.Nombre.toLowerCase();
                            let style = 'math';
                            let icon = 'fa-chalkboard-teacher';

                            for (const keyword in classStyles) {
                                if (lowerName.includes(keyword)) {
                                    style = classStyles[keyword].style;
                                    icon = classStyles[keyword].icon;
                                    break;
                                }
                            }

                            contenedor.innerHTML += `
                                <div class="class-card ${style}">
                                    <i class="fa-solid ${icon} icon-bg"></i>
                                    <h3>${clase.Nombre}</h3>
                                    <div class="class-details">
                                        <p><i class="fa-solid fa-graduation-cap"></i> Código: <span>${clase.Codigo_clase}</span></p>
                                        
                                        <p><i class="fa-solid fa-user-tie"></i> Maestro: <span>${clase.Maestro_Nombre || 'N/A'}</span></p>
                                        <p><i class="fa-solid fa-info-circle"></i> ${clase.Descripcion || 'Sin descripción'}</p>
                                    </div>
                                    <div class="card-actions">
                                        <a href="clase-detalle-alumno.php?id=${clase.Id}" class="btn btn-view">Ver Contenido</a>
                                        </div>
                                </div>
                            `;
                        });
                    } else {
                        contenedor.innerHTML = '<p style="color: var(--text-muted); text-align: center; margin-top: 30px;">Aún no estás inscrito en ninguna clase. ¡Usa el botón "Unirse a Clase" para comenzar! 🚀</p>';
                    }
                } catch (err) {
                    console.error("Error cargando clases:", err);
                    document.getElementById('listaClasesInscritas').innerHTML = `<p style="color: var(--accent-red); text-align: center;">Hubo un error al cargar tus clases.</p>`;
                }
            }

    
            document.getElementById('formUnirseClase').addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const codigo = formData.get('codigo_clase');

                if (!codigo) {
                    alert('Por favor, introduce un código de clase válido.');
                    return;
                }

                try {
                  
                    const res = await fetch('../Controlador/unirse_clase.php', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await res.json();
                    alert(data.message);
                    
                    if(data.status === 'success') {
                        this.reset();
                        formUnirse.style.display = 'none';
                        cargarClasesInscritas();
                    }
                } catch(err) {
                    console.error("Error al unirse a la clase:", err);
                    alert('Hubo un error al procesar tu solicitud para unirte a la clase.');
                }
            });

     
            document.getElementById('searchInput').addEventListener('input', function() {
                const filtro = this.value.toLowerCase();
                document.querySelectorAll('.class-card').forEach(card => {
                    const nombre = card.querySelector('h3').textContent.toLowerCase();
                    const codigo = card.querySelector('p span').textContent.toLowerCase();
                    card.style.display = (nombre.includes(filtro) || codigo.includes(filtro)) ? 'flex' : 'none';
                });
            });

            cargarClasesInscritas();
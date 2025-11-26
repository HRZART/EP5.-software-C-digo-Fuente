            const classStyles = {
                'matemáticas': { icon: 'fa-calculator', style: 'math' },
                'tecnología': { icon: 'fa-laptop-code', style: 'tech' },
                'historia': { icon: 'fa-book-open', style: 'history' },
                'ciencia': { icon: 'fa-flask', style: 'science' },
                'default': { icon: 'fa-chalkboard-teacher', style: 'math' }
            };
            
            function getRandomStyle() {
                const styles = ['math', 'tech', 'history', 'science'];
                const randomStyle = styles[Math.floor(Math.random() * styles.length)];
                return randomStyle;
            }
            
            const btnCrear = document.getElementById('show-create-form');
            const formCrear = document.getElementById('create-class-form');
            btnCrear.addEventListener('click', function(e) {
                e.preventDefault();
                const isFormVisible = formCrear.style.display === 'block';
                if (isFormVisible) {
                    formCrear.style.animation = 'fadeOut 0.5s ease-out';
                    setTimeout(() => { formCrear.style.display = 'none'; }, 500);
                } else {
                    formCrear.style.display = 'block';
                    formCrear.style.animation = 'fadeIn 0.5s ease-out';
                }
            });

            async function cargarClases() {
                try {
                    const res = await fetch("../Controlador/listar_clases.php");
                    const data = await res.json();
                    const contenedor = document.getElementById('listaClases');
                    contenedor.innerHTML = '';
                    if (data.status === 'success') {
                        if(data.data.length === 0) {
                            contenedor.innerHTML = '<p style="color: var(--text-muted); text-align: center;">No hay clases creadas. ¡Crea una ahora! 🎓</p>';
                        } else {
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
                                            <p><i class="fa-solid fa-users"></i> Estudiantes: <span>${clase.TotalEstudiantes || 0}</span></p>
                                            <p><i class="fa-solid fa-info-circle"></i> ${clase.Descripcion || 'Sin descripción'}</p>
                                        </div>
                                        <div class="card-actions">
                                            <a href="clase-detalle.php?id=${clase.Id}" class="btn">Ver Clase</a>
                                            <button class="btn btn-delete" data-id="${clase.Id}">
                                                <i class="fa-solid fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                `;
                            });
                            attachDeleteListeners();
                        }
                    } else {
                        contenedor.innerHTML = `<p style="color: var(--accent-red); text-align: center;">${data.message}</p>`;
                    }
                } catch (err) {
                    console.error(err);
                    const contenedor = document.getElementById('listaClases');
                    contenedor.innerHTML = `<p style="color: var(--accent-red); text-align: center;">Hubo un error al cargar las clases. Por favor, inténtalo de nuevo más tarde.</p>`;
                }
            }

            document.getElementById('formCrearClase').addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                try {
                    const res = await fetch('../Controlador/procesaClase.php', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await res.json();
                    alert(data.message);
                    if(data.status === 'success') {
                        this.reset();
                        formCrear.style.animation = 'fadeOut 0.5s ease-out';
                        setTimeout(() => { formCrear.style.display = 'none'; }, 500);
                        cargarClases();
                    }
                } catch(err) {
                    console.error(err);
                    alert('Hubo un error al guardar la clase.');
                }
            });

            function attachDeleteListeners() {
                document.querySelectorAll('.btn-delete').forEach(button => {
                    button.addEventListener('click', async function() {
                        const classId = this.dataset.id;
                        console.log('ID a eliminar:', classId);
                        if (confirm('¿Estás seguro de que deseas eliminar esta clase? Esta acción es irreversible.')) {
                            try {
                                const res = await fetch(`../Controlador/eliminarClase.php?id=${classId}`, {});
                                const data = await res.json();
                                alert(data.message);
                                if (data.status === 'success') {
                                    cargarClases(); 
                                }
                            } catch(err) {
                                console.error(err);
                                alert('Hubo un error al eliminar la clase.');
                            }
                        }
                    });
                });
            }

            // Buscar clases
            document.getElementById('searchInput').addEventListener('input', function() {
                const filtro = this.value.toLowerCase();
                document.querySelectorAll('.class-card').forEach(card => {
                    const nombre = card.querySelector('h3').textContent.toLowerCase();
                    const codigo = card.querySelector('p span').textContent.toLowerCase();
                    card.style.display = (nombre.includes(filtro) || codigo.includes(filtro)) ? 'flex' : 'none';
                });
            });

            cargarClases();
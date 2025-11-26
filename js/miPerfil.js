  // Variables y elementos DOM
    const modalEditar = document.getElementById("modalEditar");
    const cerrarBtn = document.getElementById("cerrar");
    const editarBtn = document.getElementById("editarBtn");
    const formEditarPerfil = document.getElementById("formEditarPerfil");
    const alertaDiv = document.getElementById("alerta");
    
    let rolUsuario = ''; // Para almacenar el rol una vez cargado

    // --- Funciones del Modal ---
    editarBtn.onclick = () => modalEditar.classList.add("visible");
    cerrarBtn.onclick = () => {
        modalEditar.classList.remove("visible");
        alertaDiv.style.display = 'none'; // Ocultar alerta al cerrar
    };
    
    // Función para mostrar mensajes de alerta
    function mostrarAlerta(mensaje, tipo = 'error') {
        alertaDiv.textContent = mensaje;
        alertaDiv.className = '';
        alertaDiv.classList.add(tipo === 'success' ? 'alert-success' : 'alert-error');
        alertaDiv.style.display = 'block';
    }

    // --- 1. FUNCIÓN PARA CARGAR DATOS DEL PERFIL (GET) ---
    async function cargarDatosPerfil() {
        try {
            const response = await fetch('../Controlador/CargarPerfil.php', {
                method: 'GET',
                headers: { 'Content-Type': 'application/json' }
            });

            const result = await response.json();

            if (result.success) {
                const data = result.data;
                rolUsuario = data.rol; // Almacenar el rol

                // 1. Llenar la Tarjeta del Perfil (Vista principal)
                document.getElementById('perfilNombre').textContent = `${data.Nombre} ${data.Apellido}`;
                document.getElementById('perfilRolDisplay').textContent = `${data.rol.toUpperCase()} en IAulaNova`;
                document.getElementById('perfilId').textContent = data.Id;

                // 2. Llenar la Tarjeta de Detalles
                document.getElementById('perfilCorreo').textContent = data.Correo;
                document.getElementById('perfilMatricula').textContent = data.Matricula;
                document.getElementById('perfilRol').textContent = data.rol.charAt(0).toUpperCase() + data.rol.slice(1); // Capitalizar rol

                // 3. Configurar campo extra dinámico (Carrera o Grado)
                document.getElementById('tituloDatoExtra').textContent = data.titulo_extra + ':';
                document.getElementById('perfilDatoExtra').textContent = data.dato_extra;

                // 4. Llenar el Modal de Edición
                document.getElementById('inputNombre').value = data.Nombre;
                document.getElementById('inputApellido').value = data.Apellido;
                document.getElementById('inputCorreo').value = data.Correo;
                document.getElementById('inputMatricula').value = data.Matricula;
                
                document.getElementById('labelDatoExtra').textContent = data.titulo_extra + ':';
                document.getElementById('inputDatoExtra').value = data.dato_extra;

                // En base a la tabla, la matrícula del maestro no parece ser editable, solo del alumno,
                // pero si se permite editar, solo se necesita el nombre de la variable de envío correcto.
                
            } else {
                mostrarAlerta('Error al cargar la sesión: ' + result.error, 'error');
            }
        } catch (error) {
            console.error('Error de conexión:', error);
            mostrarAlerta('Error de conexión con el servidor.', 'error');
        }
    }


    // --- 2. FUNCIÓN PARA GUARDAR CAMBIOS (POST/AJAX) ---
    formEditarPerfil.addEventListener('submit', async function(e) {
        e.preventDefault();
        alertaDiv.style.display = 'none'; // Ocultar alerta anterior

        const formData = new FormData(this);
        const data = {
            nombre: formData.get('nombre'),
            apellido: formData.get('apellido'),
            correo: formData.get('correo'),
            matricula: formData.get('matricula'),
            contrasena: formData.get('contrasena'),
        };

        // Configurar la clave específica del campo extra basada en el rol
        const datoExtraValue = formData.get('dato_extra');

        if (rolUsuario === 'alumno') {
            data.carrera = datoExtraValue;
        } else if (rolUsuario === 'maestro') {
            // Nota: En el controlador, el campo se espera como 'grado' o 'ingenieria'. 
            // Usamos 'grado' aquí para que sea consistente con la vista, y el controlador lo mapeará.
            data.grado = datoExtraValue; 
        }

        // Si la contraseña está vacía, no la enviamos para que el controlador la ignore.
        if (data.contrasena === "") {
            delete data.contrasena;
        }
        
        try {
            const response = await fetch('../Controlador/CargarPerfil.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await response.json();
            
            if (result.success) {
                mostrarAlerta(result.message, 'success');
                // Recargar datos en la vista principal para reflejar los cambios
                cargarDatosPerfil();
            } else {
                mostrarAlerta('Error: ' + result.error, 'error');
            }

        } catch (error) {
            console.error('Error de red al actualizar:', error);
            mostrarAlerta('Error de conexión al guardar los cambios.', 'error');
        }
    });
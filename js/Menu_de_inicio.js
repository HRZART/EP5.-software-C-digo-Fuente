        document.getElementById('year').textContent = new Date().getFullYear();

        
        const registerLink = document.getElementById('register-link');
        const container = document.getElementById('main-container');
        registerLink.addEventListener('click', function(event) {
            event.preventDefault();
            const destination = this.href;
            container.classList.add('slide-out');
            setTimeout(() => { window.location.href = destination; }, 600);
        });

        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        const errorMessageDiv = document.getElementById('error');

        if (error === 'UsuarioNoRegistrado') {
            errorMessageDiv.textContent = "El correo no está registrado.";
        } else if (error === 'ContrasenaIncorrecta') {
            errorMessageDiv.textContent = "Contraseña incorrecta.";
        }
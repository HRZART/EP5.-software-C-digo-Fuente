<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Página de inicio de sesión</title>
    <link rel="stylesheet" href="../css/Menu_de_inicio.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container" id="main-container">
        <div class="izquierda"></div>
        <div class="divisor"></div>
        <div class="derecha">
            <div class="logo">IAulaNova</div>
            <h1>Bienvenido de nuevo</h1>
            <p class="lead">Inicia sesión para acceder a tu panel. Si aún no tienes una cuenta, puedes registrarte.</p>

            <div style="height: 20px"></div>

            <div class="card">
                <div id="error" style="color:red; margin-bottom: 12px; font-weight: 500;"></div>
                <!-- Formulario para iniciar sesion -->

                <form action="../Controlador/procesaSesion.php" method="POST">
                    <div class="row">
                        <label for="email">Correo</label>
                        <input id="email" name="correo" class="input" type="email" placeholder="tu.correo@ejemplo.com" required />
                    </div>
                    <div class="row">
                        <label for="password">Contraseña</label>
                        <input id="password" name="contrasena" class="input" type="password" placeholder="••••••••" required />
                    </div>

                    <div class="row" style="display: flex; align-items: center; justify-content: space-between">
                        <label style="display: flex; align-items: center; gap: 8px" class="small">
                            <input id="remember" type="checkbox" /> Recuérdame
                        </label>
                        <a href="#" class="small muted">¿Olvidaste tu contraseña?</a>
                    </div>

                    <div class="row">
                        <button type="submit" class="btn btn-primary">Iniciar sesión</button>
                    </div>

                    <div style="margin-top: 12px" class="muted small">
                        ¿No tienes cuenta? <a id="register-link" href="registro.php" style="color: var(--accent); text-decoration: none">Regístrate</a>
                    </div>

                    <footer>© <span id="year"></span> IAulaNova. Todos los derechos reservados.</footer>
                </form>
            </div>
        </div>
    </div>

  <script src="../js/Menu_de_inicio.js"></script>
</body>
</html>

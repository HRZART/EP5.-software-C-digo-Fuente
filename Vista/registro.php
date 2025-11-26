<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Estudiante/Maestro</title>
    <link rel="stylesheet" href="../css/registro.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    
<div class="main-wrapper" id="main-container">
    <div class="left-panel">
        <img src="../imagenes/registro.png" alt="Ilustración tecnológica abstracta">
    </div>

    <div class="right-panel">
        
        <span class="brand-logo">¡AulaNova</span>

        <a href="#estudiante" id="estudiante"></a>
        <a href="#maestro" id="maestro"></a>
        <a href="#inicio" id="inicio"></a>

        <div id="estudiante-screen" class="screen">
            <div class="form-container">
                <h1 class="title">Registro Estudiante</h1>
                <form action="../Controlador/procesarRegistro.php" method="POST">
                    <input type="hidden" name="rol" value="alumnos">
                    
                    <label for="estudiante-nombre">Nombre</label>
                    <input type="text" id="estudiante-nombre" name="nombre" placeholder="Nombre" required>
                    <label for="estudiante-apellidos">Apellidos</label>
                    <input type="text" id="estudiante-apellidos" name="apellidos" placeholder="Apellidos" required>
                    <label for="estudiante-matricula">Matrícula</label>
                    <input type="text" id="estudiante-matricula" name="matricula" placeholder="Matrícula" required>
                    
                    <label for="estudiante-carrera">Carrera</label>
                    <input type="text" id="estudiante-carrera" name="carrera" placeholder="Ingeniería/Licenciatura" required>
                    
                    <label for="estudiante-correo">Correo electrónico</label>
                    <input type="email" id="estudiante-correo" name="correo" placeholder="tu.correo@ejemplo.com" required>
                    <label for="estudiante-contrasena">Contraseña</label>
                    <input type="password" id="estudiante-contrasena" name="contrasena" placeholder="Contraseña" required>

                    <div class="button-group">
                        <button type="submit">Registrarse</button>
                        <a href="#inicio" class="back-button">Volver</a>
                    </div>
                </form>
            </div>
        </div>

        <div id="maestro-screen" class="screen">
            <div class="form-container">
                <h1 class="title">Registro Maestro</h1>
                <form action="../Controlador/procesarRegistro.php" method="POST">
                    <input type="hidden" name="rol" value="maestros">
                    <label for="maestro-nombre">Nombre</label>
                    <input type="text" id="maestro-nombre" name="nombre" placeholder="Nombre" required>
                    <label for="maestro-apellidos">Apellidos</label>
                    <input type="text" id="maestro-apellidos" name="apellidos" placeholder="Apellidos" required>
                    <label for="maestro-correo">Correo electrónico</label>
                    <input type="email" id="maestro-correo" name="correo" placeholder="tu.correo@ejemplo.com" required>
                    <label for="maestro-contrasena">Contraseña</label>
                    <input type="password" id="maestro-contrasena" name="contrasena" placeholder="Contraseña" required>
                    
                    <label for="maestro-matricula">Matrícula</label>
                    <input type="text" id="maestro-matricula" name="matricula" placeholder="Matrícula" required>
                    
                    <label for="maestro-ingenieria">Ingeniería</label>
                    <input type="text" id="maestro-ingenieria" name="ingenieria" placeholder="Área o Ingeniería" required>
                    
                    <div class="button-group">
                        <button type="submit">Registrarse</button>
                        <a href="#inicio" class="back-button">Volver</a>
                    </div>
                </form>
            </div>
        </div>

        <div id="options-screen" class="screen">
            <div class="options-content">
                <h1 class="title">¿Quién eres?</h1>
                <p class="subtitle">Selecciona tu rol para continuar con el registro.</p>
                <div class="options">
                    <a class="option" href="#estudiante">Estudiante</a>
                    <a class="option" href="#maestro">Maestro</a>
                    <a id="back-to-home" href="Menu_de_inicio.php" class="option" style="margin-top: 20px;">Volver a Inicio</a>
                </div>
            </div>
        </div>
    </div>
</div>

 <script src="../js/registro.js"></script>

</body>
</html>
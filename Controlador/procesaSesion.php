<?php



ini_set('session.cookie_path', '/');
session_start();

require_once '../Configuracion/conexion.php'; 
require_once '../modelo/Administrador.php'; 
require_once '../modelo/maestro.php';
require_once '../modelo/alumno.php';


global $pdo; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = $_POST['correo'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    // 1. Instanciar todos los modelos de usuario posibles
    $modeloAdmin = new Administrador($pdo); 
    $modeloMaestro = new Maestro($pdo);
    $modeloAlumno = new Alumno($pdo);

    $usuario = null;
    $rol = null;



    // A. Buscar primero como ADMINISTRADOR
    $usuario = $modeloAdmin->obtenerAdministradorPorCorreo($correo);

    if ($usuario) {
        $rol = 'administrador';
    } else {
        // B. Si no es Admin, buscar como MAESTRO
        $usuario = $modeloMaestro->obtenerPorCorreo($correo);
        
        if ($usuario) {
            $rol = 'maestro';
        } else {
            // C. Si no es Maestro, buscar como ALUMNO
            $usuario = $modeloAlumno->obtenerPorCorreo($correo);
            if ($usuario) {
                $rol = 'alumno';
            }
        }
    }

    // Verificar existencia de usuario
    if (!$usuario) {
        header("Location: ../Vista/Menu_de_inicio.php?error=UsuarioNoRegistrado");
        exit;
    }

    // Verificar contraseña
    // La columna con el hash SIEMPRE se llama 'Contrasena' en tus modelos
    if (password_verify($contrasena, $usuario['Contrasena'])) {
        
        // Login exitoso. Eliminar el hash de la contraseña y establecer sesión
        unset($usuario['Contrasena']); 
        
        // Establecer variables de sesión comunes
        $_SESSION['usuario_id'] = $usuario['Id']; 
        $_SESSION['rol'] = $rol;
        $_SESSION['nombre'] = $usuario['Nombre'];
        $_SESSION['apellido'] = $usuario['Apellido'];

        // Redireccionar según el rol
        switch ($rol) {
            case 'administrador':
                $_SESSION['admin_id'] = $usuario['Id'];
                // Puedes agregar más datos específicos de admin si los tienes (ej. Matricula)
                header("Location: ../Vista/AdminDashboard.php");
                break;
                
            case 'maestro':
                $_SESSION['maestro_id'] = $usuario['Id'];
                $_SESSION['lic'] = $usuario['grado'] ?? 'Licenciatura'; 
                header("Location: ../Vista/panelPrincipalMaestro.php");
                break;
                
            case 'alumno':
                $_SESSION['alumno_id'] = $usuario['Id'];
                $_SESSION['carrera'] = $usuario['Carrera'] ?? 'No especificada';
                header("Location: ../Vista/panelPrincipalAlumno.php");
                break;
        }
        exit;
        
    } else {
        header("Location: ../Vista/Menu_de_inicio.php?error=ContrasenaIncorrecta");
        exit;
    }
} else {
    // Manejar acceso directo al controlador
    header("Location: ../Vista/Menu_de_inicio.php");
    exit;
}
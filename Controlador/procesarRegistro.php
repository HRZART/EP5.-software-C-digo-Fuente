<?php

require_once "../Configuracion/conexion.php";
require_once "../modelo/alumno.php";
require_once "../modelo/maestro.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $rol = $_POST['rol'] ?? '';
    $rol_limpio = strtolower(trim($rol)); 
    
    // Mantenemos la lógica de normalización de roles
    if ($rol_limpio === "alumno") {
        $rol_limpio = "alumnos";
    }
    if ($rol_limpio === "maestro") {
        $rol_limpio = "maestros";
    }

    //Dependiendo de rol que haya elegido en el formularios se inicia la creacion del usuario


    if (!isset($pdo) || $pdo === null) {
       
        die("Error de conexión: El objeto PDO no está definido en el controlador.");
    }
    
    if ($rol_limpio === "alumnos") {
        
        $alumno = new Alumno($pdo); 
        
       
        $data_alumno = [
            'Nombre' => $_POST['nombre'] ?? '',
            'Apellido' => $_POST['apellidos'] ?? '', 
            'Matricula' => $_POST['matricula'] ?? '',
            'Carrera' => $_POST['carrera'] ?? '',    
            'Correo' => $_POST['correo'] ?? '',
            'Contrasena' => $_POST['contrasena'] ?? '' 
        ];

       
        if ($alumno->registrar($data_alumno)) {
            header("Location: ../Vista/Menu_de_inicio.php?registro=exitoso");
            exit;
        } else {
            echo "Error al registrar estudiante: " . $alumno->getError();
        }
        
    } elseif ($rol_limpio === "maestros") {
        
        $maestro = new Maestro($pdo); 


        $data_maestro = [
            'Nombre' => $_POST['nombre'] ?? '',
            'Apellido' => $_POST['apellidos'] ?? '',
            'Correo' => $_POST['correo'] ?? '',
            'Contrasena' => $_POST['contrasena'] ?? '',
          
            'Ingenieria' => $_POST['ingenieria'] ?? '', 
            'Matricula' => $_POST['matricula'] ?? '' 
        ];
        
       
        if ($maestro->registrar($data_maestro)) {
            header("Location: ../Vista/Menu_de_inicio.php?registro=exitoso");
            exit;
        } else {
            echo "Error al registrar maestro: " . $maestro->getError();
        }
        
    } else {
        die("Rol no válido. El sistema esperaba 'alumnos' o 'maestros' pero recibió: [" . htmlspecialchars($rol) . "]");
    }

    $pdo = null;
    exit;
}
?>
<?php


header('Content-Type: application/json');


require_once __DIR__ . '/../Configuracion/conexion.php'; 
require_once __DIR__ . '/../modelo/alumno.php'; 
require_once __DIR__ . '/../modelo/maestro.php'; 
require_once __DIR__ . '/../modelo/Administrador.php'; 

$response = ['success' => false, 'message' => 'Solicitud no válida o acción no reconocida.'];


$action = $_REQUEST['action'] ?? null;
$role = $_REQUEST['role'] ?? 'all'; 
$query = $_REQUEST['query'] ?? '';


if (empty($action)) {
    $response['message'] = 'Acción (action) no especificada en la solicitud.';
    echo json_encode($response);
    exit;
}

try {
    
    $pdo = conectar();
    //creamos intancias 
    $alumnoModel = new Alumno($pdo); 
    $maestroModel = new Maestro($pdo);
    $administradorModel = new Administrador($pdo); 

   // seleccionamos que queremos hacer , si crear , eliminar o editar un usuario 
    if ($action === 'listar') {
        
        $usuarios = [];

        if ($role === 'all' || $role === 'admin') {
            $admins = $administradorModel->listar($query); 
            foreach ($admins as $user) {
                $user['Rol'] = 'admin';
                $user['Carrera'] = 'N/A';
                $usuarios[] = $user;
            }
        }
        
        if ($role === 'all' || $role === 'teacher') {
            $maestros = $maestroModel->listar($query);
            foreach ($maestros as $user) {
                $user['Rol'] = 'teacher';
                

                $user['Ingenieria'] = $user['Ing/Lic'] ?? 'N/A';
                $user['Carrera'] = $user['Ing/Lic'] ?? 'N/A'; 
                
                $usuarios[] = $user;
            }
        }

        if ($role === 'all' || $role === 'student') {
            $alumnos = $alumnoModel->listar($query);
            foreach ($alumnos as $user) {
                $user['Rol'] = 'student';
                $usuarios[] = $user;
            }
        }

        $response = [
            'success' => true,
            'usuarios' => array_values($usuarios)
        ];

    } elseif ($action === 'crear' || $action === 'editar') {
       
        $id = $_POST['Id'] ?? 0;
        $targetRole = $_POST['Rol'] ?? null;
        $plainPassword = $_POST['Contrasena'] ?? ''; 

        if (empty($targetRole) || empty($_POST['Nombre']) || empty($_POST['Apellido']) || empty($_POST['Correo'])) {
            throw new Exception("Faltan campos obligatorios.");
        }

   
        $hashedPassword = null;
        if (!empty($plainPassword)) {
            $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
        }

        if ($action === 'crear' && empty($plainPassword)) {
            throw new Exception("La contraseña es obligatoria para crear un nuevo usuario.");
        }
        
       
        $userData = [
            'Nombre' => $_POST['Nombre'],
            'Apellido' => $_POST['Apellido'],
            'Correo' => $_POST['Correo'],
        ];

        $result = false;
        $msg = '';
        $error = '';

        if ($targetRole === 'admin') {
            $data = array_merge($userData, [
                'Matricula' => $_POST['Matricula'] ?? null,
            ]);
            
            if (empty($data['Matricula'])) {
                throw new Exception("Falta la Matrícula/ID Admin.");
            }

            if ($action === 'crear') {
                $data['Contrasena'] = $plainPassword; 
                $result = $administradorModel->crear($data); 
                $msg = "Administrador creado con éxito.";
            } else {
                if ($hashedPassword !== null) {
                    $data['Contrasena'] = $hashedPassword;
                }
                $result = $administradorModel->editar($id, $data); 
                $msg = "Administrador (ID: $id) actualizado con éxito.";
            }
            
            $error = $administradorModel->getError();

        } elseif ($targetRole === 'student') {
            $data = array_merge($userData, [
                'Matricula' => $_POST['Matricula'] ?? null,
                'Carrera' => $_POST['Carrera'] ?? null,
            ]);

            if ($action === 'crear') {
                $data['Contrasena'] = $plainPassword; 
                $result = $alumnoModel->registrar($data);
                $msg = "Alumno creado con éxito.";
            } else {
                if ($hashedPassword !== null) {
                    $data['Contrasena'] = $hashedPassword;
                }
                $result = $alumnoModel->editar($id, $data);
                $msg = "Alumno (ID: $id) actualizado con éxito.";
            }

            $error = $alumnoModel->getError();

        } elseif ($targetRole === 'teacher') {
            $matricula = $_POST['Matricula'] ?? null; 
            $ingenieria = $_POST['Ingenieria'] ?? 'N/A'; // El campo Ingenieria viene del formulario

            $data = array_merge($userData, [
                'Matricula' => $matricula,
                'Ingenieria' => $ingenieria, // Se usa la clave 'Ingenieria' para el modelo
            ]);

            // Contraseña y creación/edición
            if ($action === 'crear') {
                $data['Contrasena'] = $plainPassword;
                $result = $maestroModel->registrar($data);
                $msg = "Maestro creado con éxito.";
            } else {
                if ($hashedPassword !== null) {
                    $data['Contrasena'] = $hashedPassword;
                }
                $result = $maestroModel->editar($id, $data);
                $msg = "Maestro (ID: $id) actualizado con éxito.";
            }

            $error = $maestroModel->getError();
        } else {
            throw new Exception("Rol de usuario inválido.");
        }

        if ($result) {
            $response = ['success' => true, 'message' => $msg];
        } else {
            throw new Exception("Fallo en la operación '$action'. Error de BD: $error");
        }

    } elseif ($action === 'eliminar') {
        // --- ACCIÓN: ELIMINAR ---
        $id = $_POST['Id'] ?? 0;
        $targetRole = $_POST['targetRole'] ?? '';

        if (empty($id) || empty($targetRole)) {
            throw new Exception("ID o Rol no especificado para eliminar.");
        }

        $result = false;
        $error = '';

        if ($targetRole === 'admin') { 
            $result = $administradorModel->eliminar($id); 
            $error = $administradorModel->getError();
        } elseif ($targetRole === 'student') {
            $result = $alumnoModel->eliminar($id);
            $error = $alumnoModel->getError();
        } elseif ($targetRole === 'teacher') {
            $result = $maestroModel->eliminar($id);
            $error = $maestroModel->getError();
        } else {
            throw new Exception("Rol no válido para eliminación.");
        }

        if ($result) {
            $response = ['success' => true, 'message' => "Usuario (ID: $id) eliminado con éxito."];
        } else {
            throw new Exception("Fallo al eliminar el usuario. Error de BD: $error");
        }

    } else {
        
        $response['message'] = "Acción no reconocida: " . htmlspecialchars($action);
    }

} catch (Exception $e) {
    
    $response['message'] = 'Error en el servidor: ' . $e->getMessage();
}


echo json_encode($response);
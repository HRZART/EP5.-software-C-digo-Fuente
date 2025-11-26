<?php
define('PROJECT_ROOT_URL', '/Proyecto_Estancia_ll/');

ini_set('display_errors', 0);
error_reporting(E_ALL);

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR,E_PARSE,E_CORE_ERROR,E_COMPILE_ERROR,E_USER_ERROR,E_RECOVERABLE_ERROR])) {
        while (ob_get_level() > 0) { ob_end_clean(); }
        if (!headers_sent()) {
            header('Content-Type: application/json', true, 500);
            http_response_code(500);
        }
        echo json_encode([
            'success' => false,
            'message' => 'Error Fatal del Servidor (PHP): La ejecución se detuvo.',
            'error_detail' => 'Error: '.$error['message']." en ".basename($error['file'])." línea ".$error['line'],
            'raw_error_type' => $error['type']
        ]);
        exit();
    }
});

set_error_handler(function($severity,$message,$file,$line){ return true; });

header('Content-Type: application/json');

require_once __DIR__.'/../Configuracion/conexion.php';
require_once __DIR__.'/../modelo/Herramienta.php';
require_once __DIR__.'/../modelo/CategoriaIA.php';

try {
    $db = conectar();
    $herramienta = new Herramienta($db);
    $categoria = new CategoriaIA($db);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode([
        'success'=>false,
        'message'=>'Error Crítico: Fallo al cargar modelos o conexión.',
        'error_detail'=>$e->getMessage()
    ]);
    exit();
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    case 'listar':
        try {
            $categorias = $categoria->getCategorias();
            $herramientas_data = $herramienta->obtenerTodas();

            foreach ($herramientas_data as &$h) {
                if (!empty($h['Logo_URL'])) {
                    if (strpos($h['Logo_URL'], PROJECT_ROOT_URL) !== 0) {
                        $h['Logo_URL'] = PROJECT_ROOT_URL.$h['Logo_URL'];
                    }
                }
            }
            unset($h);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success'=>false,'message'=>'Error al listar','error_detail'=>$e->getMessage()]);
            exit();
        }

        echo json_encode([
            'success'=>true,
            'herramientas'=>$herramientas_data,
            'categorias'=>$categorias
        ]);
        break;

    case 'crear':
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            try {
                $herramienta->Categoria_Id = $_POST['Categoria_Id'] ?? null;
                $herramienta->Nombre = $_POST['Nombre'] ?? '';
                $herramienta->Descripcion = $_POST['Descripcion'] ?? '';
                $herramienta->URL = $_POST['URL'] ?? '';
                $herramienta->Costo = $_POST['Costo'] ?? 'Gratuita';
                $herramienta->Creado_por = $_POST['Creado_por'] ?? 'Admin_Sistema';
                $herramienta->Logo_URL = '';

                if (isset($_FILES['Logo_File']) && $_FILES['Logo_File']['error'] === UPLOAD_ERR_OK) {
                    $file = $_FILES['Logo_File']['tmp_name'];
                    $name = $_FILES['Logo_File']['name'];
                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    $allowed = ['jpg','jpeg','png','gif'];

                    if (!in_array($ext, $allowed)) throw new Exception("Tipo de archivo no permitido.");
                    if ($_FILES['Logo_File']['size'] > 2*1024*1024) throw new Exception("Archivo demasiado grande.");

                    $newName = uniqid('logo_', true).'.'.$ext;
                    $uploadDir = __DIR__.'/../uploads/logos/';

                    if (!is_dir($uploadDir)) {
                        if (!mkdir($uploadDir,0777,true)) throw new Exception("No se pudo crear carpeta uploads/logos/");
                    }

                    $dest = $uploadDir.$newName;

                    if (!move_uploaded_file($file, $dest)) {
                        throw new Exception("Error al mover archivo subido.");
                    }

                    $herramienta->Logo_URL = 'uploads/logos/'.$newName;
                }

                if ($herramienta->crear()) {
                    echo json_encode(['success'=>true,'message'=>'Herramienta creada exitosamente']);
                } else {
                    http_response_code(500);
                    echo json_encode(['success'=>false,'message'=>'Error al crear herramienta']);
                }

            } catch (PDOException $e) {
                http_response_code(409);
                echo json_encode(['success'=>false,'message'=>'Error BD','error_detail'=>$e->getMessage()]);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['success'=>false,'message'=>'Error en subida','error_detail'=>$e->getMessage()]);
            }
        }
        break;

    case 'editar':
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            try {
                $herramienta->Id = $_POST['Id'] ?? null;
                $herramienta->Categoria_Id = $_POST['Categoria_Id'] ?? null;
                $herramienta->Nombre = $_POST['Nombre'] ?? '';
                $herramienta->Descripcion = $_POST['Descripcion'] ?? '';
                $herramienta->URL = $_POST['URL'] ?? '';
                $herramienta->Costo = $_POST['Costo'] ?? 'Gratuita';
                $herramienta->Logo_URL = $_POST['Logo_URL'] ?? '';

                if (isset($_FILES['Logo_File']) && $_FILES['Logo_File']['error'] === UPLOAD_ERR_OK) {
                    $file = $_FILES['Logo_File']['tmp_name'];
                    $name = $_FILES['Logo_File']['name'];
                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    $allowed = ['jpg','jpeg','png','gif'];

                    if (!in_array($ext, $allowed)) throw new Exception("Archivo no permitido.");

                    $newName = uniqid('logo_', true).'.'.$ext;
                    $uploadDir = __DIR__.'/../uploads/logos/';

                    if (!is_dir($uploadDir)) {
                        if (!mkdir($uploadDir,0777,true)) throw new Exception("No se pudo crear carpeta uploads/logos/");
                    }

                    $dest = $uploadDir.$newName;

                    if (!move_uploaded_file($file, $dest)) throw new Exception("Error al mover archivo.");

                    $herramienta->Logo_URL = 'uploads/logos/'.$newName;
                }

                if ($herramienta->actualizar()) {
                    echo json_encode(['success'=>true,'message'=>'Herramienta actualizada']);
                } else {
                    http_response_code(500);
                    echo json_encode(['success'=>false,'message'=>'Error al actualizar']);
                }

            } catch (PDOException $e) {
                http_response_code(409);
                echo json_encode(['success'=>false,'message'=>'Error BD','error_detail'=>$e->getMessage()]);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['success'=>false,'message'=>'Error en edición','error_detail'=>$e->getMessage()]);
            }
        }
        break;

    case 'eliminar':
        if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['Id'])) {
            try {
                $herramienta->Id = $_POST['Id'];
                if ($herramienta->eliminar()) {
                    echo json_encode(['success'=>true,'message'=>'Herramienta eliminada']);
                } else {
                    http_response_code(500);
                    echo json_encode(['success'=>false,'message'=>'Error al eliminar']);
                }
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['success'=>false,'message'=>'Error','error_detail'=>$e->getMessage()]);
            }
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['success'=>false,'message'=>'Acción no válida']);
        break;
}

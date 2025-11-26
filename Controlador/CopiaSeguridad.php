<?php
require_once '../Configuracion/conexion.php'; 
require_once '../modelo/RespaldoBD.php';

$backup_dir = __DIR__ . '/../Configuracion/backups/';

if (!is_dir($backup_dir)) {
    if (!mkdir($backup_dir, 0777, true)) {
        header('Location: ../Vista/AdminDashboard.php?error=No se pudo crear el directorio de backups.');
        exit();
    }
}

$action = isset($_GET['action']) ? $_GET['action'] : 'backup'; 
$redirect_key = 'error'; 
$mensaje = '';

try {
    $respaldo = new RespaldoBD();

    if ($action === 'backup') {
        $mensaje = $respaldo->backup_tables('*');
    } elseif ($action === 'restaurar') {
        
        $ruta_archivo_sql = isset($_POST['filepath']) ? $_POST['filepath'] : null;
        $ruta_completa = null;
        
        if (!empty($ruta_archivo_sql)) {
            $ruta_completa = $backup_dir . basename($ruta_archivo_sql);
        } else {
            
            $files = glob($backup_dir . 'db-backup-iaulanova-*.sql');
            
            if (!empty($files)) {
                array_multisort(array_map('filemtime', $files), SORT_DESC, $files);
                $ruta_completa = $files[0]; 
            }
        }

        if (empty($ruta_completa) || !file_exists($ruta_completa)) {
            $mensaje = "Error: No se encontró ningún archivo de respaldo reciente para restaurar.";
        } else {
            $mensaje = $respaldo->restaurarBD($ruta_completa);
        }

    } else {
        $mensaje = "Error: Acción no válida.";
    }

    if (strpos($mensaje, 'Error') !== false || strpos($mensaje, 'fallida') !== false) {
        $redirect_key = 'error';
    } else {
        $redirect_key = 'success';
    }

    header("Location: ../Vista/AdminDashboard.php?{$redirect_key}=" . urlencode($mensaje));
    exit(); 

} catch (Exception $e) {
    $error_message = "Error inesperado en la operación de respaldo/restauración: " . $e->getMessage();
    header("Location: ../Vista/AdminDashboard.php?error=" . urlencode($error_message));
    exit();
}
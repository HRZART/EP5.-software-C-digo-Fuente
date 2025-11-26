<?php

class Archivo {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Sube el archivo al servidor y registra sus metadatos en la DB.
     * @param int $publicacionId El ID de la publicación a la que se adjunta el archivo.
     * @param array $fileData Array $_FILES['nombre_del_campo'].
     * @return bool True si la operación fue exitosa.
     * @throws Exception Si falla la subida o la inserción en DB.
     */
    public function procesarArchivo($publicacionId, $fileData) {
        if ($fileData['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Error en la subida del archivo. Código: " . $fileData['error']);
        }

        $nombreOriginal = basename($fileData['name']);
        $tipoArchivo = $fileData['type'];
        $tamanoBytes = $fileData['size'];
        $tamanoKb = round($tamanoBytes / 1024);
        
        $fileExt = pathinfo($nombreOriginal, PATHINFO_EXTENSION);
        $nombreArchivoUnico = uniqid('trabajo_', true) . '.' . $fileExt;

        $uploadDir = '../uploads/trabajos/'; 
        $rutaDestino = $uploadDir . $nombreArchivoUnico;

        // Crear el directorio si no existe
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                throw new Exception("ERROR CRÍTICO: No se pudo crear el directorio. Revisa permisos: " . $uploadDir);
            }
        }
        
        // Mover el archivo subido
        if (move_uploaded_file($fileData['tmp_name'], $rutaDestino)) {
            // Inserción del Archivo en la Base de Datos
            $ruta_bd = 'uploads/trabajos/' . $nombreArchivoUnico; 
            
            $sql_archivo = "INSERT INTO archivos (Publicacion_Id, Nombre_original, Ruta, Tamano_kb, Tipo_mime) 
                            VALUES (?, ?, ?, ?, ?)";
            $stmt_archivo = $this->pdo->prepare($sql_archivo);
            
            if ($stmt_archivo->execute([$publicacionId, $nombreOriginal, $ruta_bd, $tamanoKb, $tipoArchivo])) {
                return true;
            } else {
                // Esto es un fallo de DB después de subir. Considerar eliminar el archivo subido aquí.
                unlink($rutaDestino); 
                throw new Exception("Fallo al registrar el archivo en la base de datos.");
            }
            
        } else {
            throw new Exception("Error al mover el archivo subido. Revisa los permisos de la carpeta: " . $uploadDir);
        }
    }
}
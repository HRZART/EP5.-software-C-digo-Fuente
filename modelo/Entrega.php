<?php

class EntregaModelo {
    private $pdo;
    private $error;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->error = null;
    }

    /**
     * Inserta o actualiza la entrega de una tarea en la base de datos (usando ON DUPLICATE KEY UPDATE).
     * @param int $publicacion_id ID de la tarea/publicación.
     * @param int $alumno_id ID del alumno que entrega.
     * @param string $nombre_original Nombre original del archivo subido.
     * @param string $ruta_archivo_db Ruta relativa del archivo en el servidor.
     * @return bool True si la operación fue exitosa, false en caso de error.
     */
    
    public function registrarEntrega(int $publicacion_id, int $alumno_id, string $nombre_original, string $ruta_archivo_db): bool {
        
        $sql = "INSERT INTO entregas_tareas (Publicacion_Id, Alumno_Id, Nombre_Archivo, Ruta_Archivo, Fecha_Entrega) 
                VALUES (?, ?, ?, ?, NOW()) 
                ON DUPLICATE KEY UPDATE 
                Nombre_Archivo = VALUES(Nombre_Archivo), 
                Ruta_Archivo = VALUES(Ruta_Archivo), 
                Fecha_Entrega = NOW(),
                Calificacion = NULL, 
                Comentarios_Maestro = NULL";

        try {
            $stmt = $this->pdo->prepare($sql);
            
            $ejecutado = $stmt->execute([
                $publicacion_id, 
                $alumno_id, 
                $nombre_original, 
                $ruta_archivo_db
            ]);
            
            if (!$ejecutado) {
                $errorInfo = $stmt->errorInfo();
                $this->error = "Error al ejecutar SQL: " . ($errorInfo[2] ?? 'Desconocido');
            }
            
            return $ejecutado;

        } catch (PDOException $e) {
            $this->error = "Error de base de datos (PDO): " . $e->getMessage();
            error_log("Error en EntregaModelo::registrarEntrega: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene el último error registrado en el modelo.
     */
    public function getError(): ?string {
        return $this->error;
    }
}
<?php

class CalificacionesForms {
    private $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    //Funcion para insertar calificacion que proviene del scrip de google

    public function insertarCalificacion($data) {
        // Lógica de inserción 
        $sql = "INSERT INTO calificaciones_forms (
            nombre, rol, herramienta, frecuencia, puntuacion, 
            destacar_ia, comentario_herramienta, comentario_sistema, recomendar_uso
        ) VALUES (
            :nombre, :rol, :nombreH, :frecuencia, :puntuacion, 
            :destacarIa, :comentarioHerramienta, :comentarioSistema, :recomendarUso
        )";

        try {
            $stmt = $this->conn->prepare($sql);
            
            // Vincular los parámetros...
            $stmt->bindParam(':nombre', $data['nombre']);
            $stmt->bindParam(':rol', $data['rol']);
            $stmt->bindParam(':nombreH', $data['nombreH']);
            $stmt->bindParam(':frecuencia', $data['frecuencia']);
            $stmt->bindParam(':puntuacion', $data['puntuacion'], PDO::PARAM_INT);
            $stmt->bindParam(':destacarIa', $data['destacarIa']);
            $stmt->bindParam(':comentarioHerramienta', $data['comentarioHerramienta']);
            $stmt->bindParam(':comentarioSistema', $data['comentarioSistema']);
            $stmt->bindParam(':recomendarUso', $data['recomendarUso']);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Error de inserción en BD: " . $e->getMessage());
            return false;
        }
    }
        
    // Filtra los registros donde la puntuación sea 4 o 5.
    // Ordena los resultados aleatoriamente (ORDER BY RAND()).
    // limita el resultado a 5 registros (LIMIT 5).

    public function obtenerRecomendacionesAleatorias() {

        $sql = "SELECT 
                    nombre, 
                    herramienta, 
                    puntuacion,
                    comentario_herramienta
                FROM 
                    calificaciones_forms
                WHERE 
                    puntuacion >= 4
                ORDER BY 
                    RAND()
                LIMIT 5";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            
            // Retorna los resultados como un array asociativo
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error al obtener recomendaciones: " . $e->getMessage());
            return []; // Retorna un array vacío en caso de error
        }
    }
}
?>
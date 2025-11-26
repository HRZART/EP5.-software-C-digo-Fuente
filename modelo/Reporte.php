<?php

class ReporteModelo {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }
    

   
    public function obtenerEntregasYAlumnos(int $publicacionId, int $claseId): array {
        $sql = "
            SELECT 
                a.Id AS Alumno_Id,
                a.Nombre AS Nombre_alumno,
                a.Apellido AS Apellido_alumno,
                et.Ruta_Archivo,           
                et.Fecha_Entrega,
                et.Calificacion
            FROM 
                alumnos a 
            INNER JOIN 
                inscripciones ca ON a.Id = ca.Alumno_id 
            LEFT JOIN 
                entregas_tareas et ON a.Id = et.Alumno_id AND et.Publicacion_Id = :publicacion_id 
            WHERE 
                ca.Clase_id = :clase_id 
            ORDER BY
                a.Apellido, a.Nombre
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':publicacion_id', $publicacionId, PDO::PARAM_INT);
        $stmt->bindParam(':clase_id', $claseId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   
    public function obtenerTotales(int $publicacionId, int $claseId): array|false {
        $sql = "
            SELECT 
                COUNT(a.Id) AS TotalAlumnos,
                SUM(CASE WHEN et.Publicacion_Id IS NOT NULL THEN 1 ELSE 0 END) AS TotalEntregas
            FROM 
                alumnos a 
            INNER JOIN 
                inscripciones ca ON a.Id = ca.Alumno_id 
            LEFT JOIN 
                entregas_tareas et ON a.Id = et.Alumno_id AND et.Publicacion_Id = :publicacion_id 
            WHERE 
                ca.Clase_id = :clase_id
        ";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':publicacion_id', $publicacionId, PDO::PARAM_INT);
        $stmt->bindParam(':clase_id', $claseId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
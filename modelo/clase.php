<?php 
 class Clase { 
    private $pdo; 

    public function __construct($pdo) { 
        $this->pdo = $pdo; 
    } 

    public function getAllClasses() { 
        $stmt = $this->pdo->query("SELECT * FROM clases ORDER BY Fecha_creacion DESC"); 
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    } 
    //Inserta una nueva clase en la base de datos con el ID del maestro, nombre, código y descripción, registrando la fecha actual.
    public function agregarClase($nombre, $codigo, $descripcion, $maestro_id) { 
        $sql = "INSERT INTO clases (Maestro_id, Nombre, Codigo_clase, Descripcion, Fecha_creacion)  
                VALUES (:maestro_id, :nombre, :codigo, :descripcion, NOW())"; 
        $stmt = $this->pdo->prepare($sql); 
        return $stmt->execute([ 
            ':maestro_id' => $maestro_id, 
            ':nombre' => $nombre, 
            ':codigo' => $codigo, 
            ':descripcion' => $descripcion 
        ]); 
    } 
    //Obtiene el listado de clases creadas por un maestro específico.

    public function obtenerClasesPorMaestro($maestro_id) { 
        $stmt = $this->pdo->prepare("SELECT * FROM clases WHERE Maestro_id = :mid ORDER BY Id DESC"); 
        $stmt->execute([':mid' => $maestro_id]); 
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    } 

    /** * 
     * Elimina una clase por su ID, eliminando previamente todas las publicaciones asociadas (garantiza la integridad).
     * @param int
     * @return bool  
     */ 
    public function eliminarClase($id_clase) { 
        $sql = "DELETE FROM clases WHERE Id = :id_clase"; 
        $sql_pub = "DELETE FROM publicaciones WHERE Clase_Id = :id_clase";
        $stmt_pub = $this->pdo->prepare($sql_pub);
        $stmt_pub->bindValue(':id_clase', $id_clase, PDO::PARAM_INT);
        $stmt_pub->execute();

        try {
            $stmt = $this->pdo->prepare($sql); 
            $stmt->bindValue(':id_clase', $id_clase, PDO::PARAM_INT); 
            return $stmt->execute(); 
        } catch (PDOException $e) { 
            error_log("Error al eliminar la clase: " . $e->getMessage()); 
            return false; 
        } 
    } 
    //Cuenta el número total de estudiantes inscritos en una clase específica.
    public function contarEstudiantesPorClase($claseId) {
       
        $sql = "SELECT COUNT(Alumno_id) AS TotalEstudiantes 
                FROM inscripciones 
                WHERE Clase_id = :clase_id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':clase_id', $claseId, PDO::PARAM_INT);
        $stmt->execute();
        
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $resultado ? (int)$resultado['TotalEstudiantes'] : 0;
    }
    //Cuenta el número total de alumnos únicos inscritos en todas las clases de un maestro.
    public function contarAlumnosTotalesDelMaestro($maestroId) {

        $sql = "SELECT COUNT(DISTINCT i.Alumno_id) AS TotalAlumnos
                FROM inscripciones i
                JOIN clases c ON i.Clase_id = c.Id
                WHERE c.Maestro_id = :maestro_id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':maestro_id', $maestroId, PDO::PARAM_INT);
        $stmt->execute();
        
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        
        return $resultado ? (int)$resultado['TotalAlumnos'] : 0;
    }
    //Obtiene la información de las clases en las que está inscrito un alumno, incluyendo el nombre completo del maestro.
    public function obtenerClasesInscritasPorAlumno($alumno_id) {
        $sql = "
            SELECT 
                c.Id, 
                c.Nombre, 
                c.Codigo_clase, 
                c.Descripcion, 
                'Sin definir' AS Horario, 
                CONCAT(m.Nombre, ' ', m.Apellido) AS Maestro_Nombre
            FROM 
                inscripciones i
            JOIN 
                clases c ON i.Clase_id = c.Id
            JOIN
                maestros m ON c.Maestro_id = m.Id
            WHERE 
                i.Alumno_id = :alumno_id
        ";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':alumno_id', $alumno_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->error = "Error al obtener clases inscritas: " . $e->getMessage();
            error_log($this->error);
            return false;
        }
    }

    public function getError() {
        return $this->error;
    }
}
    
    

 
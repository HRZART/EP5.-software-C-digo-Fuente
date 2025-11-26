<?php

class Publicacion {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Crea una nueva publicación dentro de la clase en la base de datos.
     * @return int|false El ID de la nueva publicación o false si falla.
     */
    public function crearPublicacion($clase_id, $usuario_id, $titulo, $contenido, $fecha_entrega, $ia_recomendada) {
        $sql = "INSERT INTO publicaciones (Clase_Id, Usuario_Id, Titulo, Contenido, Fecha_entrega, IA_Recomendada)
         VALUES (:clase_id, :usuario_id, :titulo, :contenido, :fecha_entrega, :ia_recomendada)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':clase_id', $clase_id, PDO::PARAM_INT);
        $stmt->bindValue(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':contenido', $contenido, PDO::PARAM_STR);
        $stmt->bindValue(':fecha_entrega', $fecha_entrega, PDO::PARAM_STR);
        $stmt->bindValue(':ia_recomendada', $ia_recomendada, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }

    /**
     * Obtiene una publicación por su ID, con los datos del autor y de la clase.
     * @return array|false
     */
    public function obtenerPublicacionPorId($id) {
        $sql = "SELECT p.*, u.Nombre as Autor, c.Nombre as NombreClase FROM publicaciones p JOIN usuarios u 
        ON p.Usuario_Id = u.Id JOIN clases c ON p.Clase_Id = c.Id WHERE p.Id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene todas las publicaciones de una clase, agrupadas con sus archivos adjuntos.
     * @return array
     */
    public function obtenerPublicacionesPorClase($clase_id) {
        $sql = "SELECT p.*, a.Ruta, a.Nombre_original FROM publicaciones p LEFT JOIN archivos a ON p.Id = a.Publicacion_Id WHERE p.Clase_Id = :clase_id ORDER BY p.Fecha_publicacion DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':clase_id', $clase_id, PDO::PARAM_INT);
        $stmt->execute();
        $publicaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $publicaciones_agrupadas = [];
        foreach ($publicaciones as $pub) {
            $id = $pub['Id'];
            if (!isset($publicaciones_agrupadas[$id])) {
                $publicaciones_agrupadas[$id] = $pub;
                $publicaciones_agrupadas[$id]['archivos'] = [];
            }
            if ($pub['Ruta']) {
                $publicaciones_agrupadas[$id]['archivos'][] = ['Ruta' => $pub['Ruta'], 'Nombre_original' => $pub['Nombre_original']];
            }
        }
        return array_values($publicaciones_agrupadas);
    }
    /**
 * Elimina una publicación y sus archivos adjuntos de forma transaccional,
 * verificando que el usuario sea el propietario.
 *
 * @param int $id El ID de la publicación a eliminar.
 * @param int $usuario_id El ID del usuario que intenta eliminarla.
 * @return bool True si la eliminación fue exitosa, false en caso contrario.
 */
public function eliminarPublicacion($id, $usuario_id) {
 
    $this->pdo->beginTransaction();

    try {
       
        $sql_verify = "SELECT Usuario_Id FROM publicaciones WHERE Id = :id";
        $stmt_verify = $this->pdo->prepare($sql_verify);
        $stmt_verify->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt_verify->execute();
        $publicacion = $stmt_verify->fetch(PDO::FETCH_ASSOC);

       
        if (!$publicacion || $publicacion['Usuario_Id'] != $usuario_id) {
            $this->pdo->rollBack();
            return false; 
        }

        
        $sql_files = "DELETE FROM archivos WHERE Publicacion_Id = :id";
        $stmt_files = $this->pdo->prepare($sql_files);
        $stmt_files->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt_files->execute();
        
      
        $sql_pub = "DELETE FROM publicaciones WHERE Id = :id";
        $stmt_pub = $this->pdo->prepare($sql_pub);
        $stmt_pub->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt_pub->execute();

       
        $this->pdo->commit();
        return true;

    } catch (PDOException $e) {
        
        $this->pdo->rollBack();
        error_log("Error al eliminar la publicación: " . $e->getMessage());
        return false;
    }
}
    //Funcion para editar la publicacion 
    public function editarPublicacion($id, $usuario_id, $titulo, $contenido, $fecha_entrega, $ia_recomendada) {
        
        // 1. Verificar si el usuario es el propietario de la publicación.
        $sql_verify = "SELECT Usuario_Id FROM publicaciones WHERE Id = :id";
        $stmt_verify = $this->pdo->prepare($sql_verify);
        $stmt_verify->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt_verify->execute();
        $publicacion = $stmt_verify->fetch(PDO::FETCH_ASSOC);

        if (!$publicacion || $publicacion['Usuario_Id'] != $usuario_id) {
            // El usuario no es el propietario o la publicación no existe
            return false; 
        }

        // 2. Construir y ejecutar la consulta de actualización.
        $sql = "UPDATE publicaciones 
                SET Titulo = :titulo, 
                    Contenido = :contenido, 
                    Fecha_entrega = :fecha_entrega, 
                    IA_Recomendada = :ia_recomendada 
                WHERE Id = :id";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
            $stmt->bindValue(':contenido', $contenido, PDO::PARAM_STR);
            // Manejar la fecha de entrega como NULL si es vacía
            $stmt->bindValue(':fecha_entrega', empty($fecha_entrega) ? null : $fecha_entrega, 
            empty($fecha_entrega) ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindValue(':ia_recomendada', $ia_recomendada, PDO::PARAM_STR);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log("Error al editar la publicación: " . $e->getMessage());
            return false;
        }
    }
    //Funcion para obtener la IA dependiendo la publicacion     
    public function obtenerPublicacionesPorClaseConIA($clase_id, $alumno_id = null) {
    // Subconsulta para la fecha de entrega (si aplica)
    $subconsulta_entrega = $alumno_id 
        ? "(SELECT et.Fecha_Entrega 
            FROM entregas_tareas et 
            WHERE et.Publicacion_Id = p.Id 
              AND et.Alumno_Id = :alumno_id)"
        : "NULL";

    // Consulta principal con JOIN a herramientas_ia
    $sql = "
    SELECT 
        p.*, 
        ia.Nombre AS Nombre_IA_Recomendada,
        ia.URL AS URL_IA_Recomendada, 
        $subconsulta_entrega AS Fecha_Entrega_Alumno
    FROM publicaciones p
    LEFT JOIN herramientas_ia ia ON p.IA_Recomendada = ia.Id
    WHERE p.Clase_Id = :clase_id
    ORDER BY p.Fecha_publicacion DESC
";

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':clase_id', $clase_id, PDO::PARAM_INT);
    if ($alumno_id) {
        $stmt->bindValue(':alumno_id', $alumno_id, PDO::PARAM_INT);
    }
    $stmt->execute();
    $publicaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Agregar los archivos adjuntos
    foreach ($publicaciones as &$pub) {
        $stmt_archivos = $this->pdo->prepare("SELECT Nombre_original, Ruta FROM archivos WHERE
         Publicacion_Id = ?");
        $stmt_archivos->execute([$pub['Id']]);
        $pub['archivos'] = $stmt_archivos->fetchAll(PDO::FETCH_ASSOC);
    }

    return $publicaciones;
}

   
}
<?php

class Calificaciones {
    private PDO $db; 
    private $tabla = 'puntuaciones'; 

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    //Funcion para guardar la puntuacion obtenida por los usuarios , ya sea maestro o alumno

    public function guardarPuntuacion($herramienta_id, $usuario_id, $rol, $puntuacion, $comentario): array {
        try {
            if (!is_numeric($herramienta_id) || !is_numeric($usuario_id) || $herramienta_id <= 0 || $usuario_id <= 0) {
                 return ['error' => 'ID de herramienta o usuario inválido.'];
            }
            // Verifica si es alumno o maestro el que recibe la calificacion 
            $campo_usuario = ($rol === 'alumno') ? 'Alumno_Id' : (($rol === 'maestro') ? 'Maestro_Id' : null);
            $campo_nulo = ($rol === 'alumno') ? 'Maestro_Id' : 'Alumno_Id';

            if (!$campo_usuario) {
                return ['error' => 'Rol de usuario inválido.'];
            }

            $sqlCheck = "SELECT COUNT(*) FROM {$this->tabla} 
                         WHERE Herramienta_Id = :hid AND {$campo_usuario} = :uid";
            
            $stmtCheck = $this->db->prepare($sqlCheck);
            $stmtCheck->execute([':hid' => $herramienta_id, ':uid' => $usuario_id]);
            $existe = (int)$stmtCheck->fetchColumn() > 0;

            if ($existe) {
                $query = "UPDATE {$this->tabla}
                          SET Puntuacion = :punt, Comentario = :coment, Fecha_puntuacion = NOW()
                          WHERE Herramienta_Id = :hid AND {$campo_usuario} = :uid";
                
                $stmt = $this->db->prepare($query);
                $success = $stmt->execute([
                    ':punt' => $puntuacion,
                    ':coment' => $comentario,
                    ':hid' => $herramienta_id,
                    ':uid' => $usuario_id
                ]);
                // mensaje en caso de que pase un error 

                if ($success) {
                    return ['status' => 'updated'];
                } else {
                    return ['error' => 'Error al actualizar la calificación existente.'];
                }

            } else {
                // si no , inserta la calificacion 
                $query = "INSERT INTO {$this->tabla} (Herramienta_Id, {$campo_usuario}, {$campo_nulo}, Puntuacion, Comentario, Fecha_puntuacion)
                          VALUES (:hid, :uid, NULL, :punt, :coment, NOW())";

                $stmt = $this->db->prepare($query);
                $success = $stmt->execute([
                    ':hid' => $herramienta_id,
                    ':uid' => $usuario_id,
                    ':punt' => $puntuacion,
                    ':coment' => $comentario
                ]);

                if ($success) {
                    return ['status' => 'inserted'];
                } else {
                    return ['error' => 'Error al ejecutar la consulta de guardado.'];
                }
            }
        } catch (PDOException $e) {
            return ['error' => "Error de BD al guardar/actualizar: " . $e->getMessage()];
        }
    }
    //Funcion para obtener el promedio total de la herramienta 
    //Dependiendo de su valoracion hace el calculo 
    
    public function obtenerPromedioYTotal($herramienta_id) {
        if (!is_numeric($herramienta_id) || $herramienta_id <= 0) return ['promedio' => 0.0, 'total' => 0];
        
        $query = "SELECT ROUND(AVG(Puntuacion), 1) AS promedio, COUNT(*) AS total
                  FROM {$this->tabla} WHERE Herramienta_Id = :hid";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':hid' => $herramienta_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $result['promedio'] = (float)($result['promedio'] ?? 0.0);
        $result['total'] = (int)($result['total'] ?? 0);
        return $result;
    }

    //Funcion para obtener la reseña de cada herramienta , comentario , calificacion y quien la hizo 

    public function obtenerResenas($herramienta_id) {
        if (!is_numeric($herramienta_id) || $herramienta_id <= 0) return [];
        
        $query = "SELECT Id, Alumno_Id, Maestro_Id, Puntuacion, Comentario, Fecha_puntuacion
                  FROM {$this->tabla}
                  WHERE Herramienta_Id = :hid
                  ORDER BY Fecha_puntuacion DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':hid' => $herramienta_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    /**
     * funcion para Limpia y normaliza texto (quita acentos, espacios extra y pone primera letra mayúscula)
     */
    private function normalizarTexto(string $texto): string {
        $texto = trim($texto);
        $texto = mb_strtolower($texto, 'UTF-8');
        $texto = preg_replace('/\s+/', ' ', $texto); // Quita espacios múltiples
        // Quita acentos
        $texto = strtr($texto, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
            'ñ' => 'n', 'Ñ' => 'n'
        ]);
        // Pone la primera letra mayúscula
        return ucfirst($texto);
    }
    

    /**
     * Busca el ID de la herramienta comparando por nombre (ignorando acentos y mayúsculas)
     */
    private function obtenerHerramientaPorNombre(string $nombre): ?int {
        $nombreNormalizado = $this->normalizarTexto($nombre);
        $sql = "SELECT Id FROM herramientas_ia WHERE LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(Nombre, 'á', 'a'), 
        'é', 'e'), 'í', 'i'), 'ó', 'o'), 'ú', 'u')) = LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(:nombre, 'á', 'a'),
         'é', 'e'), 'í', 'i'), 'ó', 'o'), 'ú', 'u')) LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':nombre' => $nombreNormalizado]);
        $id = $stmt->fetchColumn();
        return $id ? (int)$id : null;
    }

    /**
     * Guarda una calificación proveniente del formulario (sin usuario, solo por nombre)
     */
    public function guardarDesdeFormulario($nombre, $puntuacion, $comentario = '', $evaluador = ''): array {
        try {
            if (!$nombre || !$puntuacion) {
                return ['error' => 'Faltan parámetros: nombre o puntuación.'];
            }

            $herramientaId = $this->obtenerHerramientaPorNombre($nombre);
            if (!$herramientaId) {
                return ['error' => "No se encontró la herramienta con nombre '$nombre'."];
            }

            $sql = "INSERT INTO {$this->tabla} (Herramienta_Id, Alumno_Id, Maestro_Id, Puntuacion, Comentario, Fecha_puntuacion)
                    VALUES (:hid, NULL, NULL, :punt, :coment, NOW())";

            $stmt = $this->db->prepare($sql);
            $exito = $stmt->execute([
                ':hid' => $herramientaId,
                ':punt' => $puntuacion,
                ':coment' => $comentario . ($evaluador ? " | Evaluador: $evaluador" : '')
            ]);

            return $exito
                ? ['status' => 'inserted', 'herramienta_id' => $herramientaId]
                : ['error' => 'Error al insertar la calificación.'];

        } catch (PDOException $e) {
            return ['error' => "Error BD: " . $e->getMessage()];
        }
    }
    /**
     * Obtiene el top de herramientas IA basado en la puntuación promedio y el número de reseñas.
     * * @param int $limit Número de resultados a retornar (por defecto 4).
     * @return array Una lista de las mejores herramientas con su promedio y total de reseñas.
     */
    public function obtenerTopIAs(int $limit = 4): array {
        try {
            $query = "
                SELECT
                    h.Id AS Herramienta_Id,
                    h.Nombre,
                    ROUND(AVG(p.Puntuacion), 1) AS promedio,
                    COUNT(p.Id) AS total_resenas
                FROM
                    {$this->tabla} p
                INNER JOIN
                    herramientas_ia h ON p.Herramienta_Id = h.Id
                GROUP BY
                    h.Id, h.Nombre
                HAVING 
                    COUNT(p.Id) > 0  /* Asegura que solo se muestren herramientas con al menos 1 reseña */
                ORDER BY
                    promedio DESC, 
                    total_resenas DESC
                LIMIT :limit
            ";

            $stmt = $this->db->prepare($query);
            // Usamos bindValue para asegurar que el límite es tratado como un entero en la consulta
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT); 
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            // En caso de error de conexión o consulta
            error_log("Error al obtener el Top IAs: " . $e->getMessage());
            return ['error' => "Error de BD al obtener el Top IAs."];
        }
    }


    /**
     * Edita una puntuación/reseña existente por su ID.
     * Útil para que los usuarios editen su propia reseña o para moderación.
     */
    public function editarPuntuacion(int $id_puntuacion, int $puntuacion, string $comentario = ''): array {
        if (!is_numeric($id_puntuacion) || $id_puntuacion <= 0) {
            return ['error' => 'ID de puntuación inválido.'];
        }
        
        try {
            $query = "UPDATE {$this->tabla}
                      SET Puntuacion = :punt, Comentario = :coment, Fecha_puntuacion = NOW()
                      WHERE Id = :id_punt";
            
            $stmt = $this->db->prepare($query);
            $success = $stmt->execute([
                ':punt' => $puntuacion,
                ':coment' => $comentario,
                ':id_punt' => $id_puntuacion
            ]);

            if ($success) {
                // Comprobar si realmente se modificó alguna fila
                if ($stmt->rowCount() > 0) {
                    return ['status' => 'updated'];
                } else {
                    // Si el ID existe, pero los datos eran iguales, o si el ID no existe
                    return ['error' => 'No se encontró la reseña con ese ID o no hubo cambios.'];
                }
            } else {
                return ['error' => 'Error al ejecutar la consulta de edición.'];
            }

        } catch (PDOException $e) {
            return ['error' => "Error de BD al editar: " . $e->getMessage()];
        }
    }

    /**
     * Elimina una puntuación/reseña por su ID.
     * Útil para moderación o para que el usuario elimine su reseña.
     */
    public function eliminarPuntuacion(int $id_puntuacion): array {
        if (!is_numeric($id_puntuacion) || $id_puntuacion <= 0) {
            return ['error' => 'ID de puntuación inválido.'];
        }
        
        try {
            $query = "DELETE FROM {$this->tabla} WHERE Id = :id_punt";
            
            $stmt = $this->db->prepare($query);
            $success = $stmt->execute([':id_punt' => $id_puntuacion]);

            if ($success) {
                // Comprobar si realmente se eliminó alguna fila
                if ($stmt->rowCount() > 0) {
                    return ['status' => 'deleted'];
                } else {
                    return ['error' => 'No se encontró la reseña con ese ID para eliminar.'];
                }
            } else {
                return ['error' => 'Error al ejecutar la consulta de eliminación.'];
            }

        } catch (PDOException $e) {
            return ['error' => "Error de BD al eliminar: " . $e->getMessage()];
        }
    }
    
/**
     * Obtiene el top de herramientas IA con toda la metadata (descripción, URL, logo y categoría).
     * Es una nueva función dedicada para las recomendaciones.
     * @param int $limit Número de resultados a retornar (por defecto 4).
     * @return array Una lista de las mejores herramientas con todos los datos necesarios.
     */
    public function TopIaRecomendadas(int $limit = 20): array {
        try {
            // Consulta SQL limpia y verificada
            $query = "
                SELECT
                    h.Id AS Herramienta_Id,
                    h.Nombre,
                    h.Descripcion, 
                    h.URL, 
                    h.Logo_URL, 
                    c.Nombre AS Nombre_Categoria,
                    ROUND(AVG(p.Puntuacion), 1) AS promedio,
                    COUNT(p.Id) AS total_resenas
                FROM
                    {$this->tabla} p
                INNER JOIN
                    herramientas_ia h ON p.Herramienta_Id = h.Id
                INNER JOIN
                    categorias_ia c ON h.Categoria_Id = c.Id
                GROUP BY
                    h.Id, h.Nombre, h.Descripcion, h.URL, h.Logo_URL, c.Nombre
                HAVING 
                    COUNT(p.Id) > 0 
                ORDER BY
                    promedio DESC, 
                    total_resenas DESC
                LIMIT :limit
            ";

            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT); 
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error al obtener el Top IAs con Metadata: " . $e->getMessage());
            return ['error' => "Error de BD al obtener el Top IAs con Metadata. Mensaje: " . $e->getMessage()];
        }
    }
    public function obtenerResenasConDetallesParaModeracion() {
    $query = "
        SELECT
            p.Id,
            h.Nombre AS Nombre_Herramienta,
            CASE 
                WHEN p.Alumno_Id IS NOT NULL THEN 'Alumno ' || p.Alumno_Id
                WHEN p.Maestro_Id IS NOT NULL THEN 'Maestro ' || p.Maestro_Id
                ELSE 'Formulario Anónimo'
            END AS Usuario_Tipo_ID,
            p.Puntuacion,
            p.Comentario,
            p.Fecha_puntuacion
        FROM
            {$this->tabla} p
        INNER JOIN
            herramientas_ia h ON p.Herramienta_Id = h.Id
        ORDER BY
            p.Fecha_puntuacion DESC";

    $stmt = $this->db->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    /**
     * Obtiene una reseña específica con detalles de la herramienta y el usuario.
     * @param int $id El ID de la reseña.
     * @return array|false Un array asociativo con los detalles de la reseña, o false si no se encuentra.
     */
    public function obtenerResenaConDetallesPorId(int $id)
    {
        $query = "
            SELECT
                p.Id, p.Herramienta_Id, p.Puntuacion, p.Comentario, p.Fecha_puntuacion,
                h.Nombre AS Nombre_Herramienta,
                CASE 
                    WHEN p.Alumno_Id IS NOT NULL THEN CONCAT('Alumno ', p.Alumno_Id)
                    WHEN p.Maestro_Id IS NOT NULL THEN CONCAT('Maestro ', p.Maestro_Id)
                    ELSE 'Usuario Anónimo'
                END AS Usuario_Tipo_ID
            FROM
                puntuaciones p
            INNER JOIN
                herramientas_ia h ON p.Herramienta_Id = h.Id
            WHERE p.Id = :id
            LIMIT 1";

        try {
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC); // Devuelve un array con los datos o false
        } catch (PDOException $e) {
            // Manejo de error si la consulta falla
            error_log("Error al obtener reseña por ID: " . $e->getMessage());
            return false;
        }
    }



}
<?php
require_once __DIR__ . '/../Configuracion/conexion.php';

class PublicacionModelo {

    private $db;

    public function __construct() {
        $this->db = conectar(); 
    }

   //Funcion para crear una publicacion dentro del foro 
    public function crearPublicacion($titulo, $contenido, $autorTipo, $autorId, $imagenRuta = null) {
        $sql = "INSERT INTO foro_publicaciones (Titulo, Contenido, Autor_Tipo, Autor_Id, Imagen_Ruta) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        try {
            
            return $stmt->execute([$titulo, $contenido, $autorTipo, $autorId, $imagenRuta]);
        } catch (PDOException $e) {
            error_log("Error al crear publicación: " . $e->getMessage());
            return false;
        }
    }

    //Funcion para obtener todas las publicaciones de la base de datos 
    public function obtenerPublicaciones() {
        if ($this->db === null) {
            error_log("Error: Conexión a DB fallida en PublicacionModelo.");
            return [];
        }

        $sql = "SELECT 
                  fp.Id, 
                  fp.Titulo, 
                  fp.Autor_Tipo,
                  DATE(fp.Fecha_publicacion) AS Fecha_Publicacion,
                  fp.Visitas AS Vistas,
                  (SELECT COUNT(fc.ID) FROM foro_comentarios fc WHERE fc.Publicacion_Id = fp.Id) AS Respuestas,
                  CASE fp.Autor_Tipo
                      WHEN 'Alumno' THEN (SELECT CONCAT(Nombre, ' ', Apellido) FROM alumnos WHERE Id = fp.Autor_Id)
                      WHEN 'Maestro' THEN (SELECT CONCAT(Nombre, ' ', Apellido) FROM maestros WHERE Id = fp.Autor_Id)
                      WHEN 'Admin' THEN 'Administrador'
                      ELSE 'Usuario Anónimo'
                  END AS Autor_Nombre 
                FROM foro_publicaciones fp
                ORDER BY fp.Fecha_publicacion DESC 
                LIMIT 0, 25";

        try {
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al obtener publicaciones: " . $e->getMessage());
            return [];
        }
    }

  //Funcion para obtener las publicaciones por ID
    public function obtenerPublicacionPorId($publicacionId) {
        if ($this->db === null) {
            error_log(" Error: Conexión a DB fallida en PublicacionModelo.");
            return null;
        }

        // 1. Obtener la publicación principal 
        $sql_pub = "SELECT 
                        fp.*, 
                        fp.Imagen_Ruta, 
                        DATE(fp.Fecha_publicacion) AS Fecha_Publicacion,
                        CASE fp.Autor_Tipo
                            WHEN 'Alumno' THEN (SELECT CONCAT(Nombre, ' ', Apellido) FROM alumnos WHERE Id = fp.Autor_Id)
                            WHEN 'Maestro' THEN (SELECT CONCAT(Nombre, ' ', Apellido) FROM maestros WHERE Id = fp.Autor_Id)
                            WHEN 'Admin' THEN 'Administrador'
                            ELSE 'Usuario Anónimo'
                        END AS Autor_Nombre,
                        (SELECT COUNT(fc.ID) FROM foro_comentarios fc WHERE fc.Publicacion_Id = fp.Id) AS Respuestas
                    FROM foro_publicaciones fp
                    WHERE fp.Id = ?";
        
        try {
            $stmt_pub = $this->db->prepare($sql_pub);
            $stmt_pub->execute([$publicacionId]);
            $publicacion = $stmt_pub->fetch(PDO::FETCH_OBJ);

            if (!$publicacion) {
                return null;
            }

            // 2. Incrementar contador de visitas
            $this->incrementarVisitas($publicacionId); 
            
            // 3. Obtener los comentarios 
            $sql_com = "SELECT 
                            fc.ID,                            
                            fc.Comentario_Padre_Id,        
                            fc.Contenido, 
                            DATE_FORMAT(fc.Fecha_Comentario, '%Y-%m-%d %H:%i') AS Fecha_Comentario,
                            fc.Autor_Tipo,
                            fc.Imagen_Ruta, 
                            CASE fc.Autor_Tipo
                                WHEN 'Alumno' THEN (SELECT CONCAT(Nombre, ' ', Apellido) FROM alumnos WHERE Id = fc.Autor_Id)
                                WHEN 'Maestro' THEN (SELECT CONCAT(Nombre, ' ', Apellido) FROM maestros WHERE Id = fc.Autor_Id)
                                WHEN 'Admin' THEN 'Administrador'
                                ELSE 'Usuario Anónimo'
                            END AS Autor_Nombre
                        FROM foro_comentarios fc
                        WHERE fc.Publicacion_Id = ?
                        ORDER BY fc.Fecha_Comentario ASC"; // El orden por fecha para generar el arbol en comentarios 
            
            $stmt_com = $this->db->prepare($sql_com);
            $stmt_com->execute([$publicacionId]);
            $comentarios = $stmt_com->fetchAll(PDO::FETCH_OBJ);

            $publicacion->Comentarios = $comentarios;
            return $publicacion;

        } catch (PDOException $e) {
            error_log("Error en obtenerPublicacionPorId: " . $e->getMessage());
            return null;
        }
    }

    private function incrementarVisitas($publicacionId) {
        $sql = "UPDATE foro_publicaciones SET Visitas = Visitas + 1 WHERE Id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$publicacionId]);
    }

    /**
    * Inserta un nuevo comentario en la tabla foro_comentarios usando PDO.
    * @param int $publicacion_id ID de la publicación padre.
    * @param int|null $comentario_padre_id ID del comentario padre (NULL si es de nivel 1).
    * @param string $contenido Contenido del comentario.
    * @param string $autor_tipo Tipo de usuario ('Alumno', 'Maestro', 'Admin').
    * @param int $autor_id ID del usuario comentador.
    * @param string|null $imagen_ruta Ruta de la imagen (opcional).
    * @return bool True si la inserción fue exitosa.
    */
    public function crearComentario($publicacion_id, $comentario_padre_id, $contenido, $autor_tipo, $autor_id, $imagen_ruta = null) {
       
        if ($this->db === null) {
            error_log(" Error en crearComentario: Conexión a DB fallida.");
            return false;
        }

        try {
            $sql = "INSERT INTO foro_comentarios 
                    (Publicacion_Id, Comentario_Padre_Id, Contenido, Imagen_Ruta, Autor_Tipo, Autor_Id)
                    VALUES (?, ?, ?, ?, ?, ?)"; 
            
           
            $stmt = $this->db->prepare($sql);
            
            
            $parametros = [
                $publicacion_id, 
                $comentario_padre_id, 
                $contenido, 
                $imagen_ruta, 
                $autor_tipo, 
                $autor_id
            ];
            
            return $stmt->execute($parametros);

        } catch (PDOException $e) { 
            
            error_log("Error al crear comentario (PDO): " . $e->getMessage());
            return false;
        }
    }/**
     * Obtiene una lista de las publicaciones con más visitas, útil para reportes.
     * @param int $limite El número máximo de publicaciones a devolver.
     */
    public function obtenerPublicacionesMasVistas($limite = 10) {
        if ($this->db === null) {
            error_log(" Error: Conexión a DB fallida en PublicacionModelo.");
            return [];
        }

        $sql = "SELECT 
                    fp.Id, 
                    fp.Titulo, 
                    fp.Autor_Tipo,
                    DATE(fp.Fecha_publicacion) AS Fecha_Publicacion,
                    fp.Visitas AS Vistas,
                    (SELECT COUNT(fc.ID) FROM foro_comentarios fc WHERE fc.Publicacion_Id = fp.Id) AS Respuestas,
                    CASE fp.Autor_Tipo
                        WHEN 'Alumno' THEN (SELECT CONCAT(Nombre, ' ', Apellido) FROM alumnos WHERE Id = fp.Autor_Id)
                        WHEN 'Maestro' THEN (SELECT CONCAT(Nombre, ' ', Apellido) FROM maestros WHERE Id = fp.Autor_Id)
                        WHEN 'Admin' THEN 'Administrador'
                        ELSE 'Usuario Anónimo'
                    END AS Autor_Nombre 
                FROM foro_publicaciones fp
                ORDER BY fp.Visitas DESC 
                LIMIT 0, {$limite}";

        try {
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al obtener publicaciones más vistas: " . $e->getMessage());
            return [];
        }
    
    }/**
     * Actualiza el título, contenido e imagen de una publicación existente.
     * @param int $id ID de la publicación a actualizar.
     * @param string $titulo Nuevo título.
     * @param string $contenido Nuevo contenido.
     * @param string|null $imagenRuta Nueva ruta de imagen (NULL si no se cambia).
     * @return bool True si la actualización fue exitosa.
     */
    public function actualizarPublicacion($id, $titulo, $contenido, $imagenRuta = null) {
        if ($this->db === null) {
            error_log(" Error en actualizarPublicacion: Conexión a DB fallida.");
            return false;
        }

        try {
            // Se utiliza una consulta condicional para actualizar la ruta de la imagen solo si se proporciona
            if ($imagenRuta !== null) {
                $sql = "UPDATE foro_publicaciones 
                        SET Titulo = ?, Contenido = ?, Imagen_Ruta = ? 
                        WHERE Id = ?";
                $parametros = [$titulo, $contenido, $imagenRuta, $id];
            } else {
                // Si la ruta de la imagen es NULL, solo actualiza Título y Contenido
                $sql = "UPDATE foro_publicaciones 
                        SET Titulo = ?, Contenido = ? 
                        WHERE Id = ?";
                $parametros = [$titulo, $contenido, $id];
            }

            $stmt = $this->db->prepare($sql);
            return $stmt->execute($parametros);

        } catch (PDOException $e) {
            error_log("Error al actualizar publicación (ID: {$id}): " . $e->getMessage());
            return false;
        }
    }



    /**
     * Elimina una publicación y sus comentarios asociados de la base de datos.
     * Se recomienda usar transacciones para asegurar que ambas operaciones se completen.
     * @param int $id ID de la publicación a eliminar.
     * @return bool True si la eliminación fue exitosa.
     */
    public function eliminarPublicacion($id) {
        if ($this->db === null) {
            error_log(" Error en eliminarPublicacion: Conexión a DB fallida.");
            return false;
        }
        
        try {
            // Iniciar transacción para asegurar atomicidad
            $this->db->beginTransaction();

            // 1. Eliminar todos los comentarios relacionados con la publicación
            $sql_comentarios = "DELETE FROM foro_comentarios WHERE Publicacion_Id = ?";
            $stmt_comentarios = $this->db->prepare($sql_comentarios);
            $stmt_comentarios->execute([$id]);

            // 2. Eliminar la publicación principal
            $sql_publicacion = "DELETE FROM foro_publicaciones WHERE Id = ?";
            $stmt_publicacion = $this->db->prepare($sql_publicacion);
            $resultado = $stmt_publicacion->execute([$id]);

            // 3. Confirmar la transacción
            $this->db->commit();

            return $resultado;

        } catch (PDOException $e) {
            // Si algo falla, hacer rollback
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log("Error al eliminar publicación y comentarios asociados (ID: {$id}): " . $e->getMessage());
            return false;
        }
    }
}
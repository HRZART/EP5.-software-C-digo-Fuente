<?php

require_once __DIR__ . '/../Configuracion/conexion.php';

class CategoriaIA {
    private $pdo;

    public function __construct() {

        $this->pdo = conectar(); 
    }

    //Funcion para obtener las categorias de la tabla 
    public function getCategorias(): array {
        $sql = "SELECT Id, Nombre, Descripcion FROM categorias_ia ORDER BY Nombre ASC";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al consultar categorias_ia: " . $e->getMessage());
            return [];
        }
    }
    //Funcion para obtener la categoria mediante el id , esto para saber cual eliminar o modificar 


    public function getCategoriaPorId(int $categoriaId): ?array {
        $sql = "SELECT Id, Nombre, Descripcion FROM categorias_ia WHERE Id = :id";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $categoriaId, PDO::PARAM_INT);
            $stmt->execute();
            $categoria = $stmt->fetch(PDO::FETCH_ASSOC);
           
            return $categoria ?: null; 
        } catch (PDOException $e) {
            error_log("Error al consultar categoría por ID: " . $e->getMessage());
            return null;
        }
    }
    


public function getHerramientasPorId(int $categoriaId): array {
    $sql = "SELECT 
                h.Id AS ID_Herramienta, 
                h.Nombre, 
                h.Descripcion, 
                h.URL, 
                h.Costo, 
                h.Logo_URL,
                
                COALESCE(AVG(v.Puntuacion), 0) AS Promedio_Estrellas, 
                COUNT(v.Puntuacion) AS Total_Valoraciones
            FROM herramientas_ia h
            
            LEFT JOIN valoraciones v ON h.Id = v.Herramienta_Id 
            WHERE h.Categoria_Id = :id 
            GROUP BY h.Id, h.Nombre, h.Descripcion, h.URL, h.Costo, h.Logo_URL 
            ORDER BY h.Nombre ASC";
            
    try {
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $categoriaId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    } catch (PDOException $e) {
        error_log("Error al consultar herramientas por ID de categoría (en CategoriaIA): " . $e->getMessage());
        return [];
    }
}
//Funcion para crear una nueva categorua , solo la ejecuta el administrador 
public function crearCategoria(string $nombre, ?string $descripcion, string $creadoPor): bool {
        $sql = "INSERT INTO categorias_ia (Nombre, Descripcion, Creado_por) VALUES (:nombre, :descripcion, :creado_por)";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':nombre', $nombre);
            // PDO::PARAM_STR para ambos, ya que PDO maneja NULL si la variable $descripcion es null
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->bindParam(':creado_por', $creadoPor);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al crear categoría: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza un registro de categoría existente.
     */
    public function editarCategoria(int $id, string $nombre, ?string $descripcion): bool {
        $sql = "UPDATE categorias_ia SET Nombre = :nombre, Descripcion = :descripcion WHERE Id = :id";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
           
            if ($e->getCode() == '23000') {
                error_log("Violación de clave única al editar categoría ID $id: " . $e->getMessage());
                
            }
            error_log("Error al editar categoría: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina un registro de categoría por ID.
     */
    public function eliminarCategoria(int $id): bool {
        $sql = "DELETE FROM categorias_ia WHERE Id = :id";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al eliminar categoría: " . $e->getMessage());
            return false;
        }
    }
    


}
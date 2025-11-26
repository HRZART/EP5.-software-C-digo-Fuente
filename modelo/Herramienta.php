<?php


require_once __DIR__ . '/../Configuracion/conexion.php';

class Herramienta {
    private $db;
    private $table_name = "herramientas_ia";

    public $Id;
    public $Categoria_Id;
    public $Nombre;
    public $Descripcion;
    public $URL;
    public $Costo;
    public $Fecha_adicion;
    public $Creado_por;
    public $Logo_URL;

    public function __construct($db) {
        $this->db = $db;
    }
    //Funcion para obtener todas las erramientas de la tabla herramientaa_ia

    public function obtenerTodas(): array {
        $query = "SELECT 
                    h.Id, 
                    h.Nombre, 
                    h.Descripcion, 
                    h.URL, 
                    h.Costo, 
                    h.Fecha_adicion, 
                    h.Creado_por, 
                    h.Logo_URL,  
                    c.Nombre AS Nombre_Categoria 
                  FROM " . $this->table_name . " h
                  LEFT JOIN categorias_ia c ON h.Categoria_Id = c.Id 
                  ORDER BY h.Id DESC";
        try {
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener herramientas: " . $e->getMessage());
            return [];
        }
    }
    //funcion para obtener el total de herramientas , en la tabla 
    public function getTotalHerramientas(): int {
    
    $query = "SELECT COUNT(Id) AS total FROM " . $this->table_name;
    
    try {
       
        $stmt = $this->db->query($query);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        
        return (int)($result['total'] ?? 0); 
    } catch (PDOException $e) {
        error_log("Error al obtener el total de herramientas: " . $e->getMessage());
        return 0;
    }
}

//Funcion para obtener todas las herramamientas dependiendo del catalogo al que pertenecen

public function obtenerPorCategoriaId(int $categoriaId): array {
    $query = "SELECT 
                  h.Id, 
                  h.Nombre, 
                  h.Descripcion, 
                  h.URL, 
                  h.Costo, 
                  h.Logo_URL,  
                  c.Nombre AS Nombre_Categoria,
                
                  COALESCE(ROUND(AVG(p.Puntuacion), 1), 0.0) AS Promedio_Estrellas, 
                  COUNT(p.Id) AS Total_Valoraciones
              FROM " . $this->table_name . " h
              INNER JOIN categorias_ia c ON h.Categoria_Id = c.Id 
              -- LEFT JOIN para incluir herramientas sin puntuaciones --
              LEFT JOIN puntuaciones p ON h.Id = p.Herramienta_Id 
              WHERE h.Categoria_Id = :categoriaId
              GROUP BY h.Id, h.Nombre, h.Descripcion, h.URL, h.Costo, h.Logo_URL, c.Nombre
              ORDER BY h.Nombre ASC";

    try {
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':categoriaId', $categoriaId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error al obtener herramientas por ID de categoría (con puntuaciones): " . $e->getMessage());
        return [];
    }
}

     public function obtenerPorNombreCategoria(string $nombreCategoria): array {
        
        $query = "SELECT 
                      h.Id, 
                      h.Nombre, 
                      h.Descripcion, 
                      h.URL AS Link, 
                      h.Costo, 
                      h.Logo_URL,  
                      c.Nombre AS Nombre_Categoria 
                    FROM " . $this->table_name . " h
                    INNER JOIN categorias_ia c ON h.Categoria_Id = c.Id 
                    WHERE c.Nombre = :nombreCategoria 
                    ORDER BY h.Nombre ASC";

        try {
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nombreCategoria', $nombreCategoria, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener herramientas por categoría: " . $e->getMessage());
            return [];
        }
    }



//Funcion para crear una nueva herramienta la cual solo puede hacer el administrador 
// se incluye el directorio donde se guardar el archivo , en este caso del logo 
public function crear(): bool {
    if (!$this->Categoria_Id) {
        throw new Exception("Debe especificar una categoría válida");
    }

    $query = "INSERT INTO " . $this->table_name . " 
              (Categoria_Id, Nombre, Descripcion, URL, Costo, Creado_por, Logo_URL) 
              VALUES (:categoria_id, :nombre, :descripcion, :url, :costo, :creado_por, :logo_url)";
    $stmt = $this->db->prepare($query);

    
    $this->Categoria_Id = htmlspecialchars(strip_tags($this->Categoria_Id));
    $this->Nombre = htmlspecialchars(strip_tags($this->Nombre));
    $this->Descripcion = htmlspecialchars(strip_tags($this->Descripcion));
    $this->URL = htmlspecialchars(strip_tags($this->URL));
    $this->Costo = htmlspecialchars(strip_tags($this->Costo));
    $this->Creado_por = htmlspecialchars(strip_tags($this->Creado_por));
    $this->Logo_URL = htmlspecialchars(strip_tags($this->Logo_URL));
    //Ruta del archivo a guardar 

    $PROJECT_ROOT_URL = '/Proyecto_Estancia_ll/'; 

    if (!empty($this->Logo_URL) && strpos($this->Logo_URL, 'uploads/') === 0) {

        $this->Logo_URL = $PROJECT_ROOT_URL . $this->Logo_URL;
    } 


    $stmt->bindParam(":categoria_id", $this->Categoria_Id);
    $stmt->bindParam(":nombre", $this->Nombre);
    $stmt->bindParam(":descripcion", $this->Descripcion);
    $stmt->bindParam(":url", $this->URL);
    $stmt->bindParam(":costo", $this->Costo);
    $stmt->bindParam(":creado_por", $this->Creado_por);
    $stmt->bindParam(":logo_url", $this->Logo_URL); 

    try {
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error al crear herramienta: " . implode(":", $stmt->errorInfo()));
        return false;
    }
}
    //Funcion para editar una herramienta , en este caso la foto  , el nombre etc 

    public function actualizar(): bool {
        if (!$this->Id) {
            throw new Exception("Debe especificar un ID válido para actualizar");
        }

        $query = "UPDATE " . $this->table_name . "
                  SET Categoria_Id = :categoria_id, 
                      Nombre = :nombre, 
                      Descripcion = :descripcion, 
                      URL = :url, 
                      Costo = :costo,
                      Logo_URL = :logo_url 
                  WHERE Id = :id";
        $stmt = $this->db->prepare($query);

      
        $this->Id = htmlspecialchars(strip_tags($this->Id));
        $this->Categoria_Id = htmlspecialchars(strip_tags($this->Categoria_Id));
        $this->Nombre = htmlspecialchars(strip_tags($this->Nombre));
        $this->Descripcion = htmlspecialchars(strip_tags($this->Descripcion));
        $this->URL = htmlspecialchars(strip_tags($this->URL));
        $this->Costo = htmlspecialchars(strip_tags($this->Costo));
        $this->Logo_URL = htmlspecialchars(strip_tags($this->Logo_URL));

        $stmt->bindParam(":id", $this->Id);
        $stmt->bindParam(":categoria_id", $this->Categoria_Id);
        $stmt->bindParam(":nombre", $this->Nombre);
        $stmt->bindParam(":descripcion", $this->Descripcion);
        $stmt->bindParam(":url", $this->URL);
        $stmt->bindParam(":costo", $this->Costo);
        $stmt->bindParam(":logo_url", $this->Logo_URL);

        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar herramienta ID {$this->Id}: " . implode(":", $stmt->errorInfo()));
            return false;
        }
    }
    //Funcion para eliminar una herramienta ya registrada

    public function eliminar(): bool {
        if (!$this->Id) {
            throw new Exception("Debe especificar un ID válido para eliminar");
        }

        $query = "DELETE FROM " . $this->table_name . " WHERE Id = :id";
        $stmt = $this->db->prepare($query);

        $this->Id = htmlspecialchars(strip_tags($this->Id));
        $stmt->bindParam(":id", $this->Id);

        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al eliminar herramienta ID {$this->Id}: " . implode(":", $stmt->errorInfo()));
            return false;
        }
    }
}

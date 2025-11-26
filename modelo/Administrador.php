<?php


class Administrador {
    private $db;
    private $error;
    
    
    public $id;
    public $nombre;
    public $apellido;
    public $matricula;
    public $correo;

    /**
     * Constructor de la clase.
     * @param object $db La instancia de la conexión a la base de datos (se asume PDO).
     */
    public function __construct($db) {
        $this->db = $db;
        $this->error = null;
    }
    
    /**
     * Obtiene el último error de PDO/BD.
     * @return string|null
     */
    public function getError() {
        return $this->error;
    }


    /**
     *
     * @param array $data Array con 'Nombre', 'Apellido', 'Matricula', 'Correo', 'Contrasena' (texto plano).
     * @return bool Éxito o fracaso.
     */
    //funcion para crear un nuevo administrador 
    public function crear($data) {
        $query = "INSERT INTO administrador (Nombre, Apellido, Matricula, Correo, Contrasena) 
                  VALUES (:nombre, :apellido, :matricula, :correo, :contrasena)";
        
        try {
            $stmt = $this->db->prepare($query);

            // Limpieza y sanitización de datos antes de la inserción
            $nombre = htmlspecialchars(strip_tags($data['Nombre']));
            $apellido = htmlspecialchars(strip_tags($data['Apellido']));
            $matricula = htmlspecialchars(strip_tags($data['Matricula']));
            $correo = htmlspecialchars(strip_tags($data['Correo']));
            
            // HASHING DE LA CONTRASEÑA SOLICITADO
            $contrasena_plana = $data['Contrasena']; 
            $contrasena_hash = password_hash($contrasena_plana, PASSWORD_DEFAULT); 

            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':apellido', $apellido);
            $stmt->bindParam(':matricula', $matricula);
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':contrasena', $contrasena_hash); // Se enlaza el hash

            return $stmt->execute();
            
        } catch (PDOException $e) {

            $this->error = "Error PDO (Crear Admin): " . $e->getMessage();
            return false;
        }
    }
    /**
     *
     * @param int $id ID del administrador a editar.
     * @param array $data Array con los campos a actualizar. Puede incluir 'Contrasena' (ya hasheada en el controlador).
     * @return bool Éxito o fracaso.
     */
    public function editar($id, $data) {
        // Inicializa el query base y el array de parámetros
        $queryFields = "Nombre = :nombre, Apellido = :apellido, Matricula = :matricula, Correo = :correo";
        $params = [
            ':id' => $id,
            ':nombre' => htmlspecialchars(strip_tags($data['Nombre'])),
            ':apellido' => htmlspecialchars(strip_tags($data['Apellido'])),
            ':matricula' => htmlspecialchars(strip_tags($data['Matricula'])),
            ':correo' => htmlspecialchars(strip_tags($data['Correo']))
        ];

        // Añadir contraseña al query y parámetros si está presente (el controlador envía el hash si hay cambio)
        if (isset($data['Contrasena']) && !empty($data['Contrasena'])) {
            $queryFields .= ", Contrasena = :contrasena";
            $params[':contrasena'] = $data['Contrasena']; 
        }

        $query = "UPDATE administrador SET {$queryFields} WHERE Id = :id";
        
        try {
            $stmt = $this->db->prepare($query);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            $this->error = "Error PDO (Editar Admin): " . $e->getMessage();
            return false;
        }
    }
    /**
     * Elimina un administrador por su ID.
     *
     * @param int $id ID del administrador a eliminar.
     * @return bool Éxito o fracaso.
     */
    public function eliminar($id) {
        $query = "DELETE FROM administrador WHERE Id = :id";
        
        try {
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            $this->error = "Error PDO (Eliminar Admin): " . $e->getMessage();
            return false;
        }
    }

    /**
     * Lista todos los administradores (opcionalmente filtrados por query).
     *
     * @param string $query Término de búsqueda para filtrar.
     * @return array Lista de administradores.
     */
    public function listar($query = '') {
        $sql = "SELECT Id, Nombre, Apellido, Matricula, Correo 
                FROM administrador";
        
        $params = [];
        
        if (!empty($query)) {
            $sql .= " WHERE Nombre LIKE :query OR Apellido LIKE :query OR Correo LIKE :query";
            $params[':query'] = '%' . $query . '%';
        }

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->error = "Error PDO (Listar Admin): " . $e->getMessage();
            return [];
        }
    }


    /**
     * Busca un administrador por su correo electrónico.
     * @param string $correo El correo electrónico del administrador.
     * @return array|false Los datos del administrador (incluyendo Contrasena) o false si no se encuentra.
     */
    public function obtenerAdministradorPorCorreo($correo) {
        $query = "SELECT Id, Nombre, Apellido, Matricula, Correo, Contrasena 
                  FROM administrador 
                  WHERE Correo = :correo 
                  LIMIT 1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':correo', $correo);
        
        if ($stmt->execute()) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    /**
     * Procesa el intento de inicio de sesión de forma segura.
     * @param string $correo Correo del administrador.
     * @param string $contrasena Contraseña en texto plano (sin hashear).
     * @return bool|array Retorna los datos del administrador si el login es exitoso, o false si falla.
     */
    public function iniciarSesion($correo, $contrasena) {
        $datosAdmin = $this->obtenerAdministradorPorCorreo($correo);

        if ($datosAdmin) {
            if (password_verify($contrasena, $datosAdmin['Contrasena'])) {
                $this->id = $datosAdmin['Id'];
                $this->nombre = $datosAdmin['Nombre'];
                $this->apellido = $datosAdmin['Apellido'];
                
                unset($datosAdmin['Contrasena']);
                return $datosAdmin;
            }
        }
        return false;
    }
    /**
     * Obtiene el número total de administradores registrados.
     * @return int El número total de administradores o 0 si hay un error.
     */
    public function totalAdministradores() {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM administrador");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Retorna el valor de la columna 'total' como entero.
            return (int)($result['total'] ?? 0);
        } catch (PDOException $e) {
            $this->error = "Error PDO (Total Admin): " . $e->getMessage();
            
            return 0;
        }
    }
}
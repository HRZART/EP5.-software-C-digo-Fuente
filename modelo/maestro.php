<?php
class Maestro {
    private $db;
    private $error;
    private $table = 'maestros';

    public function __construct($conexion) {
        $this->db = $conexion; 
        $this->error = "";
    }

    /**
     * Registra un nuevo maestro.
     * @param array $data Contiene Nombre, Apellido, Correo, Contrasena, Ingenieria.
     * @return bool
     */
    //Funcion para registrar a un nuevo maestro en la base de datos 
    
    public function registrar($data) {
        try {
            // Hashing de la contraseña
            $hash = password_hash($data['Contrasena'], PASSWORD_DEFAULT);

            $stmt = $this->db->prepare(
                "INSERT INTO maestros (Nombre, Apellido,Matricula, Correo, Contrasena, `Ing/Lic`) 
                VALUES (:nombre, :apellido, :matricula ,:correo, :contrasena, :ingenieria)"
            );

            $stmt->bindParam(':nombre', $data['Nombre']);
            $stmt->bindParam(':apellido', $data['Apellido']);
            $stmt->bindParam(':matricula', $data['Matricula']);
            $stmt->bindParam(':correo', $data['Correo']);
            $stmt->bindParam(':contrasena', $hash);
            $stmt->bindParam(':ingenieria', $data['Ingenieria']);
            

            return $stmt->execute();
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }
        /*Funcion para validar el correo para el inicio de sesion del usuario    */
    public function obtenerPorCorreo($correo) {
        try {

            $stmt = $this->db->prepare("SELECT Id, Nombre, Apellido, Contrasena, `Ing/Lic` AS grado FROM {$this->table} WHERE Correo = ?");
            $stmt->execute([$correo]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }
    /**
     * Obtiene toda la información de un maestro por su ID.
     * @param int $id ID del maestro.
     * @return array|false Retorna un array asociativo con los datos o false si falla.
     */
    /*Funcion para que el administrador pueda obtener la informacion total del maestro */

    public function obtenerInformacion($id) {
        try {
            // Se seleccionan todos los campos excepto Contrasena
            $stmt = $this->db->prepare("SELECT Id, Nombre, Apellido, Matricula, Correo, `Ing/Lic` AS Grado FROM {$this->table} WHERE Id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    /**
     * Lista y busca maestros.
     * @param string $query Término de búsqueda para Nombre, Apellido o Correo.
     * @return array
     */

    //Funcion para listar a todos los maestros 
    public function listar($query = '') {

        $sql = "SELECT Id, Nombre, Apellido, Correo, Matricula, `Ing/Lic` FROM {$this->table}"; 
        
        if (!empty($query)) {
            $sql .= " WHERE Nombre LIKE :query OR Apellido LIKE :query OR Correo LIKE :query";
        }
        
        $sql .= " ORDER BY Id DESC";

        try {
            $stmt = $this->db->prepare($sql);
            if (!empty($query)) {
                $stmt->bindValue(':query', '%' . $query . '%');
            }
            $stmt->execute();
            // Esto devolverá las claves 'Matricula' y 'Ing/Lic' necesarias para el controlador.
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return [];
        }
    }

    /**
     * Elimina un maestro por su ID.
     * @param int $id
     * @return bool
     */
    /*Funcion para que el administrador pueda eliminar a un maestro de la base de datos   */
    public function eliminar($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE Id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    /**
     * Edita la información de un maestro y opcionalmente su contraseña.
     * @param int $id ID del registro a editar.
     * @param array $data Contiene Nombre, Apellido, Correo, Ingenieria, y opcionalmente Contrasena.
     * @return bool
     */
    /*Funcion para que el administrador pueda editar a un alumno de la base de datos   */
    public function editar($id, $data) {
        try {
            $sql = "UPDATE {$this->table} SET Nombre = :nombre, Apellido = :apellido, 
                    Correo = :correo, `Ing/Lic` = :ingenieria";

            // Si se proporciona una contraseña, se incluye en la consulta para actualizarla
            if (!empty($data['Contrasena'])) {
                $sql .= ", Contrasena = :contrasena";
            }
            $sql .= " WHERE Id = :id";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $data['Nombre']);
            $stmt->bindParam(':apellido', $data['Apellido']);
            $stmt->bindParam(':correo', $data['Correo']);
            $stmt->bindParam(':ingenieria', $data['Ingenieria']);

            // Si se proporciona una contraseña, se hashea y se enlaza
            if (!empty($data['Contrasena'])) {
                $hash = password_hash($data['Contrasena'], PASSWORD_DEFAULT);
                $stmt->bindParam(':contrasena', $hash);
            }
            
            return $stmt->execute();
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }
    /**
     * Obtiene el número total de maestros registrados.
     * @return int El número total de maestros o 0 si hay un error.
     */
        /*Funcion para que el administrador pueda generar el reporte PDF del
    total de usuarios , en este caso obtiene el total de maestros*/
    public function totalMaestros() {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM {$this->table}");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Retorna el valor de la columna 'total' como entero.
            return (int)($result['total'] ?? 0);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            // En caso de error, retorna 0.
            return 0;
        }
    }
    
    public function getError() {
        return $this->error;
    }
}
<?php
class Alumno {
    private $db;
    private $error;
    private $table = 'alumnos';

    public function __construct($conexion) {
        $this->db = $conexion; 
        $this->error = "";
    }

    /**
     * Registra un nuevo alumno.
     * @param array $data Contiene Nombre, Apellido, Matricula, Carrera, Correo, Contrasena.
     * @return bool
     */
    
    /*Funcion para insertar un nuevo alumno , devuelve true si fue exitosa y false si fallo
    hashear (cifrar) la contraseña recibida en el array $data['Contrasena'] utilizando la función 
    password_hash() con el algoritmo PASSWORD_DEFAULT   */
    public function registrar($data) {
        try {
            
            $hash = password_hash($data['Contrasena'], PASSWORD_DEFAULT);

            $stmt = $this->db->prepare(
                "INSERT INTO alumnos (Nombre, Apellido, Matricula, Carrera, Correo, Contrasena) 
                VALUES (:nombre, :apellido, :matricula, :carrera, :correo, :contrasena)"
            );

            $stmt->bindParam(':nombre', $data['Nombre']);
            $stmt->bindParam(':apellido', $data['Apellido']);
            $stmt->bindParam(':matricula', $data['Matricula']);
            $stmt->bindParam(':carrera', $data['Carrera']);
            $stmt->bindParam(':correo', $data['Correo']);
            $stmt->bindParam(':contrasena', $hash);

            return $stmt->execute();
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }
    /*Funcion para validar el correo para el inicio de sesion del usuario    */
    
    public function obtenerPorCorreo($correo) {
        try {
            $stmt = $this->db->prepare("SELECT Id, Nombre, Apellido, Contrasena, Matricula, Carrera FROM {$this->table} WHERE Correo = ?");
            $stmt->execute([$correo]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    /**
     * Lista y busca alumnos.
     * @param string $query Término de búsqueda.
     * @return array
     */
        /*Funcion para que el administrador pueda listar a todos los alumnos con
        una cuenta existente en el sitio web    */
    public function listar($query = '') {
        $sql = "SELECT Id, Nombre, Apellido, Matricula, Carrera, Correo, 'student' AS Rol FROM {$this->table}";
        
        if (!empty($query)) {
            $sql .= " WHERE Nombre LIKE :query OR Apellido LIKE :query OR Correo LIKE :query OR Matricula LIKE :query";
        }

        $sql .= " ORDER BY Id DESC";

        try {
            $stmt = $this->db->prepare($sql);
            if (!empty($query)) {
                $stmt->bindValue(':query', '%' . $query . '%');
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return [];
        }
    }
    
    /**
     * Elimina un alumno por su ID.
     * @param int $id
     * @return bool
     */
    /*Funcion para que el administrador pueda eliminar a un alumno de la base de datos   */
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
     * Edita la información de un alumno y opcionalmente su contraseña.
     * @param int $id ID del registro a editar.
     * @param array $data Contiene Nombre, Apellido, Matricula, Carrera, Correo, y opcionalmente Contrasena.
     * @return bool
     */
    /*Funcion para que el administrador pueda editar a un alumno de la base de datos   */
    
    public function editar($id, $data) {
        try {
            $sql = "UPDATE {$this->table} SET Nombre = :nombre, Apellido = :apellido, 
                    Matricula = :matricula, Carrera = :carrera, Correo = :correo";

            // Si se proporciona una contraseña, se incluye en la consulta para actualizarla
            if (!empty($data['Contrasena'])) {
                $sql .= ", Contrasena = :contrasena";
            }
            $sql .= " WHERE Id = :id";

            $stmt = $this->db->prepare($sql);
            
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $data['Nombre']);
            $stmt->bindParam(':apellido', $data['Apellido']);
            $stmt->bindParam(':matricula', $data['Matricula']);
            $stmt->bindParam(':carrera', $data['Carrera']);
            $stmt->bindParam(':correo', $data['Correo']);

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
    * Obtiene el número total de alumnos registrados.
     * @return int El número total de alumnos o 0 si hay un error.
     */

    /*Funcion para que el administrador pueda generar el reporte PDF del
    total de usuarios , en este caso obtiene el total de alumnos*/

    public function totalAlumnos() {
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
    /**
     * Obtiene toda la información de un alumno por su ID.
     * @param int $id ID del alumno.
     * @return array|false Retorna un array asociativo con los datos o false si falla.
     */
    
    /*Funcion para que el administrador pueda obtener la informacion total de alumno*/


    public function obtenerInformacion($id) {
        try {
            $stmt = $this->db->prepare("SELECT Id, Nombre, Apellido, Matricula, Carrera, Correo FROM {$this->table} WHERE Id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    public function getError() {
        return $this->error;
    }
}

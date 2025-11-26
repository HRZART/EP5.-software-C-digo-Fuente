<?php
class ClaseMiembrosModelo {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Obtiene el nombre y el ID del maestro de una clase.
     * @param int $claseId ID de la clase.
     * @return array|false Información de la clase o false si no existe.
     */
    public function obtenerInformacionClase(int $claseId) {
        $stmt_clase = $this->pdo->prepare("SELECT c.Nombre, c.Maestro_Id FROM clases c WHERE c.Id = ?");
        $stmt_clase->execute([$claseId]);
        return $stmt_clase->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene el maestro de la clase.
     * @param int $maestroId ID del maestro.
     * @return array|false Información del maestro o false.
     */
    public function obtenerMaestro(int $maestroId) {
        $stmt_maestro = $this->pdo->prepare("SELECT Id, Nombre, Apellido, 'Maestro' AS Tipo FROM maestros WHERE Id = ?");
        $stmt_maestro->execute([$maestroId]);
        return $stmt_maestro->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene la lista de alumnos inscritos en una clase.
     * @param int $claseId ID de la clase.
     * @return array Lista de alumnos.
     */
    public function obtenerAlumnosPorClase(int $claseId) {
        $stmt_alumnos = $this->pdo->prepare("
            SELECT a.Id, a.Nombre, a.Apellido, 'Alumno' AS Tipo
            FROM alumnos a
            INNER JOIN inscripciones i ON a.Id = i.Alumno_id
            WHERE i.Clase_id = ?
            ORDER BY a.Apellido ASC
        ");
        $stmt_alumnos->execute([$claseId]);
        return $stmt_alumnos->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Agrega las iniciales al nombre y apellido de un miembro (Maestro o Alumno).
     * @param array $miembro Datos del miembro.
     * @return array Datos del miembro con iniciales.
     */
    public static function agregarIniciales(array $miembro): array {
        // Asegura que existan las claves para evitar errores.
        $nombre = $miembro['Nombre'] ?? '';
        $apellido = $miembro['Apellido'] ?? '';
        $miembro['Iniciales'] = strtoupper(substr($nombre, 0, 1) . substr($apellido, 0, 1));
        return $miembro;
    }
}
<?php
require_once '../Configuracion/conexion.php';
require_once '../modelo/alumno.php';
require_once '../modelo/maestro.php';
require_once '../modelo/Administrador.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = conectar();
    //Creamos las instancias : 

    $modeloAlumno = new Alumno($db);
    $modeloMaestro = new Maestro($db);
    $modeloAdministrador = new Administrador($db);
    //Mandamos a llamar a sus funciones 

    $totalAlumnos = $modeloAlumno->totalAlumnos();
    $totalMaestros = $modeloMaestro->totalMaestros();
    $totalAdministradores = $modeloAdministrador->totalAdministradores();
    //mandamos la informacion en formato json 

    echo json_encode([
        "status" => "success",
        "alumnos" => $totalAlumnos,
        "maestros" => $totalMaestros,
        "administradores" => $totalAdministradores,
        "total" => $totalAlumnos + $totalMaestros + $totalAdministradores
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>

<?php

class RespaldoBD {
    private $pdo;
    private $DB_NAME = 'iaulanova';

    public function __construct() {
        if (function_exists('conectar')) {
            $this->pdo = conectar();
        } else {
            die("Error: La función conectar() no está definida.");
        }
    }
    /*
    Funcion para la implementación personalizada de un generador de archivos dump (similar a mysqldump),
    diseñado para crear un archivo restaurable que contiene la estructura y los datos de las tablas
    especificadas.
    */

    public function backup_tables($tables = '*') {
        $return = '';
        $pdo = $this->pdo;

        if ($tables == '*') {
            $tables = [];
            $result = $pdo->query('SHOW TABLES');
            while ($row = $result->fetch(PDO::FETCH_NUM)) {
                $tables[] = $row[0];
            }
        } else {
            $tables = is_array($tables) ? $tables : explode(',', $tables);
        }

        foreach ($tables as $table) {

           
            $stmt_create = $pdo->query("SHOW CREATE TABLE `{$table}`");
            $row_create = $stmt_create->fetch(PDO::FETCH_NUM);

            $return .= "\n\nDROP TABLE IF EXISTS `{$table}`;";
            $return .= "\n\n" . $row_create[1] . ";\n\n";

            
            $result = $pdo->query("SELECT * FROM `{$table}`");
            $num_fields = $result->columnCount();

            $return_inserts = '';

            while ($row = $result->fetch(PDO::FETCH_NUM)) {
                $return_inserts .= "INSERT INTO `{$table}` VALUES(";

                for ($j = 0; $j < $num_fields; $j++) {
                    $dato = $row[$j];

                    if (isset($dato)) {
                        $dato = str_replace(
                            ["\x00", "\n", "\r", "\\", "'", "\""],
                            ['\0', '\n', '\r', '\\\\', "\'", '\"'],
                            $dato
                        );
                        $return_inserts .= "'{$dato}'";
                    } else {
                        $return_inserts .= "NULL";
                    }

                    if ($j < ($num_fields - 1)) {
                        $return_inserts .= ",";
                    }
                }

                $return_inserts .= ");\n";
            }

            $return .= $return_inserts . "\n\n\n";
        }

        $fecha = date("Y-m-d_His");
        $dir = __DIR__ . '/../Configuracion/backups/';

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $filepath = $dir . "db-backup-" . $this->DB_NAME . "-" . $fecha . ".sql";

        if (file_put_contents($filepath, $return) !== false) {
            return "Respaldo de BD exitoso: " . basename($filepath);
        } else {
            return "Error al escribir el archivo de respaldo en: " . $filepath;
        }
    }
    //Funcion para hacer la restauracion de la base de datos 
    public function restaurarBD($ruta) {
        if (!file_exists($ruta)) {
            return "Error en la restauración: Archivo SQL no encontrado en la ruta proporcionada.";
        }
        
        $query_archivo = file_get_contents($ruta);
        
        // 1. Comando para DESACTIVAR la verificación de Claves Foráneas
        $sql_commands = "SET FOREIGN_KEY_CHECKS=0;\n";
        $sql_commands .= $query_archivo;
        // 2. Comando para ACTIVAR la verificación de Claves Foráneas
        $sql_commands .= "\nSET FOREIGN_KEY_CHECKS=1;"; 
        
        try {
            // Se usa exec() de PDO para ejecutar el script completo.
            $this->pdo->exec($sql_commands);
            
            // Si la ejecución fue exitosa, confirmamos la reactivación
            $this->pdo->exec("SET FOREIGN_KEY_CHECKS=1;");
            
            return "Restauración exitosa :D";

        } catch (PDOException $e) {
            
            // Si hay un error, intentamos asegurar que las claves foráneas se reactiven.
            if (isset($this->pdo)) {
                 $this->pdo->exec("SET FOREIGN_KEY_CHECKS=1;");
            }
            
            return "Error en la restauración: " . $e->getMessage();
        }
    }

}


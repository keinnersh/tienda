<?php

include_once('config.php');

function conectar() {
    
    try {
        $conexion = new PDO (
            "mysql:host=".DB_POST.";dbname=".DB_NAME,
            DB_USER,
            DB_PASS
        );
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $conexion;
    } catch (\Throwable $th) {
        echo "Error: " .$th->getMessage();
        
        return null;
    }
}

?>
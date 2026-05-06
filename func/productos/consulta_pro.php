<?php

require_once('../../conexion/conexion.php');

function consultaPro(){
    $conexion = conectar();

    if ($conexion) {
        $consulta = $conexion->prepare("SELECT * FROM productos");

        $consulta->execute();

        $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);

        return $resultados;
    }
    return [];
}

?>
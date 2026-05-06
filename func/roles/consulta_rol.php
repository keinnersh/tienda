<?php

require_once('../../conexion/conexion.php');

function consultaRol(){
    $conexion = conectar();

    if ($conexion) {
        $consulta = $conexion->prepare("SELECT * FROM roles");

        $consulta->execute();

        $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);

        return $resultados;
    }
    return [];
}

?>
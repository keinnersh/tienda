<?php

require_once('../../conexion/conexion.php');

function consultaUs(){
    $conexion = conectar();

    if ($conexion) {
        $consulta = $conexion->prepare("SELECT * FROM usuarios");

        $consulta->execute();

        $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);

        return $resultados;
    }
    return [];
}

?>
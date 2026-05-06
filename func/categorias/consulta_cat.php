<?php

require_once('../../conexion/conexion.php');

function consultaCat(){
    $conexion = conectar();

    if ($conexion) {
        $consulta = $conexion->prepare("SELECT * FROM categorias");

        $consulta->execute();

        $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);

        return $resultados;
    }
    return [];
}

?>
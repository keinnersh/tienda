<?php

require_once "../../conexion/conexion.php";

$conexion = conectar();

if ($conexion) {
    $id_categoria = $_POST['id_categoria'];

    $consulta = $conexion->prepare("DELETE from categorias WHERE id_categoria = :id_categoria");
    
    $consulta->bindParam(":id_categoria", $id_categoria);

    $consulta->execute();

    echo "Producto eliminado con exito: Registros eliminados: " . $consulta->rowCount() . "<br>";

    echo '<a href=./ver_cat.php>Volver al inicio</a>';
}

?>
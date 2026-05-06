<?php

require_once "../../conexion/conexion.php";

$conexion = conectar();

if ($conexion) {
    $id_producto = $_POST['id_producto'];

    $consulta = $conexion->prepare("DELETE from productos WHERE id_producto = :id_producto");
    
    $consulta->bindParam(":id_producto", $id_producto);

    $consulta->execute();

    echo "Producto eliminado con exito: Registros eliminados: " . $consulta->rowCount() . "<br>";

    echo '<a href=./ver_pro.php>Volver al inicio</a>';
}

?>
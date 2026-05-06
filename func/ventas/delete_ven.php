<?php

require_once "../../conexion/conexion.php";

$conexion = conectar();

if ($conexion) {
    $id_venta = $_POST['id_venta'];

    $consulta = $conexion->prepare("DELETE from ventas WHERE id_venta = :id_venta");
    
    $consulta->bindParam(":id_venta", $id_venta);

    $consulta->execute();

    echo "Usuario eliminado con exito: Registros eliminados: " . $consulta->rowCount() . "<br>";

    echo '<a href=./ver_ven.php>Volver al inicio</a>';
}

?>
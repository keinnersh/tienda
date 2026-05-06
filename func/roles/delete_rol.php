<?php

require_once "../../conexion/conexion.php";

$conexion = conectar();

if ($conexion) {
    $id_rol = $_POST['id_rol'];

    $consulta = $conexion->prepare("DELETE from roles WHERE id_rol = :id_rol");
    
    $consulta->bindParam(":id_rol", $id_rol);

    $consulta->execute();

    echo "Producto eliminado con exito: Registros eliminados: " . $consulta->rowCount() . "<br>";

    echo '<a href=./ver_rol.php>Volver al inicio</a>';
}

?>
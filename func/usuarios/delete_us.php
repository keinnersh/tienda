<?php

require_once "../../conexion/conexion.php";

$conexion = conectar();

if ($conexion) {
    $id_usuario = $_POST['id_usuario'];

    $consulta = $conexion->prepare("DELETE from usuarios WHERE id_usuario = :id_usuario");
    
    $consulta->bindParam(":id_usuario", $id_usuario);

    $consulta->execute();

    echo "Usuario eliminado con exito: Registros eliminados: " . $consulta->rowCount() . "<br>";

    echo '<a href=./ver_us.php>Volver al inicio</a>';
}

?>
<?php
require_once('../../conexion/conexion.php');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form action="" method="post">

    <label for="rol">Rol:</label><br>
    <input type="text" id="rol" name="rol">

    <input type="submit" value="Enviar" name="submit">
    <?php

if (isset($_POST['submit'])) {
    $rol = $_POST['rol'];

    $conexion = conectar();
    try {
        $consulta = $conexion->prepare("INSERT into 
        roles (rol) VALUES (:rol)");

        $consulta->bindParam(':rol', $rol);

        $consulta->execute();

        echo "Rol insertada correctamente";

        header("location: ver_rol.php");
    } catch (\Throwable $th) {
        echo "Error al insertar información" .$th->getMessage();
        exit();
    }
}



?>
</body>
</html>
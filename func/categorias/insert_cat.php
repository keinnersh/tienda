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

    <label for="categoria">Categoria:</label><br>
    <input type="text" id="categoria" name="categoria">

    <input type="submit" value="Enviar" name="submit">
    <?php

if (isset($_POST['submit'])) {
    $categoria = $_POST['categoria'];

    $conexion = conectar();
    try {
        $consulta = $conexion->prepare("INSERT into 
        categorias (categoria) VALUES (:categoria)");

        $consulta->bindParam(':categoria', $categoria);

        $consulta->execute();

        echo "Categoria insertada correctamente";

        header("location: ver_cat.php");
    } catch (\Throwable $th) {
        echo "Error al insertar información" .$th->getMessage();
        exit();
    }
}



?>
</body>
</html>
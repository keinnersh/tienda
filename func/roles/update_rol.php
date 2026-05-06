<?php
require_once('../../conexion/conexion.php');
require_once('./consulta_rol.php');

$conexion = conectar();
if ($conexion) {
    $consulta = $conexion->prepare("SELECT * FROM roles WHERE id_rol = :id");

    $consulta->bindParam(":id", $_GET['id']);

    $consulta->execute();
    $categorias = $consulta->fetchAll(PDO::FETCH_ASSOC)[0];
}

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
    
    <form action="./update_rol.php?id=<?= $_GET['id'] ?>" method="POST">

<input type="hidden" name="id" value="<?= $_GET['id'] ?>">

    <label for="rol">rol:</label><br>
    <input type="text" id="rol" name="rol" value="<?= $categorias['rol'] ?>">

    <br><br>

    <input type="submit" value="Enviar" name="submit">
    </form>

<?php

if (isset($_POST['submit'])) {
    $conexion = conectar();

    if ($conexion) {
        $consulta = $conexion->prepare("UPDATE roles SET rol=:rol WHERE id_rol=:id");

        $consulta->bindParam(":rol", $_POST['rol']);
        $consulta->bindParam(":id", $_POST['id']);

        $consulta->execute();

        header("location: ver_rol.php");
    }


}

?>




</body>
</html>
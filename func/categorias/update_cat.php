<?php
require_once('../../conexion/conexion.php');
require_once('./consulta_cat.php');

$conexion = conectar();
if ($conexion) {
    $consulta = $conexion->prepare("SELECT * FROM categorias WHERE id_categoria = :id");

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
    
    <form action="./update_cat.php?id=<?= $_GET['id'] ?>" method="POST">

<input type="hidden" name="id" value="<?= $_GET['id'] ?>">

    <label for="categoria">Categoria:</label><br>
    <input type="text" id="categoria" name="categoria" value="<?= $categorias['categoria'] ?>">

    <br><br>

    <input type="submit" value="Enviar" name="submit">
    </form>

<?php

if (isset($_POST['submit'])) {
    $conexion = conectar();

    if ($conexion) {
        $consulta = $conexion->prepare("UPDATE categorias SET categoria=:categoria WHERE id_categoria=:id");

        $consulta->bindParam(":categoria", $_POST['categoria']);
        $consulta->bindParam(":id", $_POST['id']);

        $consulta->execute();

        header("location: ver_cat.php");
    }


}

?>




</body>
</html>
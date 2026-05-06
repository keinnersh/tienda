<?php
require_once('../../conexion/conexion.php');
require_once('../categorias/consulta_cat.php');


$conexion = conectar();
if ($conexion) {
    $consulta = $conexion->prepare("SELECT * FROM productos WHERE id_producto = :id");

    $consulta->bindParam(":id", $_GET['id']);

    $consulta->execute();
    $productos = $consulta->fetchAll(PDO::FETCH_ASSOC)[0];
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
    
    <form action="./update_pro.php?id=<?= $_GET['id'] ?>" method="POST">

<input type="hidden" name="id" value="<?= $_GET['id'] ?>">

    <label for="nombre">Nombre:</label><br>
    <input type="text" id="nombre" name="nombre" value="<?= $productos['nombre'] ?>">

    <br><br>

    <label for="descripcion">Descripcion:</label><br>
    <input type="text" id="descripcion" name="descripcion" value="<?= $productos['descripcion'] ?>">

    <br><br>

    <label for="stock">Stock:</label><br>
    <input type="text" id="stock" name="stock" value="<?= $productos['stock'] ?>">

    <br><br>
    <label for="costo">costo:</label><br>
    <input type="text" id="costo" name="costo" value="<?= $productos['costo'] ?>">

    <br>
    <br>
<label for="categoria">Categoria:</label>
    <select name="categoria" id="categoria">

<?php $categorias = consultaCat();
foreach ($categorias as $categoria) {
    ?>
    <option <?= $categoria['id_categoria'] == $productos['id_categoria'] ?'selected': '' ?> value="<?= $categoria['id_categoria'] ?>"> <?= $categoria['categoria']?></option>
    <?php
}
?>
    </select>
    <br><br>

    <input type="submit" value="Enviar" name="submit">
    </form>

<?php

if (isset($_POST['submit'])) {
    $conexion = conectar();

    if ($conexion) {
        $consulta = $conexion->prepare("UPDATE productos SET nombre=:nombre, descripcion=:descripcion, stock=:stock, costo:costo , categorias=:categoria WHERE id_categoria=:id");

        $consulta->bindParam(":nombre", $_POST['nombre']);
        $consulta->bindParam(":descripcion", $_POST['descripcion']);
        $consulta->bindParam(":stock", $_POST['stock']);
        $consulta->bindParam(":costo", $_POST['costo']);

        $consulta->execute();

        header("location: ver_per.php");
    }


}

?>




</body>
</html>
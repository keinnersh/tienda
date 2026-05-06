<?php
require_once('../../conexion/conexion.php');
require_once('../categorias/consulta_cat.php');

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

    <label for="nombre">Nombre:</label><br>
    <input type="text" id="nombre" name="nombre">

    <br><br>
    
    <label for="descripcion">Descripcion:</label><br>
    <input type="text" id="descripcion" name="descripcion">
    <br><br>

    <label for="stock">Stock:</label><br>   
    <input type="text" id="stock" name="stock">
<br><br>

    <label for="costo">costo:</label><br>
    <input type="text" id="costo" name="costo">
<br><br>

<label for="categoria">Categoria:</label>
    <select name="categoria" id="categoria">

<option value="">Seleccione...</option>
<?php $categorias = consultaCat();
foreach ($categorias as $categoria) {
    ?>
    <option value="<?= $categoria['id_categoria'] ?>"> <?= $categoria['categoria']?></option>
    <?php
}
?>
    </select>
    <br><br>

    <input type="submit" value="Enviar" name="submit">
    </form>

    <?php

if (isset($_POST['submit'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $stock = $_POST['stock'];
    $costo = $_POST['costo'];
    $categoria = $_POST['categoria'];

    $conexion = conectar();
    try {
        $consulta = $conexion->prepare("INSERT into 
        productos (nombre, descripcion, stock, costo, id_categoria) VALUES (:nombre, :descripcion, :stock, :costo, :categoria)");

        $consulta->bindParam(':nombre', $nombre);
        $consulta->bindParam(':descripcion', $descripcion);
        $consulta->bindParam(':stock', $stock);
        $consulta->bindParam(':costo', $costo);
        $consulta->bindParam(':categoria', $categoria);

        $consulta->execute();

        echo "Producto insertada correctamente";
        header("location: ./ver_pro.php");
    } catch (\Throwable $th) {
        echo "Error al insertar información" .$th->getMessage();
        exit();
    }
}



?>
</body>
</html>
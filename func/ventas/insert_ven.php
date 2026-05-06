<?php
require_once('../../conexion/conexion.php');
require_once('../productos/consulta_pro.php');
require_once('../usuarios/consulta_us.php')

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
    
    <form action="" method="POST">

    <label for="producto">Producto:</label>
    <select name="producto" id="producto">

    <option value="">Seleccione...</option>
<?php $productos = consultaPro();
foreach ($productos as $producto) {
    ?>
    <option value="<?= $producto['id_producto'] ?>"> <?= $producto['nombre']?></option>
    <?php
}
?>
    </select>


    <br><br>

    <label for="comprador">Comprador:</label>
    <select name="comprador" id="comprador">

    <option value="">Seleccione...</option>
<?php $usuarios = consultaUs();
foreach ($usuarios as $usuario) {
    ?>
    <option value="<?= $usuario['id_persona'] ?>"> <?= $usuario['nombre']?></option>
    <?php
}
?>
    </select>

<br><br>
    <input type="submit" value="Enviar" name="submit">
    </form>

    <?php

if (isset($_POST['submit'])) {
    $producto = $_POST['producto'];
    $comprador = $_POST['comprador'];

    $conexion = conectar();
    try {
        $consulta = $conexion->prepare("INSERT INTO ventas (id_producto, id_persona) VALUES (:id_producto, :id_persona)");
            $consulta->bindParam(':id_producto', $producto, PDO::PARAM_INT);
            $consulta->bindParam(':id_persona', $comprador, PDO::PARAM_INT);
;

        $consulta->execute();

        echo "Persona insertada correctamente";
header("location: ./ver_ven.php");
    } catch (\Throwable $th) {
        echo "Error al insertar información" .$th->getMessage();
        exit();
    }
}



?>
</body>
</html>
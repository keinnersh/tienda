<?php
require_once('../../conexion/conexion.php');
require_once('../productos/consulta_pro.php');
require_once('../usuarios/consulta_us.php');

$conexion = conectar();
if ($conexion) {
    $consulta = $conexion->prepare("SELECT * FROM ventas WHERE id_venta = :id");

    $consulta->bindParam(":id", $_GET['id']);

    $consulta->execute();
    $ventas = $consulta->fetchAll(PDO::FETCH_ASSOC)[0];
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
    
    <form action="./update_ven.php?id=<?= $_GET['id'] ?>" method="POST">

<input type="hidden" name="id" value="<?= $_GET['id'] ?>">

        <label for="producto">Producto:</label>
    <select name="producto" id="producto">

<?php $productos = consultaPro();
foreach ($productos as $producto) {
    ?>
    <option <?= $producto['id_producto'] == $ventas['id_producto'] ?'selected': '' ?> value="<?= $producto['id_producto'] ?>"> <?= $producto['nombre']?></option>
    <?php
}
?>
    </select>

    <br><br>
        <label for="usuario">Usuario:</label>
    <select name="usuario" id="usuario">

<?php $usuarios = consultaUs();
foreach ($usuarios as $usuario) {
    ?>
    <option <?= $usuario['id_persona'] == $ventas['id_persona'] ?'selected': '' ?> value="<?= $usuario['id_persona'] ?>"> <?= $usuario['nombre']?></option>
    <?php
}
?>
    </select>

    <br><br>

    <input type="submit" value="Enviar" name="submit">
    </form>

<?php
include_once('../../conexion/conexion.php');

if (isset($_POST['submit'])) {
    $conexion = conectar();

    if ($conexion) {
        $consulta = $conexion->prepare("
            UPDATE ventas 
            SET id_persona = :id_persona 
            WHERE id_venta = :id_venta
        ");

        $consulta->bindParam(":id_persona", $_POST['usuario'], PDO::PARAM_INT);
        $consulta->bindParam(":id_venta", $_POST['id'], PDO::PARAM_INT);
           $consulta->bindParam(":id_producto", $_POST['producto'], PDO::PARAM_INT);

        $consulta->execute();

        header("Location: ver_ven.php");
        exit();
    }
}
?>




</body>
</html>
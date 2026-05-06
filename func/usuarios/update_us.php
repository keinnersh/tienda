<?php
require_once('../../conexion/conexion.php');
require_once('../roles/consulta_rol.php');

$conexion = conectar();
if ($conexion) {
    $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE id_persona = :id");

    $consulta->bindParam(":id", $_GET['id']);

    $consulta->execute();
    $usuarios = $consulta->fetchAll(PDO::FETCH_ASSOC)[0];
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
    
    <form action="./update_us.php?id=<?= $_GET['id'] ?>" method="POST">

<input type="hidden" name="id" value="<?= $_GET['id'] ?>">

    <label for="nombres">Nombres:</label><br>
    <input type="text" id="nombres" name="nombres" value="<?= $usuarios['nombre'] ?>">

    <br><br>

    <label for="correo">Correo:</label><br>
    <input type="text" id="correo" name="correo" value="<?= $usuarios['correo'] ?>">

    <br><br>

    <label for="rol">Rol:</label>
    <select name="rol" id="rol">

<?php $roles = consultaRol();
foreach ($roles as $rol) {
    ?>
    <option <?= $rol['id_rol'] == $usuarios['id_rol'] ?'selected': '' ?> value="<?= $rol['id_rol'] ?>"> <?= $rol['rol']?></option>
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
        $consulta = $conexion->prepare("UPDATE usuarios SET nombres=:nombres, correo=:correo, rol=:rol WHERE id_usuario=:id");

$consulta->bindParam(":nombres", $_POST['nombres']);
$consulta->bindParam(":correo", $_POST['correo']);
$consulta->bindParam(":rol", $_POST['rol']);
$consulta->bindParam(":id", $_POST['id']);


        $consulta->execute();

        header("location: ./ver_us.php");
    }


}

?>




</body>
</html>
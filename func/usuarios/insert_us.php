<?php
require_once('../../conexion/conexion.php');
require_once('../roles/consulta_rol.php');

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

    <label for="nombres">Nombres:</label><br>
    <input type="text" id="nombres" name="nombres">

    <br><br>

    <label for="correo">Correo:</label><br>
    <input type="text" id="correo" name="correo">

    <br><br>

    <label for="rol">Rol:</label>
    <select name="rol" id="rol">

    <option value="">Seleccione...</option>
<?php $roles = consultaRol();
foreach ($roles as $rol) {
    ?>
    <option value="<?= $rol['id_rol'] ?>"> <?= $rol['rol']?></option>
    <?php
}
?>
    </select>

<br><br>
    <input type="submit" value="Enviar" name="submit">
    </form>

    <?php

if (isset($_POST['submit'])) {
    $nombres = $_POST['nombres'];
    $correo = $_POST['correo'];
    $rol = $_POST['rol'];

    $conexion = conectar();
    try {
        $consulta = $conexion->prepare("INSERT into 
        usuarios (nombres, correo, rol) VALUES (:nombres, :correo, :rol)");

        $consulta->bindParam(':nombres', $nombres);
        $consulta->bindParam(':correo', $correo);
        $consulta->bindParam(':rol', $rol);

        $consulta->execute();

        echo "Persona insertada correctamente";
header("location: ./ver_us.php");
    } catch (\Throwable $th) {
        echo "Error al insertar información" .$th->getMessage();
        exit();
    }
}



?>
</body>
</html>
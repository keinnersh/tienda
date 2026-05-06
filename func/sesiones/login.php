<?php
include_once('../../conexion/conexion.php');

$conexion = conectar();

session_start();

if (isset($_SESSION['id'])) {
    header("Location: perfil.php");
    exit();
}



if (isset($_POST['correo'])) {
    $correo = $_POST['correo'];
    $clave = $_POST['clave'];

    $consulta = $conexion->prepare("SELECT id_persona, nombre, clave FROM usuarios WHERE correo = :correo");
$consulta->bindParam(':correo', $correo);
$consulta->execute();
$usuarios = $consulta->fetch(PDO::FETCH_ASSOC);

    var_dump($usuarios);

    if ($usuarios && password_verify($clave, $usuarios['clave'])) {
        $_SESSION['id'] = $usuarios['id_persona'];
        $_SESSION['nombre'] = $usuarios['nombre'];
        header("Location: perfil.php");
         exit();
    } else {
        echo "Correo o clave incorrectos.";
    }
}


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
</head>

<body>
    <h2>Iniciar Sesión</h2>
    <form method="post" action="./login.php">
        Correo: <input type="email" name="correo" required><br><br>
        Clave: <input type="password" name="clave" required><br><br>
        <input type="submit" value="Iniciar Sesión">
    </form>

    <hr>
    <?php include('./botonera.php'); ?>
</body>

</html>
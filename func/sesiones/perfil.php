<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$nombre = $_SESSION['nombre'];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Perfil de Usuario</title>
</head>

<body>
    <h2>Bienvenido, <?php echo $nombre; ?>!</h2>
    <a href="logout.php">Cerrar Sesión</a>

    <hr>
    <?php include('./botonera.php'); ?>
</body>

</html>
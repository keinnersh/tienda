<?php
require_once('../roles/consulta_rol.php');
include_once('../../conexion/conexion.php');

$conexion = conectar();

$roles = consultaRol();

session_start();
if (isset($_SESSION['id'])) {
    header("Location: perfil.php");
    exit();
}

if (isset($_POST['submit'])) {
    $conexion = conectar();
    if ($conexion) {
        $claveHash = password_hash($_POST['clave'], PASSWORD_DEFAULT);

        $consulta = $conexion->prepare("
            INSERT INTO usuarios (nombre, apellido, correo, clave, id_rol)
            VALUES (:nombre, :apellido, :correo, :clave, :id_rol)
        ");

        $consulta->bindParam(":nombre", $_POST['nombre']);
        $consulta->bindParam(":apellido", $_POST['apellido']);
        $consulta->bindParam(":correo", $_POST['correo']);
        $consulta->bindParam(":clave", $claveHash);
        $consulta->bindParam(":id_rol", $_POST['rol'], PDO::PARAM_INT);

        if ($consulta->execute()) {
            echo "✅ Usuario registrado correctamente";
        } else {
            echo "❌ Error al registrar usuario";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
</head>

<body>
    <h2>Registro de Usuario</h2>
    <form method="post" action="./registro.php">
        Nombre: <input type="text" name="nombre" required><br><br>
        apellido: <input type="text" name="apellido" required><br><br>
        Correo: <input type="email" name="correo" required><br><br>
        Clave: <input type="password" name="clave" required><br><br>
        Rol: <select name="rol" id="rol" required>
            <?php foreach ($roles as $rol): ?>
                <option value="<?= $rol['id_rol'] ?>"><?= htmlspecialchars($rol['rol']) ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <input type="submit" name="submit" value="Registrar">
    </form>
    <hr>
    <?php include('./botonera.php'); ?>
</body>

</html>
<?php

include_once('../../conexion/conexion.php');
require_once('../roles/consulta_rol.php');

$conexion = conectar();

if ($conexion) {
    $consulta = $conexion->prepare("SELECT * FROM usuarios JOIN roles ON usuarios.id_rol = roles.id_rol");
    $consulta->execute();
    $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Usuarios y Roles</title>
</head>
<body>

<a href="../../index.php">Inicio</a> |
<a href="insert_us.php">Insertar</a>

<h2>Resultados de la consulta</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre completo</th>
        <th>Correo</th>
        <th>Rol</th>
        <th>Editar / Eliminar</th>
    </tr>

    <?php foreach ($resultados as $resultado): ?>
    <tr>
        <td><?= $resultado['id_persona'] ?></td>
        <td><?= $resultado['nombre'] . ' ' . $resultado['apellido'] ?></td>
        <td><?= $resultado['correo'] ?></td>
        <td><?= $resultado['rol'] ?></td>
        <td>
            <a href="./update_us.php?id=<?= $resultado['id_persona'] ?>">Editar</a>
            <form action="./delete_us.php" method="post" style="display:inline;">
                <input type="hidden" name="id_persona" value="<?= $resultado['id_persona'] ?>">
                <button type="submit" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">Eliminar</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

<?php
    $conexion = null;
}
?>

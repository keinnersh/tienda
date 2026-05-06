<?php

include_once('../../conexion/conexion.php');
require_once('../usuarios/consulta_us.php');
require_once('../productos/consulta_pro.php');

$conexion = conectar();

if ($conexion) {
    $consulta = $conexion->prepare("
        SELECT 
            ventas.id_venta,
            productos.nombre AS nombre_producto,
            usuarios.nombre AS nombre_usuario,
            usuarios.apellido AS apellido_usuario
        FROM ventas 
        JOIN usuarios ON ventas.id_persona = usuarios.id_persona
        JOIN productos ON ventas.id_producto = productos.id_producto
    ");

    $consulta->execute();
    $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Ventas</h1>

<a href="../../index.php">Inicio</a> |
<a href="insert_ven.php">Insertar</a>

<h2>Resultados de la consulta</h2>

<table border="1">
<tr>
    <th>ID Venta</th>
    <th>Producto</th>
    <th>Comprador</th>
    <th>Acciones</th>
</tr>
<?php foreach ($resultados as $resultado): ?>
<tr>
    <td><?= $resultado['id_venta'] ?></td>
    <td><?= $resultado['nombre_producto'] ?></td>
    <td><?= $resultado['nombre_usuario'] . ' ' . $resultado['apellido_usuario'] ?></td>
    <td>
        <a href="./update_ven.php?id=<?= $resultado['id_venta'] ?>">Editar</a>
        <form action="./delete_ven.php" method="post" style="display:inline;">
            <input type="hidden" name="id_venta" value="<?= $resultado['id_venta'] ?>">
            <button type="submit" onclick="return confirm('¿Eliminar esta venta?')">Eliminar</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php
    $conexion = null;
}
?>

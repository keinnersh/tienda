<?php

include_once('../../conexion/conexion.php');

$conexion = conectar();

if ($conexion) {
    
    $consulta = $conexion->prepare("SELECT * FROM productos JOIN categorias ON productos.id_categoria = categorias.id_categoria");

    $consulta->execute();

    $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>
<h1>Productos</h1>
<a href="../../index.php">Inicio</a>

<a href="insert_pro.php">Insertar</a>

<h2>Resultados de la consulta</h2>

<table border="*">
<tr>
    <th>id_producto</th>
    <th>nombre</th>
    <th>descripcion</th>
    <th>stock</th>
    <th>costo</th>
    <th>categoria</th>
    <th>Editar / Eliminar</th>
</tr>
<?php
foreach ($resultados as $resultado) {
    ?>
    <tr>
        <td><?= $resultado['id_producto']?></td>
        <td><?= $resultado['nombre']?></td>
        <td><?= $resultado['descripcion']?></td>
        <td><?= $resultado['stock']?></td>
        <td><?= $resultado['costo']?></td>
        <td><?= $resultado['categoria']?></td>
        <td>
            <a href="./update_pro.php?id=<?= $resultado['id_producto'] ?>">Editar</a>
            <form action="./delete_pro.php" method="post">
                <input type="hidden" name="id_producto" value="<?= $resultado['id_producto'] ?>">
                <button>Eliminar</button>
            </form>
        </td>
        </tr>
    <?php
}
?>

</table>

<?php
    $conexion = null;
}
?>
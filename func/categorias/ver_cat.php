<?php

include_once('../../conexion/conexion.php');

$conexion = conectar();

if ($conexion) {
    
    $consulta = $conexion->prepare("SELECT * FROM categorias");

    $consulta->execute();

    $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>
<a href="../../index.php">Inicio</a>

<a href="insert_cat.php">Insertar</a>

<h2>Resultados de la consulta</h2>

<table border="*">
<tr>
    <th>id_categoria</th>
    <th>categoria</th>
    <th>Editar / Eliminar</th>
</tr>
<?php
foreach ($resultados as $resultado) {
    ?>
    <tr>
        <td><?= $resultado['id_categoria']?></td>
        <td><?= $resultado['categoria']?></td>
        <td>
            <a href="./update_cat.php?id=<?= $resultado['id_categoria'] ?>">Editar</a>
            <form action="./delete_cat.php" method="post">
                <input type="hidden" name="id_categoria" value="<?= $resultado['id_categoria'] ?>">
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
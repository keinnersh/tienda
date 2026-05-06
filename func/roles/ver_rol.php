<?php

include_once('../../conexion/conexion.php');

$conexion = conectar();

if ($conexion) {
    
    $consulta = $conexion->prepare("SELECT * FROM roles");

    $consulta->execute();

    $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>
<a href="../../index.php">Inicio</a>

<a href="insert_rol.php">Insertar</a>

<h2>Resultados de la consulta</h2>

<table border="*">
<tr>
    <th>id_rol</th>
    <th>rol</th>
    <th>Editar / Eliminar</th>
</tr>
<?php
foreach ($resultados as $resultado) {
    ?>
    <tr>
        <td><?= $resultado['id_rol']?></td>
        <td><?= $resultado['rol']?></td>
        <td>
            <a href="./update_rol.php?id=<?= $resultado['id_rol'] ?>">Editar</a>
            <form action="./delete_rol.php" method="post">
                <input type="hidden" name="id_rol" value="<?= $resultado['id_rol'] ?>">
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
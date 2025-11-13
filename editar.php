<?php
include("conexion.php");
$id = $_GET['id'];

$sql = "SELECT * FROM clientes WHERE clave = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<form action="update.php" method="POST">
    <input type="hidden" name="clave" value="<?php echo $row['clave']; ?>">
    Nombre: <input type="text" name="nombre" value="<?php echo $row['nombre']; ?>"><br>
    Dirección: <input type="text" name="direccion" value="<?php echo $row['direccion']; ?>"><br>
    Teléfono: <input type="text" name="telefono" value="<?php echo $row['telefono']; ?>"><br>
    <input type="submit" value="Actualizar">
</form>

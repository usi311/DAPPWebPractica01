<?php
include("conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM clientes WHERE clave = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':id', $id);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    echo "Error al eliminar.";
}
?>

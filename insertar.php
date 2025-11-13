<?php
include("conexion.php");

$nombre    = $_POST['nombre'];
$direccion = $_POST['direccion'];
$telefono  = $_POST['telefono'];

$sql = "INSERT INTO clientes (nombre, direccion, telefono) VALUES (:nombre, :direccion, :telefono)";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':nombre', $nombre);
$stmt->bindParam(':direccion', $direccion);
$stmt->bindParam(':telefono', $telefono);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    echo "Error al insertar.";
}
?>

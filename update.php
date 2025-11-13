<?php
include("conexion.php");

$clave     = $_POST['clave'];
$nombre    = $_POST['nombre'];
$direccion = $_POST['direccion'];
$telefono  = $_POST['telefono'];

$sql = "UPDATE clientes 
        SET nombre=:nombre, direccion=:direccion, telefono=:telefono 
        WHERE clave=:clave";

$stmt = $conexion->prepare($sql);
$stmt->bindParam(':nombre', $nombre);
$stmt->bindParam(':direccion', $direccion);
$stmt->bindParam(':telefono', $telefono);
$stmt->bindParam(':clave', $clave);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    echo "Error al actualizar.";
}
?>

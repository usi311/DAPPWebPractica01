<?php
$host = 'localhost';
$db   = 'crud_php';
$user = 'postgres';
$pass = 'l';
$port = '5432';

$dsn = "pgsql:host=$host;port=$port;dbname=$db;";

try {
    $conexion = new PDO($dsn, $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Debug: Conexión exitosa a PostgreSQL<br>";
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit; 
}
?>

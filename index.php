<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo " Debug: Entré a index.php<br>";


include_once("conexion.php");
echo " Debug: Pasé la conexión<br>";
?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD PHP + PostgreSQL</title>
    <meta charset="UTF-8">
</head>
<body>
    <h2>Agregar Cliente</h2>
    <form action="insertar.php" method="POST">
        Nombre: <input type="text" name="nombre" required><br>
        Dirección: <input type="text" name="direccion" required><br>
        Teléfono: <input type="text" name="telefono" required><br>
        <input type="submit" value="Guardar">
    </form>

    <h2>Lista de Clientes</h2>
    <table border="1">
        <tr>
            <th>Clave</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
        <?php
        try {
          
            $sql = "SELECT * FROM clientes ORDER BY clave ASC";
            $stmt = $conexion->query($sql);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>".$row['clave']."</td>
                        <td>".$row['nombre']."</td>
                        <td>".$row['direccion']."</td>
                        <td>".$row['telefono']."</td>
                        <td>
                            <a href='editar.php?id=".$row['clave']."'>Editar</a> | 
                            <a href='eliminar.php?id=".$row['clave']."'>Eliminar</a>
                        </td>
                      </tr>";
            }
        } catch (PDOException $e) {
            echo "<tr><td colspan='5'>Error al obtener clientes: ".$e->getMessage()."</td></tr>";
        }
        ?>
    </table>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Editar contacto</title>
</head>
<body>
    <h1>Editar Contacto</h1>
    <?php
    include("db.php");

    if (!isset($_GET['clave'])) {
        die("❌ Falta la clave.");
    }

    $clave = $_GET['clave'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $direccion = $_POST['direccion'];

        $query = "UPDATE agenda SET nombre=$1, telefono=$2, direccion=$3 WHERE clave=$4";
        $result = pg_query_params($conn, $query, array($nombre, $telefono, $direccion, $clave));

        if ($result) {
            echo "<p style='color:green;'>✅ Contacto actualizado</p>";
        } else {
            echo "<p style='color:red;'>❌ Error al actualizar</p>";
        }
    }

    $res = pg_query_params($conn, "SELECT * FROM agenda WHERE clave=$1", array($clave));
    $row = pg_fetch_assoc($res);
    ?>

    <form method="post">
        Nombre: <input type="text" name="nombre" value="<?php echo $row['nombre']; ?>" required><br><br>
        Teléfono: <input type="text" name="telefono" value="<?php echo $row['telefono']; ?>"><br><br>
        Dirección: <input type="text" name="direccion" value="<?php echo $row['direccion']; ?>"><br><br>
        <input type="submit" value="Actualizar">
    </form>
    <br>
    <a href="index.php">Volver</a>
</body>
</html>

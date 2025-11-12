<!DOCTYPE html>
<html>
<head>
    <title>Nuevo contacto</title>
</head>
<body>
    <h1>Agregar Contacto</h1>
    <form method="post">
        Nombre: <input type="text" name="nombre" required><br><br>
        Teléfono: <input type="text" name="telefono"><br><br>
        Dirección: <input type="text" name="direccion"><br><br>
        <input type="submit" value="Guardar">
    </form>
    <br>
    <a href="index.php">Volver</a>

    <?php
    include("db.php");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $direccion = $_POST['direccion'];

        $query = "INSERT INTO agenda (nombre, telefono, direccion) VALUES ($1, $2, $3)";
        $result = pg_query_params($conn, $query, array($nombre, $telefono, $direccion));

        if ($result) {
            echo "<p style='color:green;'>✅ Contacto agregado</p>";
        } else {
            echo "<p style='color:red;'>❌ Error al guardar</p>";
        }
    }
    ?>
</body>
</html>

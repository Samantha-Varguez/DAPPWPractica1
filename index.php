<!DOCTYPE html>
<html>
<head>
    <title>Agenda - CRUD</title>
</head>
<body>
    <h1>Lista de Contactos</h1>
    <a href="create.php">+ Nuevo contacto</a>
    <br><br>

    <?php
    include("db.php");

    $result = pg_query($conn, "SELECT * FROM agenda ORDER BY clave ASC");
    if (!$result) {
        echo "Error en la consulta.";
        exit;
    }

    echo "
    
    <table border='2' cellpadding='5'>
            <tr>
                <th>Clave</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>";

    while ($row = pg_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['clave']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['telefono']}</td>
                <td>{$row['direccion']}</td>
                <td>
                    <a href='update.php?clave={$row['clave']}'> Editar</a> |
                    <a href='delete.php?clave={$row['clave']}'> Borrar</a>
                </td>
              </tr>";
    }

    echo "</table>";
    ?>
</body>
</html>

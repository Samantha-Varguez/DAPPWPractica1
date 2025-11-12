<?php
include("db.php");

if (!isset($_GET['clave'])) {
    die("❌ Falta la clave.");
}

$clave = $_GET['clave'];

$query = "DELETE FROM agenda WHERE clave=$1";
$result = pg_query_params($conn, $query, array($clave));

if ($result) {
    echo "✅ Contacto eliminado.<br><br>";
} else {
    echo "❌ Error al eliminar.<br><br>";
}

echo "<a href='index.php'>Volver</a>";
?>

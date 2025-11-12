<?php
$host = "localhost";
$port = "5432";
$dbname = "agenda";
$user = "postgres";   
$password = "postgres"; 

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die(" Error de conexión: " . pg_last_error());
}
?>

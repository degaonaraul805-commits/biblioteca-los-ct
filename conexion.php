<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "biblioteca_los_ct";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Revisar conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Conexión satisfactoria";
?>
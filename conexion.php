<?php
$host = "localhost";
$user = "root";
$pass = ""; // Tu contraseña de MySQL (vacía por defecto en XAMPP)
$db   = "upstore";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sharkgym";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error en conexión: " . $conn->connect_error);
}
?>

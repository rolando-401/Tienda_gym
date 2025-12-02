<?php
// Archivo: db_config.php

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basededatos = "sharkgym";

// Crear conexión
$db = new mysqli($servidor, $usuario, $contrasena, $basededatos);

// Verificar conexión
if ($db->connect_error) {
    die("Error de conexión: " . $db->connect_error);
}
?>

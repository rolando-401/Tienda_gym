<?php
// Activar errores para depuración
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Incluir archivo de conexión con otro nombre
include 'db_config.php';

// Verificar que el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre_cliente'] ?? '';
    $correo = $_POST['correo_cliente'] ?? '';
    $pago   = $_POST['tipo_pago'] ?? '';

    // Validaciones básicas
    if (empty($nombre) || empty($correo) || empty($pago)) {
        die("Todos los campos son obligatorios.");
    }

    // Insertar en base de datos
    $sql = "INSERT INTO pedidos (nombre_cliente, correo_cliente, tipo_pago)
            VALUES (?, ?, ?)";

    $stmt = $db->prepare($sql);
    if (!$stmt) {
        die("Error al preparar consulta: " . $db->error);
    }

    $stmt->bind_param("sss", $nombre, $correo, $pago);

    if ($stmt->execute()) {
        echo "<h2>Registro exitoso</h2>";
        echo "<p>Gracias, $nombre. Tu pedido ha sido registrado.</p>";
    } else {
        echo "Error al guardar datos: " . $stmt->error;
    }

    $stmt->close();
}
?>

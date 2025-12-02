<?php
include "conexion.php";
header("Content-Type: text/html; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $producto = $_POST["producto"] ?? "";
    $costo = $_POST["precio"] ?? "";

    if (empty($producto)) {
        die("Error: No se recibió el producto.");
    }

    if (!is_numeric($costo) || $costo === "") {
        die("Error: El costo es inválido o está vacío.");
    }

    $sql = "INSERT INTO compras (producto, costo) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sd", $producto, $costo);

    if ($stmt->execute()) {
        echo "Compra realizada correctamente de: " . htmlspecialchars($producto) . 
             " por $" . htmlspecialchars($costo);
    } else {
        echo "Error al guardar la compra.";
    }

    $stmt->close();
    $conn->close();
}
?>

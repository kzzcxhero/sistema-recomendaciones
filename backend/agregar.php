<?php
include("../db/conexion.php");

$nombre = $_POST['nombre'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$categoria_id = $_POST['categoria_id'] ?? '';

if ($nombre && $categoria_id) {
    $sql = "INSERT INTO productos (nombre, descripcion, categoria_id) VALUES ('$nombre', '$descripcion', '$categoria_id')";
    if ($conn->query($sql)) {
        echo "✅ Producto agregado";
    } else {
        echo "❌ Error: " . $conn->error;
    }
} else {
    echo "⚠️ Datos incompletos";
}
?>

<?php
include("../db/conexion.php");

$sql = "SELECT p.id, p.nombre, p.descripcion, c.nombre AS categoria 
        FROM productos p
        JOIN categorias c ON p.categoria_id = c.id
        ORDER BY p.id DESC";

$result = $conn->query($sql);
$productos = [];

while($row = $result->fetch_assoc()) {
    $productos[] = $row;
}

echo json_encode($productos);
?>

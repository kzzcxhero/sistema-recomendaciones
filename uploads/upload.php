<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $categoria = $_POST["categoria"];
    $descripcion = $_POST["descripcion"];
    $imagen = "";

    if (!empty($_FILES["imagen"]["name"])) {
        $carpeta = "uploads/";
        $imagen = time() . "_" . basename($_FILES["imagen"]["name"]);
        $ruta = $carpeta . $imagen;

        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta)) {
            // Insertar producto en la BD
            $sql = "INSERT INTO productos (nombre, categoria, descripcion, imagen) 
                    VALUES ('$nombre', '$categoria', '$descripcion', '$imagen')";
            if ($conn->query($sql)) {
                echo "✅ Producto agregado correctamente.";
            } else {
                echo "❌ Error: " . $conn->error;
            }
        } else {
            echo "❌ Error al subir la imagen.";
        }
    }
}
?>

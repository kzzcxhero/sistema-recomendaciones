<?php
// api/productos.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db/conexion.php';

$method = $_SERVER['REQUEST_METHOD'];

// GET /api/productos => list all or filter by category ?categoria=1
if ($method === 'GET') {
    $categoria = isset($_GET['categoria']) ? intval($_GET['categoria']) : null;
    if ($categoria) {
        $stmt = $conn->prepare("SELECT p.*, c.nombre AS categoria FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.categoria_id = ? ORDER BY p.creado_en DESC");
        $stmt->bind_param('i', $categoria);
    } else {
        $stmt = $conn->prepare("SELECT p.*, c.nombre AS categoria FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id ORDER BY p.creado_en DESC");
    }
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    echo json_encode($rows);
    exit;
}

// POST /api/productos => create (multipart/form-data allowed)
if ($method === 'POST') {
    // Soportar multipart/form-data (archivo) o JSON
    $nombre = $_POST['nombre'] ?? null;
    $descripcion = $_POST['descripcion'] ?? null;
    $categoria_id = isset($_POST['categoria_id']) && $_POST['categoria_id'] !== '' ? intval($_POST['categoria_id']) : null;
    if (!$nombre) { http_response_code(400); echo json_encode(['error'=>'Nombre requerido']); exit; }

    // manejar imagen si llegó
    $imagenPath = null;
    if (!empty($_FILES['imagen']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $fname = time() . '_' . basename($_FILES['imagen']['name']);
        $target = $uploadDir . $fname;
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $target)) {
            // guardar ruta relativa
            $imagenPath = 'uploads/' . $fname;
        }
    }

    $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, categoria_id, imagen) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('sdis', $nombre, $descripcion, $categoria_id, $imagenPath);
    // si categoria_id es null, bind_param con 'i' no acepta null bien; en ese caso usamos workaround:
    // create dynamic query when categoria_id is null (but for simplicity we cast to null string)
    // We'll implement safer: change to ssss and cast categoria_id to string or null:
    $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, categoria_id, imagen) VALUES (?, ?, ?, ?)");
    $catParam = $categoria_id !== null ? $categoria_id : null;
    $stmt->bind_param('ssis', $nombre, $descripcion, $catParam, $imagenPath);
    // Note: mysqli bind for nullable int: use 's' and pass null as null; or use two queries.
    // Simpler approach: use this prepared query:
    $sql = "INSERT INTO productos (nombre, descripcion, categoria_id, imagen) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssis', $nombre, $descripcion, $catParam, $imagenPath);
    if ($stmt->execute()) {
        echo json_encode(['success'=>true, 'id'=>$stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['error'=>$stmt->error]);
    }
    exit;
}

// DELETE /api/productos?id=#
if ($method === 'DELETE') {
    parse_str(file_get_contents("php://input"), $delVars);
    $id = isset($delVars['id']) ? intval($delVars['id']) : 0;
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'id requerido']); exit; }
    // eliminar imagen si existe
    $res = $conn->query("SELECT imagen FROM productos WHERE id = $id");
    if ($row = $res->fetch_assoc()) {
        if (!empty($row['imagen']) && file_exists(__DIR__ . '/../' . $row['imagen'])) {
            @unlink(__DIR__ . '/../' . $row['imagen']);
        }
    }
    $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) echo json_encode(['success'=>true]);
    else { http_response_code(500); echo json_encode(['error'=>$stmt->error]); }
    exit;
}

// PUT /api/productos (update) - expect JSON or form with id
if ($method === 'PUT' || $method === 'PATCH') {
    parse_str(file_get_contents("php://input"), $putVars);
    $id = isset($putVars['id']) ? intval($putVars['id']) : 0;
    $nombre = $putVars['nombre'] ?? null;
    $descripcion = $putVars['descripcion'] ?? null;
    $categoria_id = isset($putVars['categoria_id']) && $putVars['categoria_id'] !== '' ? intval($putVars['categoria_id']) : null;
    if (!$id || !$nombre) { http_response_code(400); echo json_encode(['error'=>'id y nombre requeridos']); exit; }

    $sql = "UPDATE productos SET nombre = ?, descripcion = ?, categoria_id = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssii', $nombre, $descripcion, $categoria_id, $id);
    if ($stmt->execute()) echo json_encode(['success'=>true]);
    else { http_response_code(500); echo json_encode(['error'=>$stmt->error]); }
    exit;
}

http_response_code(405);
echo json_encode(['error'=>'Method not allowed']);

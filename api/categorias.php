<?php
// api/categorias.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db/conexion.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $sql = "SELECT id, nombre FROM categorias ORDER BY nombre";
    $res = $conn->query($sql);
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    echo json_encode($rows);
    exit;
}

// (Opcional) POST to add category
if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre = $data['nombre'] ?? '';
    if (!$nombre) { http_response_code(400); echo json_encode(['error'=>'Nombre requerido']); exit; }
    $stmt = $conn->prepare("INSERT INTO categorias (nombre) VALUES (?)");
    $stmt->bind_param('s', $nombre);
    if ($stmt->execute()) echo json_encode(['success'=>true, 'id'=>$stmt->insert_id]);
    else { http_response_code(500); echo json_encode(['error'=>$stmt->error]); }
    exit;
}

http_response_code(405);
echo json_encode(['error'=>'Method not allowed']);

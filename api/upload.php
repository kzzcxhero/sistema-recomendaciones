<?php
// api/upload.php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }

$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if (empty($_FILES['imagen']['name'])) { http_response_code(400); echo json_encode(['error'=>'No file']); exit; }

$f = $_FILES['imagen'];
$fname = time() . '_' . basename($f['name']);
$target = $uploadDir . $fname;
if (move_uploaded_file($f['tmp_name'], $target)) {
    echo json_encode(['success'=>true, 'path'=>'uploads/' . $fname]);
} else {
    http_response_code(500);
    echo json_encode(['error'=>'upload failed']);
}

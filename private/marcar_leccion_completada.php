<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Usuario no autenticado.']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$leccion_id = isset($data['leccion_id']) ? (int)$data['leccion_id'] : 0;
$alumno_id = $_SESSION['user_id'];

if ($leccion_id > 0) {
    $stmt = $conn->prepare("INSERT INTO lecciones_completadas (alumno_id, leccion_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE fecha_completada = CURRENT_TIMESTAMP");
    $stmt->bind_param("ii", $alumno_id, $leccion_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al guardar el progreso.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'ID de lección no válido.']);
}

$conn->close();
?>
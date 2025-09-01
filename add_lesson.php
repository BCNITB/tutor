<?php
require_once 'private/db_connection.php';

$curso_id = 1; // ID del curso "Python Básico"
$titulo = 'Variables Game';
$contenido = 'python/beginer/variables_game.html';
$orden = 4;

$sql = "INSERT INTO lecciones (curso_id, titulo, contenido, orden) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("issi", $curso_id, $titulo, $contenido, $orden);

if ($stmt->execute()) {
    echo "Nueva lección añadida correctamente.";
} else {
    echo "Error al añadir la lección: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
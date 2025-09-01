<?php
session_start();
include_once 'private/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_rol = $_SESSION['rol'] ?? 'guest';

// Redirigir a theory.php si el usuario es un estudiante
if ($user_rol == 'estudiante') {
    header('Location: student_dashboard.php');
    exit;
} elseif ($user_rol == 'profesor') {
    header('Location: teacher_dashboard.php');
    exit;
} elseif ($user_rol == 'administrador') {
    header('Location: admin_dashboard.php');
    exit;
}
?>
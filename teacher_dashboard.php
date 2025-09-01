<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'profesor') {
    header("Location: login.php");
    exit();
}
require_once 'private/db_connection.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Profesor</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/custom.css?v=1.1">
</head>
<body>
    <?php include 'private/teacher_sidebar.php'; ?>
    <div class="main-content">
        <div class="container-fluid">
            <h1>Bienvenido, Profesor</h1>
            <p>Aquí podrás ver la evolución de tus alumnos y gestionar tus cursos.</p>
            <!-- Student progress and course management will be added here -->
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mainContent = document.querySelector('.main-content');

            if (sidebarToggle && sidebar && mainContent) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('collapsed');
                });
            }
        });
    </script>
</body>
</html>

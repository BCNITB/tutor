<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'profesor') {
    header("Location: login.php");
    exit();
}
require_once 'private/db_connection.php';

$teacher_id = $_SESSION['user_id'];

// Fetch courses assigned to the teacher
$stmt = $conn->prepare("
    SELECT c.id, c.titulo, c.descripcion
    FROM cursos c
    JOIN cursos_profesores cp ON c.id = cp.curso_id
    WHERE cp.profesor_id = ?
");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$courses = $result->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Cursos</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/custom.css?v=1.1">
</head>
<body>
    <?php include 'private/teacher_sidebar.php'; ?>
    <div class="main-content">
        <div class="container-fluid">
            <h1>Mis Cursos</h1>
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre del Curso</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($course['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($course['descripcion']); ?></td>
                            <td>
                                <a href="manage_lecciones.php?course_id=<?php echo $course['id']; ?>" class="btn btn-info btn-sm">Gestionar Lecciones</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
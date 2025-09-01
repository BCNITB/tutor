<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'profesor') {
    header("Location: login.php");
    exit();
}
require_once 'private/db_connection.php';

$teacher_id = $_SESSION['user_id'];

// Fetch students assigned to the teacher
$stmt = $conn->prepare("
    SELECT 
        u.nombre_completo as full_name, 
        u.correo_electronico, 
        c.titulo as course_name, 
        i.id as inscripcion_id,
        (SELECT COUNT(*) FROM lecciones WHERE curso_id = c.id) as total_lessons
    FROM inscripciones i
    JOIN usuarios u ON i.alumno_id = u.id
    JOIN cursos c ON i.curso_id = c.id
    WHERE i.profesor_id = ?
");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$students = $result->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Alumnos</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/custom.css?v=1.1">
</head>
<body>
    <?php include 'private/teacher_sidebar.php'; ?>
    <div class="main-content">
        <div class="container-fluid">
            <h1>Mis Alumnos</h1>
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Curso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['correo_electronico']); ?></td>
                            <td><?php echo htmlspecialchars($student['course_name']); ?></td>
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
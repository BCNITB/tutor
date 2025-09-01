<?php
session_start();
require_once 'private/db_connection.php';

// Verificar si el usuario está logueado y es estudiante
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'estudiante') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Obtener cursos completados del estudiante
$stmt = $conn->prepare("
    SELECT
        c.titulo as course_name,
        c.descripcion,
        i.fecha_inscripcion
    FROM
        inscripciones i
    JOIN
        cursos c ON i.curso_id = c.id
    WHERE
        i.alumno_id = ? AND i.estado = 'completado'
    ORDER BY
        i.fecha_inscripcion DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cursos_completados = $result->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Cursos - Python Pro-Tutor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/custom.css?v=1.1">
</head>
<body>
    <div class="wrapper">
        <?php include 'private/student_sidebar.php'; ?>

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-history"></i> Historial de Cursos</h1>
                <a href="student_dashboard.php" class="btn btn-secondary">Volver al Panel</a>
            </div>

            <?php if (empty($cursos_completados)): ?>
                <div class="alert alert-info" role="alert">
                    Aún no has completado ningún curso.
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($cursos_completados as $curso): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($curso['course_name']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($curso['descripcion']); ?></p>
                                    <p class="card-text"><small class="text-muted">Completado el <?php echo htmlspecialchars(date('d/m/Y', strtotime($curso['fecha_inscripcion']))); ?></small></p>
                                    <a href="#" class="btn btn-primary">Revisar Curso</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
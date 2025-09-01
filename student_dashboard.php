<?php
session_start();
require_once 'private/db_connection.php';

// Verificar si el usuario es estudiante
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'estudiante') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Obtener cursos del estudiante
$stmt_cursos = $conn->prepare("
    SELECT
        c.id as course_id,
        c.titulo as course_name,
        c.descripcion,
        i.estado as estado_inscripcion
    FROM
        inscripciones i
    JOIN
        cursos c ON i.curso_id = c.id
    WHERE
        i.alumno_id = ?
    ORDER BY
        c.titulo
");
$stmt_cursos->bind_param("i", $user_id);
$stmt_cursos->execute();
$cursos_result = $stmt_cursos->get_result();
$cursos = $cursos_result->fetch_all(MYSQLI_ASSOC);
$stmt_cursos->close();

$cursos_activos = [];
$cursos_completados = [];
$cursos_pendientes_pausados = [];

foreach ($cursos as $curso) {
    // Para cada curso, obtener la primera lección
    $stmt_leccion = $conn->prepare("SELECT id FROM lecciones WHERE curso_id = ? ORDER BY orden ASC LIMIT 1");
    $stmt_leccion->bind_param("i", $curso['course_id']);
    $stmt_leccion->execute();
    $leccion_result = $stmt_leccion->get_result();
    $primera_leccion = $leccion_result->fetch_assoc();
    $stmt_leccion->close();
    $curso['primera_leccion_id'] = $primera_leccion ? $primera_leccion['id'] : null;

    if ($curso['estado_inscripcion'] == 'activo') {
        $cursos_activos[] = $curso;
    } elseif ($curso['estado_inscripcion'] == 'completado') {
        $cursos_completados[] = $curso;
    } else {
        $cursos_pendientes_pausados[] = $curso;
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Estudiante - Python Pro-Tutor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/custom.css?v=1.1">
</head>
<body>
    <div class="wrapper">
        <?php include 'private/student_sidebar.php'; ?>

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-user-graduate"></i> Panel del Estudiante</h1>
                <div>
                    <a href="view_profile.php" class="btn btn-secondary">Ver mi perfil</a>
                </div>
            </div>

            <?php if (empty($cursos)): ?>
                <div class="alert alert-info" role="alert">
                    Aún no estás inscrito en ningún curso. ¡Explora nuestras ofertas!
                </div>
            <?php endif; ?>

            <?php if (!empty($cursos_activos)): ?>
                <h2>Cursos Activos</h2>
                <div class="row">
                    <?php foreach ($cursos_activos as $curso): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($curso['course_name']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($curso['descripcion']); ?></p>
                                    <?php if ($curso['primera_leccion_id']): ?>
                                        <a href="lesson_content.php?id=<?php echo htmlspecialchars($curso['primera_leccion_id']); ?>" class="btn btn-primary">Iniciar Curso</a>
                                    <?php else: ?>
                                        <p class="text-muted">Este curso aún no tiene lecciones.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($cursos_pendientes_pausados)): ?>
                <h2>Cursos Pendientes / Pausados</h2>
                <div class="row">
                    <?php foreach ($cursos_pendientes_pausados as $curso): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($curso['course_name']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($curso['descripcion']); ?></p>
                                    <span class="badge bg-warning"><?php echo htmlspecialchars(ucfirst($curso['estado_inscripcion'])); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($cursos_completados)): ?>
                <h2>Cursos Completados</h2>
                <div class="row">
                    <?php foreach ($cursos_completados as $curso): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($curso['course_name']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($curso['descripcion']); ?></p>
                                    <span class="badge bg-success">Completado</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

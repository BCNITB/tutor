<?php
session_start();
require_once 'private/db_connection.php';

// Verificar si el usuario está logueado y es estudiante
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'estudiante') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['inscribirse'])) {
    $curso_id = $_POST['curso_id'];

    // Verificar si el alumno ya está inscrito
    $stmt_check = $conn->prepare("SELECT id FROM inscripciones WHERE alumno_id = ? AND curso_id = ?");
    $stmt_check->bind_param("ii", $user_id, $curso_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $message = '<div class="alert alert-warning">Ya estás inscrito en este curso.</div>';
    } else {
        // Inscribir al alumno
        $stmt_inscribir = $conn->prepare("INSERT INTO inscripciones (alumno_id, curso_id, estado) VALUES (?, ?, 'pendiente')");
        $stmt_inscribir->bind_param("ii", $user_id, $curso_id);
        if ($stmt_inscribir->execute()) {
            $message = '<div class="alert alert-success">Inscripción solicitada correctamente.</div>';
        } else {
            $message = '<div class="alert alert-danger">Error al solicitar la inscripción.</div>';
        }
    }
}

// Obtener todos los cursos en los que el alumno no está inscrito
$stmt_cursos = $conn->prepare("
    SELECT c.id, c.titulo, c.descripcion, c.categoria, c.nivel
    FROM cursos c
    WHERE c.id NOT IN (SELECT curso_id FROM inscripciones WHERE alumno_id = ?)
    ORDER BY c.titulo
");
$stmt_cursos->bind_param("i", $user_id);
$stmt_cursos->execute();
$result_cursos = $stmt_cursos->get_result();
$cursos = $result_cursos->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Cursos - Tutor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/custom.css?v=1.1">
</head>
<body>
    <div class="wrapper">
        <?php include 'private/student_sidebar.php'; ?>

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-book"></i> Inscribirse a Cursos</h1>
                <a href="student_dashboard.php" class="btn btn-secondary">Volver al Panel</a>
            </div>

            <?php echo $message; ?>

            <div class="row">
                <?php if (empty($cursos)): ?>
                    <div class="col">
                        <div class="alert alert-info">No hay cursos disponibles para inscribirse en este momento.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($cursos as $curso): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($curso['titulo']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($curso['descripcion']); ?></p>
                                    <p class="card-text">
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($curso['categoria']); ?></span>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($curso['nivel']); ?></span>
                                    </p>
                                    <form method="post">
                                        <input type="hidden" name="curso_id" value="<?php echo $curso['id']; ?>">
                                        <button type="submit" name="inscribirse" class="btn btn-success">Inscribirse</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
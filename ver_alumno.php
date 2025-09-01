<?php
session_start();
require_once 'private/db_connection.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: index.php');
    exit;
}

$alumno_id = $_GET['id'] ?? null;

if (!$alumno_id) {
    header('Location: manage_usuarios.php?error=' . urlencode('ID de alumno no proporcionado.'));
    exit;
}

// Obtener información del alumno
$stmt_alumno = $conn->prepare("SELECT id, nombre_usuario, correo_electronico, rol, fecha_creacion FROM usuarios WHERE id = ? AND rol = 'estudiante'");
$stmt_alumno->bind_param("i", $alumno_id);
$stmt_alumno->execute();
$result_alumno = $stmt_alumno->get_result();
$alumno = $result_alumno->fetch_assoc();

if (!$alumno) {
    header('Location: manage_usuarios.php?error=' . urlencode('Alumno no encontrado.'));
    exit;
}

// Obtener inscripciones del alumno
$stmt_inscripciones = $conn->prepare("
    SELECT
        i.id as inscripcion_id,
        c.titulo as course_name,
        u.nombre_usuario as tutor_name,
        i.estado as estado_inscripcion,
        i.fecha_inscripcion
    FROM
        inscripciones i
    JOIN
        cursos c ON i.curso_id = c.id
    LEFT JOIN
        usuarios u ON i.profesor_id = u.id
    WHERE
        i.alumno_id = ?
    ORDER BY
        i.fecha_inscripcion ASC
");
$stmt_inscripciones->bind_param("i", $alumno_id);
$stmt_inscripciones->execute();
$result_inscripciones = $stmt_inscripciones->get_result();
$inscripciones = $result_inscripciones->fetch_all(MYSQLI_ASSOC);

// Obtener todos los tutores (para información relevante)
$tutores_result = $conn->query("SELECT id, nombre_usuario, correo_electronico FROM usuarios WHERE rol = 'profesor' ORDER BY nombre_usuario ASC");
$tutores = $tutores_result->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?php echo htmlspecialchars($alumno['nombre_usuario']); ?> - Tutor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/custom.css?v=1.1">
</head>
<body>
    <a href="#main-content" class="visually-hidden-focusable">Saltar al contenido principal</a>
    <div class="wrapper">
        <?php include 'private/admin_sidebar.php'; ?>

        <div class="main-content" id="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-user"></i> Perfil de Alumno: <?php echo htmlspecialchars($alumno['nombre_usuario']); ?></h1>
                <a href="manage_usuarios.php" class="btn btn-secondary">Volver a Gestión de Usuarios</a>
            </div>

            <div class="card mb-4">
                <div class="card-header">Información General</div>
                <div class="card-body">
                    <p><strong>Nombre de Usuario:</strong> <?php echo htmlspecialchars($alumno['nombre_usuario']); ?></p>
                    <p><strong>Correo Electrónico:</strong> <?php echo htmlspecialchars($alumno['correo_electronico']); ?></p>
                    <p><strong>Rol:</strong> <?php echo htmlspecialchars($alumno['rol']); ?></p>
                    <p><strong>Fecha de Registro:</strong> <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($alumno['fecha_creacion']))); ?></p>
                </div>
            </div>

            <h2 class="mt-5">Cursos Inscritos</h2>
            <?php if (empty($inscripciones)): ?>
                <p class="alert alert-info">Este alumno no está inscrito en ningún curso.</p>
            <?php else: ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Tutor Asignado</th>
                            <th>Estado</th>
                            <th>Fecha Inscripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inscripciones as $inscripcion): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($inscripcion['course_name']); ?></td>
                                <td><?php echo htmlspecialchars($inscripcion['tutor_name'] ?? 'Sin asignar'); ?></td>
                                <td><?php echo htmlspecialchars($inscripcion['estado_inscripcion']); ?></td>
                                <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($inscripcion['fecha_inscripcion']))); ?></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-primary">Ver Progreso Detallado</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <h2 class="mt-5">Tutores Disponibles</h2>
            <?php if (empty($tutores)): ?>
                <p class="alert alert-warning">No hay tutores registrados en el sistema.</p>
            <?php else: ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo Electrónico</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tutores as $tutor): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($tutor['nombre_usuario']); ?></td>
                                <td><?php echo htmlspecialchars($tutor['correo_electronico']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
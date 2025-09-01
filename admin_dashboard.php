<?php
session_start();
require_once 'private/db_connection.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: index.php');
    exit;
}

// Obtener estadísticas generales
$total_alumnos_result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'estudiante'");
$total_alumnos = $total_alumnos_result->fetch_assoc()['total'];

$total_tutores_result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'profesor'");
$total_tutores = $total_tutores_result->fetch_assoc()['total'];

$total_cursos_result = $conn->query("SELECT COUNT(*) as total FROM cursos");
$total_cursos = $total_cursos_result->fetch_assoc()['total'];

$total_lecciones_result = $conn->query("SELECT COUNT(*) as total FROM lecciones");
$total_lecciones = $total_lecciones_result->fetch_assoc()['total'];

// Obtener alumnos
$alumnos_result = $conn->query("
    SELECT 
        u.id as user_id, 
        u.nombre_usuario as username, 
        u.nombre_completo as full_name, 
        c.titulo as course_name,
        t.nombre_usuario as tutor_nombre
    FROM usuarios u
    LEFT JOIN inscripciones i ON u.id = i.alumno_id AND i.estado = 'activo'
    LEFT JOIN cursos c ON i.curso_id = c.id
    LEFT JOIN usuarios t ON i.profesor_id = t.id
    WHERE u.rol = 'estudiante'
");
$alumnos = $alumnos_result->fetch_all(MYSQLI_ASSOC);

// Obtener tutores y el número de alumnos asignados a través de inscripciones
$tutores_result = $conn->query("
    SELECT
        t.id as user_id,
        t.nombre_completo as full_name,
        COUNT(i.id) as num_alumnos_asignados
    FROM
        usuarios t
    LEFT JOIN
        inscripciones i ON t.id = i.profesor_id
    WHERE
        t.rol = 'profesor'
    GROUP BY
        t.id, t.nombre_completo
    ORDER BY
        t.nombre_completo
");
$tutores = $tutores_result->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Python Pro-Tutor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/custom.css?v=1.1">
    </head>
<body>
    <a href="#main-content" class="visually-hidden-focusable">Saltar al contenido principal</a>
    <div class="wrapper">
        <?php include 'private/admin_sidebar.php'; ?>

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard de Administración</h1>
                <a href="index.php" class="btn btn-secondary">Volver a la Plataforma</a>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-header">Total Alumnos</div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $total_alumnos; ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-header">Total Tutores</div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $total_tutores; ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-info mb-3">
                        <div class="card-header">Total Cursos</div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $total_cursos; ?></h5>
                        </div>
                    </div>
                </div>
            </div>

            <h2>Alumnos</h2>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th>Curso Actual</th>
                        <th>Profesor Asignado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $alumno): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($alumno['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($alumno['username']); ?></td>
                            <td><?php echo htmlspecialchars($alumno['course_name'] ?? 'No inscrito'); ?></td>
                            <td><?php echo htmlspecialchars($alumno['tutor_nombre'] ?? 'Sin asignar'); ?></td>
                            <td>
                                <a href="ver_alumno.php?id=<?php echo $alumno['user_id']; ?>" class="btn btn-sm btn-info">Ver Perfil</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h2>Tutores</h2>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Alumnos Asignados</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tutores as $tutor): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($tutor['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($tutor['num_alumnos_asignados']); ?></td>
                            <td>
                                <a href="manage_usuarios.php?action=view_tutor_students&id=<?php echo $tutor['user_id']; ?>" class="btn btn-sm btn-info">Ver Alumnos</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h2 class="mt-5">Cursos y Lecciones</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-header">Total Lecciones</div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $total_lecciones; ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card text-white bg-info mb-3">
                        <div class="card-header">Total Cursos</div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $total_cursos; ?></h5>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
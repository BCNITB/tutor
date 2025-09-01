<?php
session_start();
require_once 'private/db_connection.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: index.php');
    exit;
}

$message = '';
$message_type = '';

// Reasignar tutor
if (isset($_POST['reasignar'])) {
    $alumno_id = $_POST['alumno_id'];
    $tutor_id = $_POST['tutor_id'];

    $stmt = $conn->prepare("UPDATE usuarios SET profesor_id = ? WHERE id = ?");
    $stmt->bind_param("ii", $tutor_id, $alumno_id);
    $stmt->execute();
    $message = "Tutor reasignado exitosamente.";
}

// Actualizar estado de inscripción
if (isset($_POST['update_inscripcion_status'])) {
    $inscripcion_id = $_POST['inscripcion_id'];
    $new_estado = $_POST['new_estado'];

    try {
        $stmt = $conn->prepare("UPDATE inscripciones SET estado = ? WHERE id = ?");
        $stmt->bind_param("si", $new_estado, $inscripcion_id);
        $stmt->execute();
        $message = 'Estado de inscripción actualizado a "' . htmlspecialchars($new_estado) . '" exitosamente.';
        $message_type = 'success';
    } catch (mysqli_sql_exception $e) {
        $message = 'Error al actualizar el estado de inscripción: ' . $e->getMessage();
        $message_type = 'danger';
    }
}

// Añadir nueva inscripción
if (isset($_POST['add_inscripcion'])) {
    $alumno_id = $_POST['alumno_id_inscripcion'];
    $course_id = $_POST['course_id_inscripcion'];
    $tutor_id = $_POST['tutor_id_inscripcion'] ?: null; // Use null if no tutor selected

    try {
        // Check if the student is already enrolled in this course
        $stmt_check = $conn->prepare("SELECT COUNT(*) as count FROM inscripciones WHERE alumno_id = ? AND curso_id = ?");
        $stmt_check->bind_param("ii", $alumno_id, $course_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        $row_check = $result_check->fetch_assoc();
        if ($row_check['count'] > 0) {
            $message = 'El alumno ya está inscrito en este curso.';
            $message_type = 'danger';
        } else {
            $stmt_active_courses = $conn->prepare("SELECT COUNT(*) as count FROM inscripciones WHERE alumno_id = ? AND estado = 'activo'");
            $stmt_active_courses->bind_param("i", $alumno_id);
            $stmt_active_courses->execute();
            $result_active = $stmt_active_courses->get_result();
            $row_active = $result_active->fetch_assoc();
            $has_active_courses = $row_active['count'] > 0;

            $estado_inscripcion = $has_active_courses ? 'pendiente' : 'activo';

            $stmt = $conn->prepare("INSERT INTO inscripciones (alumno_id, curso_id, profesor_id, estado) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiis", $alumno_id, $course_id, $tutor_id, $estado_inscripcion);
            $stmt->execute();
            $message = 'Inscripción añadida exitosamente. Estado: ' . $estado_inscripcion;
            $message_type = 'success';
        }
    } catch (mysqli_sql_exception $e) {
        $message = 'Error al añadir inscripción: ' . $e->getMessage();
        $message_type = 'danger';
    }
}

// Obtener todos los alumnos
$alumnos_result = $conn->query("
    SELECT 
        u.id as user_id, 
        u.nombre_usuario as username, 
        u.nombre_completo as full_name, 
        c.titulo as course_name,
        t.nombre_usuario as tutor_nombre
    FROM usuarios u
    LEFT JOIN inscripciones i ON u.id = i.alumno_id AND i.estado IN ('activo', 'pendiente')
    LEFT JOIN cursos c ON i.curso_id = c.id
    LEFT JOIN usuarios t ON i.profesor_id = t.id
    WHERE u.rol = 'estudiante'
");
$alumnos = $alumnos_result->fetch_all(MYSQLI_ASSOC);

$all_alumnos_result = $conn->query("SELECT id, nombre_usuario, nombre_completo FROM usuarios WHERE rol = 'estudiante'");
$all_alumnos = $all_alumnos_result->fetch_all(MYSQLI_ASSOC);

// Obtener todos los tutores
$tutores_result = $conn->query("SELECT id, nombre_usuario FROM usuarios WHERE rol = 'profesor'");
$tutores = $tutores_result->fetch_all(MYSQLI_ASSOC);

$inscripciones_alumno = [];
$selected_alumno_id = $_GET['view_alumno_inscripciones'] ?? null;

if ($selected_alumno_id) {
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
    $stmt_inscripciones->bind_param("i", $selected_alumno_id);
    $stmt_inscripciones->execute();
    $result_inscripciones = $stmt_inscripciones->get_result();
    $inscripciones_alumno = $result_inscripciones->fetch_all(MYSQLI_ASSOC);
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Alumnos y Tutores</title>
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
                <h1><i class="fas fa-users"></i> Gestionar Alumnos y Tutores</h1>
                <a href="admin_dashboard.php" class="btn btn-secondary">Volver al Dashboard</a>
            </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <h2>Alumnos</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre Alumno</th>
                    <th>Curso Actual</th>
                    <th>Profesor Asignado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alumnos as $alumno): ?>
                    <tr>
                        <td><a href="ver_alumno.php?id=<?php echo $alumno['user_id']; ?>"><?php echo htmlspecialchars($alumno['full_name']); ?></a></td>
                        <td><?php echo htmlspecialchars($alumno['course_name'] ?? 'No inscrito'); ?></td>
                        <td><?php echo htmlspecialchars($alumno['tutor_nombre'] ?? 'Sin asignar'); ?></td>
                        <td>
                            <a href="ver_alumno.php?id=<?php echo $alumno['user_id']; ?>" class="btn btn-primary btn-sm">Ver Perfil</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2 class="mt-5">Gestionar Inscripciones de Alumnos en Cursos</h2>
        <div class="card mb-4">
            <div class="card-header">
                Añadir Nueva Inscripción
            </div>
            <div class="card-body">
                <form method="post" action="manage_usuarios.php">
                    <div class="mb-3">
                        <label for="alumno_id_inscripcion" class="form-label">Seleccionar Alumno</label>
                        <select class="form-select" id="alumno_id_inscripcion" name="alumno_id_inscripcion" required>
                            <option value="">-- Seleccionar Alumno --</option>
                            <?php foreach ($all_alumnos as $alumno): ?>
                                <option value="<?php echo $alumno['id']; ?>"><?php echo htmlspecialchars($alumno['nombre_completo']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="course_id_inscripcion" class="form-label">Seleccionar Curso</label>
                        <select class="form-select" id="course_id_inscripcion" name="course_id_inscripcion" required>
                            <option value="">-- Seleccionar Curso --</option>
                            <?php
                            $cursos_result = $conn->query("SELECT id, titulo FROM cursos ORDER BY titulo ASC");
                            $cursos = $cursos_result->fetch_all(MYSQLI_ASSOC);
                            foreach ($cursos as $curso): ?>
                                <option value="<?php echo $curso['id']; ?>"><?php echo htmlspecialchars($curso['titulo']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tutor_id_inscripcion" class="form-label">Asignar Tutor (Opcional)</label>
                        <select class="form-select" id="tutor_id_inscripcion" name="tutor_id_inscripcion">
                            <option value="">-- Sin Tutor --</option>
                            <?php foreach ($tutores as $tutor): ?>
                                <option value="<?php echo $tutor['id']; ?>"><?php echo htmlspecialchars($tutor['nombre_usuario']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" name="add_inscripcion" class="btn btn-primary">Añadir Inscripción</button>
                </form>
            </div>
        </div>

        <h3 class="mt-5">Inscripciones Existentes</h3>
        <div class="mb-3">
            <label for="select_alumno_inscripciones" class="form-label">Ver Inscripciones de:</label>
            <select class="form-select" id="select_alumno_inscripciones" name="select_alumno_inscripciones">
                <option value="">-- Seleccionar Alumno --</option>
                <?php foreach ($all_alumnos as $alumno): ?>
                    <option value="<?php echo $alumno['id']; ?>" <?php echo ($selected_alumno_id == $alumno['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($alumno['nombre_completo']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div id="inscripciones_alumno_table">
            <?php if ($selected_alumno_id && empty($inscripciones_alumno)): ?>
                <p class="alert alert-info">Este alumno no tiene inscripciones.</p>
            <?php elseif ($selected_alumno_id && !empty($inscripciones_alumno)): ?>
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
                        <?php foreach ($inscripciones_alumno as $inscripcion): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($inscripcion['course_name']); ?></td>
                                <td><?php echo htmlspecialchars($inscripcion['tutor_name'] ?? 'Sin asignar'); ?></td>
                                <td><?php echo htmlspecialchars($inscripcion['estado_inscripcion']); ?></td>
                                <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($inscripcion['fecha_inscripcion']))); ?></td>
                                <td>
                                    <?php if ($inscripcion['estado_inscripcion'] === 'pendiente'): ?>
                                        <form method="post" action="manage_usuarios.php?view_alumno_inscripciones=<?php echo $selected_alumno_id; ?>" style="display:inline;">
                                            <input type="hidden" name="inscripcion_id" value="<?php echo $inscripcion['inscripcion_id']; ?>">
                                            <input type="hidden" name="new_estado" value="activo">
                                            <button type="submit" name="update_inscripcion_status" class="btn btn-success btn-sm">Activar</button>
                                        </form>
                                    <?php elseif ($inscripcion['estado_inscripcion'] === 'activo'): ?>
                                        <form method="post" action="manage_usuarios.php?view_alumno_inscripciones=<?php echo $selected_alumno_id; ?>" style="display:inline;">
                                            <input type="hidden" name="inscripcion_id" value="<?php echo $inscripcion['inscripcion_id']; ?>">
                                            <input type="hidden" name="new_estado" value="pendiente">
                                            <button type="submit" name="update_inscripcion_status" class="btn btn-warning btn-sm">Poner Pendiente</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted">Selecciona un alumno para ver sus inscripciones.</p>
            <?php endif; ?>
        </div>

    <script>
            document.getElementById('select_alumno_inscripciones').addEventListener('change', function() {
                const alumnoId = this.value;
                if (alumnoId) {
                    window.location.href = 'manage_usuarios.php?view_alumno_inscripciones=' + alumnoId;
                } else {
                    window.location.href = 'manage_usuarios.php'; // Clear selection
                }
            });

            // Keep the selected student in the dropdown after page reload
            const urlParams = new URLSearchParams(window.location.search);
            const selectedAlumnoId = urlParams.get('view_alumno_inscripciones');
            if (selectedAlumnoId) {
                document.getElementById('select_alumno_inscripciones').value = selectedAlumnoId;
            }
        </script>
    </div>
</body>
</html>
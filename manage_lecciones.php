<?php
session_start();
require_once 'private/db_connection.php';

// Verificar si el usuario es administrador o profesor
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['rol'], ['administrador', 'profesor'])) {
    header('Location: index.php');
    exit;
}

$message = '';
$edit_lesson = null;
$course_id = $_GET['course_id'] ?? null;

if ($_SESSION['rol'] === 'profesor') {
    $teacher_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM cursos_profesores WHERE profesor_id = ? AND curso_id = ?");
    $stmt->bind_param("ii", $teacher_id, $course_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        header('Location: mis_cursos.php?error=' . urlencode('No tienes permiso para gestionar este curso.'));
        exit;
    }
}

if (!$course_id) {
    header('Location: manage_cursos.php?error=' . urlencode('Debe seleccionar un curso para gestionar sus lecciones.'));
    exit;
}

// Obtener información del curso
$course_title = '';
$stmt = $conn->prepare("SELECT titulo FROM cursos WHERE id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();
if ($course) {
    $course_title = $course['titulo'];
} else {
    header('Location: manage_cursos.php?error=' . urlencode('Curso no encontrado.'));
    exit;
}

// Lógica para crear/editar lección
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_lesson'])) {
    $lesson_name = $_POST['lesson_name'];
    $css = $_POST['css'];
    $javascript = $_POST['javascript'];
    $orden = $_POST['orden'];
    $lesson_id = $_POST['lesson_id'] ?? null;
    $current_course_id = $_POST['current_course_id'];
    $content_type = $_POST['content_type'];
    $content_value = '';

    if ($content_type === 'direct') {
        $content_value = $_POST['content'];
    } elseif ($content_type === 'file') {
        $content_value = $_POST['file_path'];
    }

    if (empty($lesson_name) || empty($content_value) || !isset($orden) || $orden === '') {
        $message = '<div class="alert alert-danger">Por favor, complete todos los campos obligatorios (Título, Contenido/Ruta de Archivo, Orden).</div>';
    } else {
        $stmt_check_order = $conn->prepare("SELECT id FROM lecciones WHERE curso_id = ? AND orden = ?" . ($lesson_id ? " AND id != ?" : ""));
        if ($lesson_id) {
            $stmt_check_order->bind_param("iii", $current_course_id, $orden, $lesson_id);
        } else {
            $stmt_check_order->bind_param("ii", $current_course_id, $orden);
        }
        $stmt_check_order->execute();
        $result_check_order = $stmt_check_order->get_result();

        if ($result_check_order->fetch_assoc()) {
            $message = '<div class="alert alert-danger">Ya existe una lección con el mismo orden para este curso. Por favor, elija un orden diferente.</div>';
        } else {
            if ($lesson_id) {
                $stmt = $conn->prepare("UPDATE lecciones SET titulo = ?, contenido = ?, css = ?, javascript = ?, orden = ? WHERE id = ?");
                $stmt->bind_param("ssssii", $lesson_name, $content_value, $css, $javascript, $orden, $lesson_id);
                $stmt->execute();
                $message = '<div class="alert alert-success">Lección actualizada exitosamente.</div>';
            } else {
                $stmt = $conn->prepare("INSERT INTO lecciones (curso_id, titulo, contenido, css, javascript, orden) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("issssi", $current_course_id, $lesson_name, $content_value, $css, $javascript, $orden);
                $stmt->execute();
                $lesson_id = $conn->insert_id;
                $message = '<div class="alert alert-success">Lección creada exitosamente.</div>';
            }
        }
    }
    $course_id = $current_course_id;
}

// Lógica para eliminar lección
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $lesson_id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM lecciones WHERE id = ?");
    $stmt->bind_param("i", $lesson_id);
    $stmt->execute();
    header('Location: manage_lecciones.php?course_id=' . $_GET['course_id'] . '&message=' . urlencode('Lección eliminada exitosamente.'));
    exit;
}

// Lógica para cargar lección para edición
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $lesson_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM lecciones WHERE id = ?");
    $stmt->bind_param("i", $lesson_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_lesson = $result->fetch_assoc();
}

// Obtener todas las lecciones para el curso actual
$lecciones = [];
if ($course_id) {
    $stmt_lecciones = $conn->prepare("SELECT * FROM lecciones WHERE curso_id = ? ORDER BY orden ASC");
    $stmt_lecciones->bind_param("i", $course_id);
    $stmt_lecciones->execute();
    $result_lecciones = $stmt_lecciones->get_result();
    $lecciones = $result_lecciones->fetch_all(MYSQLI_ASSOC);
}

$back_link = $_SESSION['rol'] === 'administrador' ? 'manage_cursos.php' : 'mis_cursos.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Lecciones de <?php echo htmlspecialchars($course_title); ?> - Tutor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/custom.css?v=1.1">
</head>
<body>
    <div class="wrapper">
        <?php if ($_SESSION['rol'] === 'administrador') {
            include 'private/admin_sidebar.php';
        } else {
            include 'private/teacher_sidebar.php';
        } ?>

        <div class="main-content" id="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-chalkboard"></i> Gestionar Lecciones de "<?php echo htmlspecialchars($course_title); ?>"</h1>
                <a href="<?php echo $back_link; ?>" class="btn btn-secondary">Volver a Cursos</a>
            </div>

            <?php if (!empty($message)) echo $message; ?>
            <?php if (isset($_GET['message'])) echo '<div class="alert alert-success">' . htmlspecialchars($_GET['message']) . '</div>'; ?>

            <div class="card">
                <div class="card-header">
                    <h3><?php echo $edit_lesson ? 'Editar Lección' : 'Crear Nueva Lección'; ?></h3>
                </div>
                <div class="card-body">
                    <form method="post" action="manage_lecciones.php?course_id=<?php echo htmlspecialchars($course_id); ?>">
                        <input type="hidden" name="lesson_id" value="<?php echo $edit_lesson['id'] ?? ''; ?>">
                        <input type="hidden" name="current_course_id" value="<?php echo htmlspecialchars($course_id); ?>">
                        
                        <div class="mb-3">
                            <label for="lesson_name" class="form-label">Título de la Lección</label>
                            <input type="text" class="form-control" id="lesson_name" name="lesson_name" value="<?php echo htmlspecialchars($edit_lesson['titulo'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="css" class="form-label">Estilos CSS</label>
                            <textarea class="form-control" id="css" name="css" rows="5"><?php echo htmlspecialchars($edit_lesson['css'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipo de Contenido</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="content_type" id="content_type_direct" value="direct" <?php echo (!isset($edit_lesson['contenido']) || strpos($edit_lesson['contenido'], '.html') === false) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="content_type_direct">Contenido Directo</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="content_type" id="content_type_file" value="file" <?php echo (isset($edit_lesson['contenido']) && strpos($edit_lesson['contenido'], '.html') !== false) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="content_type_file">Archivo HTML Externo</label>
                            </div>
                        </div>

                        <div class="mb-3" id="direct_content_div">
                            <label for="content" class="form-label">Contenido de la Lección</label>
                            <textarea class="form-control" id="content" name="content" rows="10"><?php echo htmlspecialchars($edit_lesson['contenido'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-3" id="file_path_div" style="display: none;">
                            <label for="file_path" class="form-label">Ruta del Archivo HTML (ej: python/beginner/01_game_course.html)</label>
                            <input type="text" class="form-control" id="file_path" name="file_path" value="<?php echo (isset($edit_lesson['contenido']) && strpos($edit_lesson['contenido'], '.html') !== false) ? htmlspecialchars($edit_lesson['contenido']) : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="javascript" class="form-label">Código JavaScript</label>
                            <textarea class="form-control" id="javascript" name="javascript" rows="5"><?php echo htmlspecialchars($edit_lesson['javascript'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="orden" class="form-label">Orden</label>
                            <input type="number" class="form-control" id="orden" name="orden" value="<?php echo htmlspecialchars($edit_lesson['orden'] ?? ''); ?>" required>
                        </div>

                        <button type="submit" name="save_lesson" class="btn btn-primary"><?php echo $edit_lesson ? 'Actualizar Lección' : 'Crear Lección'; ?></button>
                        <?php if ($edit_lesson): ?>
                            <a href="manage_lecciones.php?course_id=<?php echo htmlspecialchars($course_id); ?>" class="btn btn-secondary">Cancelar Edición</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <h2 class="mt-5">Lecciones Existentes</h2>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Título</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lecciones as $leccion): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($leccion['orden']); ?></td>
                            <td><?php echo htmlspecialchars($leccion['titulo']); ?></td>
                            <td>
                                <a href="lesson_content.php?id=<?php echo $leccion['id']; ?>" class="btn btn-sm btn-info" target="_blank">Ver</a>
                                <a href="manage_lecciones.php?action=edit&id=<?php echo $leccion['id']; ?>&course_id=<?php echo $course_id; ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="manage_lecciones.php?action=delete&id=<?php echo $leccion['id']; ?>&course_id=<?php echo $course_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const contentTypeDirect = document.getElementById('content_type_direct');
        const contentTypeFile = document.getElementById('content_type_file');
        const directContentDiv = document.getElementById('direct_content_div');
        const filePathDiv = document.getElementById('file_path_div');
        const contentTextarea = document.getElementById('content');
        const filePathInput = document.getElementById('file_path');

        function toggleContentType() {
            if (contentTypeDirect.checked) {
                directContentDiv.style.display = 'block';
                filePathDiv.style.display = 'none';
                contentTextarea.setAttribute('required', 'required');
                filePathInput.removeAttribute('required');
            } else {
                directContentDiv.style.display = 'none';
                filePathDiv.style.display = 'block';
                contentTextarea.removeAttribute('required');
                filePathInput.setAttribute('required', 'required');
            }
        }

        // Initial call to set the correct visibility based on initial state
        toggleContentType();

        contentTypeDirect.addEventListener('change', toggleContentType);
        contentTypeFile.addEventListener('change', toggleContentType);
    });
</script>
</body>
</html>

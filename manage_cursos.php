<?php
session_start();
require_once 'private/db_connection.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: index.php');
    exit;
}

$message = '';
$edit_course = [];

// Lógica para crear/editar curso
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_course'])) {
    $course_name = $_POST['course_name'];
    $description = $_POST['descripcion'];
    $course_id = $_POST['course_id'] ?? null;
    $categoria = $_POST['categoria'];
    $nivel = $_POST['nivel'];
    $profesores = $_POST['profesores'] ?? [];

    if ($course_id) {
        // Editar curso existente
        $stmt = $conn->prepare("UPDATE cursos SET titulo = ?, descripcion = ?, categoria = ?, nivel = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $course_name, $description, $categoria, $nivel, $course_id);
        $stmt->execute();

        // Actualizar profesores
        $stmt_delete = $conn->prepare("DELETE FROM cursos_profesores WHERE curso_id = ?");
        $stmt_delete->bind_param("i", $course_id);
        $stmt_delete->execute();

        foreach ($profesores as $profesor_id) {
            $stmt_insert = $conn->prepare("INSERT INTO cursos_profesores (curso_id, profesor_id) VALUES (?, ?)");
            $stmt_insert->bind_param("ii", $course_id, $profesor_id);
            $stmt_insert->execute();
        }

        $message = 'Curso actualizado exitosamente.';
    } else {
        // Crear nuevo curso
        $stmt = $conn->prepare("INSERT INTO cursos (titulo, descripcion, categoria, nivel) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $course_name, $description, $categoria, $nivel);
        $stmt->execute();
        $course_id = $conn->insert_id;

        // Asignar profesores
        foreach ($profesores as $profesor_id) {
            $stmt_insert = $conn->prepare("INSERT INTO cursos_profesores (curso_id, profesor_id) VALUES (?, ?)");
            $stmt_insert->bind_param("ii", $course_id, $profesor_id);
            $stmt_insert->execute();
        }

        $message = 'Curso creado exitosamente.';
    }
}

// Lógica para eliminar curso
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $course_id = $_GET['id'];
    // Primero, eliminar lecciones asociadas
    $stmt = $conn->prepare("DELETE FROM lecciones WHERE curso_id = ?");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    // Luego, eliminar el curso
    $stmt = $conn->prepare("DELETE FROM cursos WHERE id = ?");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $message = 'Curso eliminado exitosamente.';
}

// Lógica para cargar curso para edición
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $course_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM cursos WHERE id = ?");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_course = $result->fetch_assoc() ?? [];
}

$tutores_result = $conn->query("SELECT id, nombre_completo FROM usuarios WHERE rol = 'profesor'");
$tutores = $tutores_result->fetch_all(MYSQLI_ASSOC);

// Obtener todos los cursos
$cursos_result = $conn->query("SELECT c.*, COUNT(cp.profesor_id) as num_profesores FROM cursos c LEFT JOIN cursos_profesores cp ON c.id = cp.curso_id GROUP BY c.id ORDER BY c.titulo ASC");
$cursos = $cursos_result->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Cursos - Python Pro-Tutor</title>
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
                <h1><i class="fas fa-book"></i> Gestionar Cursos</h1>
                <a href="admin_dashboard.php" class="btn btn-secondary">Volver al Panel</a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-info"><?php echo $message; ?></div>
            <?php endif; ?>

            <h2><?php echo $edit_course ? 'Editar Curso' : 'Crear Nuevo Curso'; ?></h2>
            <form method="post" action="manage_cursos.php">
                <input type="hidden" name="course_id" value="<?php echo (isset($edit_course['id']) ? $edit_course['id'] : ''); ?>">
                <div class="mb-3">
                    <label for="course_name" class="form-label">Título del Curso</label>
                    <input type="text" class="form-control" id="course_name" name="course_name" value="<?php echo htmlspecialchars(isset($edit_course['titulo']) ? $edit_course['titulo'] : ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="5" required><?php echo htmlspecialchars(isset($edit_course['descripcion']) ? $edit_course['descripcion'] : ''); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoría</label>
                    <select class="form-select" id="categoria" name="categoria" required>
                        <option value="Programacion" <?php echo (isset($edit_course['categoria']) && $edit_course['categoria'] == 'Programacion') ? 'selected' : ''; ?>>Programación</option>
                        <option value="Machine Learning" <?php echo (isset($edit_course['categoria']) && $edit_course['categoria'] == 'Machine Learning') ? 'selected' : ''; ?>>Machine Learning</option>
                        <option value="MicroPython" <?php echo (isset($edit_course['categoria']) && $edit_course['categoria'] == 'MicroPython') ? 'selected' : ''; ?>>MicroPython</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="nivel" class="form-label">Nivel</label>
                    <select class="form-select" id="nivel" name="nivel" required>
                        <option value="Principiante" <?php echo (isset($edit_course['nivel']) && $edit_course['nivel'] == 'Principiante') ? 'selected' : ''; ?>>Principiante</option>
                        <option value="Intermedio" <?php echo (isset($edit_course['nivel']) && $edit_course['nivel'] == 'Intermedio') ? 'selected' : ''; ?>>Intermedio</option>
                        <option value="Avanzado" <?php echo (isset($edit_course['nivel']) && $edit_course['nivel'] == 'Avanzado') ? 'selected' : ''; ?>>Avanzado</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="profesores" class="form-label">Profesores Asignados</label>
                    <select class="form-select" id="profesores" name="profesores[]" multiple required>
                        <?php 
                        $assigned_teachers = [];
                        if (isset($edit_course['id'])) {
                            $stmt_assigned = $conn->prepare("SELECT profesor_id FROM cursos_profesores WHERE curso_id = ?");
                            $stmt_assigned->bind_param("i", $edit_course['id']);
                            $stmt_assigned->execute();
                            $result_assigned = $stmt_assigned->get_result();
                            while($row = $result_assigned->fetch_assoc()) {
                                $assigned_teachers[] = $row['profesor_id'];
                            }
                        }
                        foreach ($tutores as $tutor): ?>
                            <option value="<?php echo $tutor['id']; ?>" <?php echo in_array($tutor['id'], $assigned_teachers) ? 'selected' : ''; ?>><?php echo htmlspecialchars($tutor['nombre_completo']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" name="save_course" class="btn btn-primary">
                    <?php echo $edit_course ? 'Actualizar Curso' : 'Crear Curso'; ?>
                </button>
                <?php if ($edit_course): ?>
                    <a href="manage_cursos.php" class="btn btn-secondary">Cancelar Edición</a>
                <?php endif; ?>
            </form>

            <h2 class="mt-5">Cursos Existentes</h2>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 15%;">Título del Curso</th>
                        <th style="width: 35%;">Descripción</th>
                        <th>Categoría</th>
                        <th>Nivel</th>
                        <th>Profesores Asignados</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cursos as $curso): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($curso['titulo']); ?></td>
                            <td><?php echo !empty($curso['descripcion']) ? htmlspecialchars($curso['descripcion']) : 'Sin descripción'; ?></td>
                            <td><?php echo htmlspecialchars($curso['categoria']); ?></td>
                            <td><?php echo htmlspecialchars($curso['nivel']); ?></td>
                            <td><?php echo htmlspecialchars($curso['num_profesores']); ?></td>
                            <td>
                                <a href="manage_lecciones.php?course_id=<?php echo $curso['id']; ?>" class="btn btn-info btn-sm">Gestionar Lecciones</a>
                                <a href="manage_cursos.php?action=edit&id=<?php echo $curso['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="manage_cursos.php?action=delete&id=<?php echo $curso['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este curso? Esto también eliminará todas las lecciones asociadas.');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

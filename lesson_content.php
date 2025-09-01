<?php
session_start();
require_once 'private/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$leccion_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($leccion_id === 0) {
    echo "Error: Lección no especificada.";
    exit();
}

// Obtener información de la lección
$stmt = $conn->prepare("SELECT l.titulo, l.contenido, l.css, l.javascript, l.curso_id, c.titulo as curso_titulo FROM lecciones l JOIN cursos c ON l.curso_id = c.id WHERE l.id = ?");
$stmt->bind_param("i", $leccion_id);
$stmt->execute();
$result = $stmt->get_result();
$leccion = $result->fetch_assoc();
$stmt->close();

if (!$leccion) {
    echo "Error: Lección no encontrada.";
    exit();
}

$curso_id = $leccion['curso_id'];
$curso_titulo = $leccion['curso_titulo'];

// Obtener todas las lecciones del curso para la navegación
$stmt = $conn->prepare("SELECT id FROM lecciones WHERE curso_id = ? ORDER BY orden");
$stmt->bind_param("i", $curso_id);
$stmt->execute();
$result = $stmt->get_result();
$lecciones_del_curso = [];
while ($row = $result->fetch_assoc()) {
    $lecciones_del_curso[] = $row['id'];
}
$stmt->close();

$current_leccion_index = array_search($leccion_id, $lecciones_del_curso);
$prev_leccion_id = ($current_leccion_index > 0) ? $lecciones_del_curso[$current_leccion_index - 1] : null;
$next_leccion_id = ($current_leccion_index < count($lecciones_del_curso) - 1) ? $lecciones_del_curso[$current_leccion_index + 1] : null;

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($leccion['titulo']); ?> - <?php echo htmlspecialchars($curso_titulo); ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/custom.css">
    <style>
        <?php echo $leccion['css']; ?>
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
                <?php
                if ($_SESSION['rol'] === 'administrador') {
                    include 'private/admin_sidebar.php';
                } elseif ($_SESSION['rol'] === 'profesor') {
                    include 'private/teacher_sidebar.php';
                } else {
                    include 'private/student_sidebar.php';
                }
                ?>
            </div>
            <div class="col-md-9">
                <div class="container mt-5">
                    
                    <div class="lesson-content">
                        <?php
                        $content_path = $leccion['contenido'];
                        // Check if the content looks like a file path (e.g., contains .html and is not actual HTML)
                        if (strpos($content_path, '.html') !== false && strpos($content_path, '<') === false) {
                            $full_file_path = __DIR__ . '/' . $content_path; // Path relative to the project root
                            if (file_exists($full_file_path)) {
                                echo file_get_contents($full_file_path);
                            } else {
                                echo '<div class="alert alert-danger">Error: Archivo de contenido no encontrado en ' . htmlspecialchars($content_path) . '</div>';
                            }
                        } else {
                            echo $content_path;
                        }
                        ?>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <?php if ($prev_leccion_id): ?>
                            <a href="lesson_content.php?id=<?php echo $prev_leccion_id; ?>" class="btn btn-primary">&laquo; Lección Anterior</a>
                        <?php else: ?>
                            <span></span> 
                        <?php endif; ?>
                        <?php if ($next_leccion_id): ?>
                            <a href="lesson_content.php?id=<?php echo $next_leccion_id; ?>" class="btn btn-primary">Siguiente Lección &raquo;</a>
                        <?php endif; ?>
                    </div>
                     
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        <?php echo $leccion['javascript']; ?>
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nextButton = document.querySelector('a[href*="Siguiente Lección"]');
            if (nextButton) {
                nextButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    const leccionId = <?php echo $leccion_id; ?>;
                    fetch('private/marcar_leccion_completada.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ leccion_id: leccionId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.href = this.href;
                        } else {
                            alert(data.message || 'Ocurrió un error al guardar tu progreso.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Ocurrió un error de conexión.');
                    });
                });
            }
        });
    </script>
</body>
</html>

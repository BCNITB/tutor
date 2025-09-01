<?php
session_start();
require_once 'private/db_connection.php';

// Redirigir si el usuario no es administrador
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: login.php');
    exit();
}

$message = '';

// Fetch a default tutor's ID
$default_tutor_id = null;
try {
    $result = $conn->query("SELECT id FROM usuarios WHERE rol = 'profesor' LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $default_tutor = $result->fetch_assoc();
        $default_tutor_id = $default_tutor['id'];
    }
} catch (mysqli_sql_exception $e) {
    // Log or handle error if fetching default tutor fails
    error_log("Error fetching default tutor: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $genero = $_POST['genero'];
    $username = strtolower(trim($_POST['username']));
    $correo_electronico = strtolower(trim($_POST['correo_electronico'] ?? ''));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];

    $tutor_id_to_insert = null;
    if ($rol == 'estudiante') {
        $tutor_id_to_insert = $default_tutor_id;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre_completo, genero, nombre_usuario, correo_electronico, password, rol, profesor_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssi", $nombre, $genero, $username, $correo_electronico, $password, $rol, $tutor_id_to_insert);
        $stmt->execute();
        $message = 'Usuario creado exitosamente.';
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            if (strpos($e->getMessage(), "for key 'nombre_usuario'") !== false) {
                $message = 'El nombre de usuario ya existe. Por favor, elige otro.';
            } elseif (strpos($e->getMessage(), "for key 'correo_electronico'") !== false) {
                $message = 'El correo electrónico ya está registrado. Por favor, usa otro.';
            } else {
                $message = 'Error de duplicación de datos. Por favor, verifica la información.';
            }
        } else {
            $message = 'Error al crear el usuario: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - Python Pro-Tutor</title>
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
                <h1><i class="fas fa-user-plus"></i> Crear Nuevo Usuario</h1>
                <a href="admin_dashboard.php" class="btn btn-secondary">Volver al Panel de Control</a>
            </div>
        
            <?php if ($message): ?>
                <div class="alert alert-info"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="post" action="crear_usuario.php">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre completo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                <div class="mb-3">
                    <label for="genero" class="form-label">Género</label>
                    <select class="form-select" id="genero" name="genero" required>
                        <option value="masculino">Masculino</option>
                        <option value="femenino">Femenino</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Usuario</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="correo_electronico" class="form-label">Correo Electrónico</label>
                    <input type="email" class="form-control" id="correo_electronico" name="correo_electronico" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="mb-3">
                    <label for="rol" class="form-label">Rol</label>
                    <select class="form-select" id="rol" name="rol" required>
                        <option value="estudiante">Estudiante</option>
                        <option value="profesor">Profesor</option>
                        <option value="administrador">Administrador</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Crear Usuario</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
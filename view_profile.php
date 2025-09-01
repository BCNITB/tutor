<?php
session_start();
require_once 'private/db_connection.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Obtener datos del usuario
$stmt = $conn->prepare("SELECT nombre_usuario, nombre_completo, correo_electronico, genero, fecha_creacion FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    // Manejar caso donde el usuario no se encuentra (aunque no debería pasar si está logueado)
    session_destroy();
    header('Location: login.php');
    exit;
}

$sidebar_to_include = 'private/' . $_SESSION['rol'] . '_sidebar.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Tutor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/custom.css?v=1.1">
</head>
<body>
    <div class="wrapper">
        <?php include $sidebar_to_include; ?>

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-user"></i> Mi Perfil</h1>
                <a href="<?php echo $_SESSION['rol'] . '_dashboard.php'; ?>" class="btn btn-secondary">Volver al Panel</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Información Personal</h5>
                    <p><strong>Nombre Completo:</strong> <?php echo htmlspecialchars($user['nombre_completo']); ?></p>
                    <p><strong>Nombre de Usuario:</strong> <?php echo htmlspecialchars($user['nombre_usuario']); ?></p>
                    <p><strong>Correo Electrónico:</strong> <?php echo htmlspecialchars($user['correo_electronico']); ?></p>
                    <p><strong>Género:</strong> <?php echo htmlspecialchars(ucfirst($user['genero'])); ?></p>
                    <p><strong>Fecha de Registro:</strong> <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($user['fecha_creacion']))); ?></p>
                    <a href="#" class="btn btn-primary">Editar Perfil</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
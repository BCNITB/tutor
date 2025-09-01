<?php
require_once 'private/db_connection.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $genero = $_POST['genero'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = 'estudiante'; // Por defecto, los usuarios se registran como alumnos
    $tutor_id = null;
    $correo_electronico = $_POST['correo_electronico'];

    // Encontrar el tutor con menos alumnos asignados
    $result = $conn->query("SELECT id, (SELECT COUNT(*) FROM usuarios WHERE profesor_id = t.id) as num_alumnos FROM usuarios t WHERE t.rol = 'profesor' ORDER BY num_alumnos ASC LIMIT 1");
    $tutor = $result->fetch_assoc();
    if ($tutor) {
        $tutor_id = $tutor['id'];
    }

    try {
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre_completo, genero, nombre_usuario, password, rol, profesor_id, correo_electronico) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssis", $nombre, $genero, $username, $password, $rol, $tutor_id, $correo_electronico);
        $stmt->execute();
        $message = '¡Te has registrado exitosamente! Ahora puedes iniciar sesión.';
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) { // Error de entrada duplicada
            $message = 'El nombre de usuario o correo electronico ya existe.';
        } else {
            $message = 'Error al registrar el usuario: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Python Pro-Tutor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #f5f5f5;
        }
        .signup-form {
            width: 100%;
            max-width: 500px;
            padding: 15px;
            margin: auto;
        }
    </style>
</head>
<body>
    <a href="#main-content" class="visually-hidden-focusable">Saltar al contenido principal</a>
    <main id="main-content" class="signup-form">
        <form method="post" action="signup.php">
            <h1 class="h3 mb-3 fw-normal text-center">Regístrate</h1>
            <?php if ($message): ?>
                <div class="alert alert-info"><?php echo $message; ?></div>
            <?php endif; ?>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre completo" required>
                <label for="nombre">Nombre completo</label>
            </div>
            <div class="form-floating mb-3">
                <select class="form-select" id="genero" name="genero" required>
                    <option value="masculino">Masculino</option>
                    <option value="femenino">Femenino</option>
                </select>
                <label for="genero">Género</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="username" name="username" placeholder="Usuario" required>
                <label for="username">Usuario</label>
            </div>
            <div class="form-floating mb-3">
                <input type="email" class="form-control" id="correo_electronico" name="correo_electronico" placeholder="Correo Electronico" required>
                <label for="correo_electronico">Correo Electronico</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required>
                <label for="password">Contraseña</label>
            </div>
            <button class="w-100 btn btn-lg btn-primary" type="submit">Registrarse</button>
            <p class="mt-3 text-center">¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>.</p>
        </form>
    </main>
</body>
</html>
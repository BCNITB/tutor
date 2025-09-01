<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>Admin Panel</h2>
        <button type="button" id="sidebarToggle" class="btn btn-dark">
            <i class="fas fa-arrow-left sidebar-toggle-icon"></i>
        </button>
    </div>
    <ul class="list-unstyled components">
        <li class="<?php echo ($current_page == 'admin_dashboard.php') ? 'active' : ''; ?>">
            <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
        </li>
        <li class="<?php echo ($current_page == 'manage_usuarios.php' || $current_page == 'crear_usuario.php') ? 'active' : ''; ?>">
            <a href="manage_usuarios.php"><i class="fas fa-users"></i> <span>Gestionar Usuarios</span></a>
        </li>
        <li class="<?php echo ($current_page == 'crear_usuario.php') ? 'active' : ''; ?>">
            <a href="crear_usuario.php"><i class="fas fa-user-plus"></i> <span>Crear Usuario</span></a>
        </li>
        <li class="<?php echo ($current_page == 'manage_cursos.php') ? 'active' : ''; ?>">
            <a href="manage_cursos.php"><i class="fas fa-book"></i> <span>Gestionar Cursos</span></a>
        </li>
        <li>
            <a href="private/logout.php"><i class="fas fa-sign-out-alt"></i> <span>Cerrar Sesión</span></a>
        </li>
    </ul>
</nav>
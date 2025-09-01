<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>Panel del Estudiante</h2>
        <button type="button" id="sidebarToggle" class="btn btn-dark">
            <i class="fas fa-arrow-left sidebar-toggle-icon"></i>
        </button>
    </div>
    <ul class="list-unstyled components">
        <li class="<?php echo ($current_page == 'student_dashboard.php') ? 'active' : ''; ?>">
            <a href="student_dashboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
        </li>
        <li class="<?php echo ($current_page == 'manage_cursos_student.php') ? 'active' : ''; ?>">
            <a href="manage_cursos_student.php"><i class="fas fa-book"></i> <span>Gestionar Cursos</span></a>
        </li>
        <li class="<?php echo ($current_page == 'historial_cursos.php') ? 'active' : ''; ?>">
            <a href="historial_cursos.php"><i class="fas fa-history"></i> <span>Historial de Cursos</span></a>
        </li>
        <li class="<?php echo ($current_page == 'view_profile.php') ? 'active' : ''; ?>">
            <a href="view_profile.php"><i class="fas fa-user"></i> <span>Área Privada</span></a>
        </li>
        <li>
            <a href="private/logout.php"><i class="fas fa-sign-out-alt"></i> <span>Cerrar Sesión</span></a>
        </li>
    </ul>
</nav>

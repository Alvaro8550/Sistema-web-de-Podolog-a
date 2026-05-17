<?php
// views/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-shoe-prints" style="color: var(--secondary-color);"></i> PodoSys</h2>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="pacientes.php" class="<?= $current_page == 'pacientes.php' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> <span>Pacientes</span>
            </a>
        </li>
        <li>
            <a href="citas.php" class="<?= $current_page == 'citas.php' ? 'active' : '' ?>">
                <i class="fas fa-calendar-alt"></i> <span>Citas</span>
            </a>
        </li>
        <li>
            <a href="servicios.php" class="<?= $current_page == 'servicios.php' ? 'active' : '' ?>">
                <i class="fas fa-list"></i> <span>Servicios</span>
            </a>
        </li>
    </ul>
</aside>

<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$currentAction = $_GET['action'] ?? '';

// Ambil menu yang bisa diakses user sesuai role
$allowedMenus = $role_pages[$role] ?? [];

function isActiveMenu($menuName, $currentPage) {
    return $menuName === $currentPage ? 'active' : '';
}

function isMenuOpen($menuName, $currentPage) {
    return $menuName === $currentPage ? 'menu-open' : '';
}
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-light-blue">
    <a href="index.php" class="brand-link">
        <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light" style="color: #fff;">AdminLTE 3</span>
    </a>

    <div class="sidebar">
        <!-- User Info -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">Alexander Pierce</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <!-- Dashboard -->
                <?php if (in_array('dashboard', $allowedMenus)) : ?>
                <li class="nav-item">
                    <a href="index.php?page=dashboard" class="nav-link <?= isActiveMenu('dashboard', $currentPage) ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- About -->
                <?php if (in_array('about', $allowedMenus)) : ?>
                <li class="nav-item">
                    <a href="index.php?page=about" class="nav-link <?= isActiveMenu('about', $currentPage) ?>">
                        <i class="nav-icon fas fa-info-circle"></i>
                        <p>About</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Mahasiswa Menu -->
                <?php if (in_array('mahasiswa', $allowedMenus)) : ?>
                <li class="nav-item <?= isMenuOpen('mahasiswa', $currentPage) ?>">
                    <a href="#" class="nav-link <?= isActiveMenu('mahasiswa', $currentPage) ?>">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>
                            Mahasiswa
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="index.php?page=mahasiswa"
                                class="nav-link <?= ($currentPage === 'mahasiswa' && $currentAction === '') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Mahasiswa</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?page=mahasiswa&action=tambah"
                                class="nav-link <?= ($currentPage === 'mahasiswa' && $currentAction === 'tambah') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Tambah Mahasiswa</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>

                <!-- Dosen Menu -->
                <?php if (in_array('dosen', $allowedMenus)) : ?>
                <li class="nav-item <?= isMenuOpen('dosen', $currentPage) ?>">
                    <a href="#" class="nav-link <?= isActiveMenu('dosen', $currentPage) ?>">
                        <i class="nav-icon fas fa-chalkboard-teacher"></i>
                        <p>
                            Dosen
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="index.php?page=dosen"
                                class="nav-link <?= ($currentPage === 'dosen' && $currentAction === '') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Dosen</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?page=dosen&action=tambah"
                                class="nav-link <?= ($currentPage === 'dosen' && $currentAction === 'tambah') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Tambah Dosen</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</aside>
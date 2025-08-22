<?php
session_start();
// Cek apakah user sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: masuk.php'); // Redirect ke halaman login
    exit;
}
// Misal role user disimpan di session (contoh)
$role = $_SESSION['role'] ?? 'mahasiswa'; // isian (admin/mahasiswa)

// Ambil parameter page dan action
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'tabel';

// Definisikan halaman statis yang boleh diakses semua role (atau buat per role kalau perlu)
$static_pages = ['dashboard', 'about'];

// Definisikan akses role ke modul tertentu
$role_pages = [
    'admin' => ['mahasiswa', 'dosen', 'dashboard', 'about'],       // admin boleh akses semua
    'mahasiswa' => ['dashboard','mahasiswa', 'about'],                      // mahasiswa hanya mahasiswa & about
];

// Cek akses halaman
$allowed_pages = $role_pages[$role] ?? [];

if (in_array($page, $static_pages)) {
    // halaman statis
    if (!in_array($page, $allowed_pages)) {
        $content_file = 'pages/404.php';
    } else {
        $content_file = "pages/$page.php";
    }
} else {
    // halaman modul (mahasiswa, dosen, dll)
    if (!in_array($page, $allowed_pages)) {
        $content_file = 'pages/404.php';
    } else {
        $valid_actions = ['tabel', 'tambah', 'edit', 'info'];
        $file_path = "pages/$page/$action.php";
        $content_file = (in_array($action, $valid_actions) && file_exists($file_path)) 
                        ? $file_path 
                        : 'pages/404.php';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>AdminLTE Modular PHP</title>

    <!-- Style -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css" />
    <link rel="stylesheet" href="dist/css/adminlte.min.css" />
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <?php include 'includes/header.php'; ?>
        <?php include 'includes/sidebar.php'; ?>
        <?php include $content_file; ?>
        <?php include 'includes/footer.php'; ?>

    </div>

    <!-- Scripts -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
</body>

</html>
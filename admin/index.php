
<?php
session_start();
error_reporting(0);
date_default_timezone_set('Asia/Jakarta');

// CEK SESSION ADMIN
if (!isset($_SESSION['admin'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

// HALAMAN DEFAULT
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin | Dapur Jajanan Ibu</title>

    <!-- FONT -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/plus-jakarta-sans@5.2.6/index.css">

    <!-- BOOTSTRAP ICON -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- ADMINLTE -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <style>
        :root {
            --pink-dark: #A3446A;
            --pink-main: #C85F89;
            --pink-light: #E99BB8;
            --pink-soft: #FFF1F6;
            --pink-bg: #FCE8F0;
            --pink-border: #F0D5E0;
            --text-dark: #624653;
            --text-muted: #A88A96;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #FFF1F6;
            color: var(--text-dark);
            font-size: 13px;
        }

        /* NAVBAR */
        .app-header {
            background: #FFFFFF !important;
            border-bottom: 1px solid var(--pink-border);
            box-shadow: 0 2px 10px rgba(163, 68, 106, 0.04);
        }

        .app-header .nav-link {
            color: var(--pink-dark) !important;
        }

        /* SIDEBAR */
        .app-sidebar {
            background: linear-gradient(
                180deg,
                #A3446A 0%,
                #923D60 100%
            ) !important;
        }

        .sidebar-brand {
            background: transparent !important;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .brand-link {
            text-decoration: none !important;
        }

        .brand-text {
            color: #FFFFFF !important;
            font-weight: 800 !important;
            font-size: 17px;
            letter-spacing: -0.5px;
        }

        .sidebar-brand small {
            display: block;
            color: #F8DCE8;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-top: 3px;
        }

        .sidebar-wrapper {
            background: transparent !important;
        }

        .user-panel {
            border-bottom: 1px solid rgba(255,255,255,0.15) !important;
        }

        .user-panel .info a {
            color: #FFFFFF !important;
            font-weight: 700;
        }

        .nav-sidebar .nav-header {
            color: #F4C7D8 !important;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .nav-sidebar .nav-link {
            color: #FCE8F0 !important;
            border-radius: 8px;
            margin: 3px 10px;
            padding: 10px 12px;
            transition: 0.2s;
        }

        .nav-sidebar .nav-link:hover {
            background: rgba(255,255,255,0.13) !important;
            color: #FFFFFF !important;
        }

        .nav-sidebar .nav-link.active {
            background: #F8DCE8 !important;
            color: #A3446A !important;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            font-weight: 700;
        }

        .nav-sidebar .nav-link.active .nav-icon {
            color: #A3446A !important;
        }

        .nav-sidebar .nav-icon {
            color: #F5C5D7;
        }

        /* CONTENT */
        .app-content {
            background: #FFF1F6;
        }

        .app-content-header h3 {
            color: var(--pink-dark);
            font-weight: 800;
            font-size: 21px;
        }

        .breadcrumb {
            background: transparent;
            font-size: 11px;
        }

        .breadcrumb-item,
        .breadcrumb-item a {
            color: var(--text-muted);
        }

        /* CARD */
        .card {
            border: 1px solid var(--pink-border);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(163, 68, 106, 0.05);
            overflow: hidden;
        }

        .card-header {
            background: #FFFFFF;
            border-bottom: 1px solid var(--pink-border);
            color: var(--pink-dark);
            font-weight: 700;
        }

        .card-body {
            background: #FFFFFF;
        }

        /* BUTTON */
        .btn-primary {
            background: var(--pink-main) !important;
            border-color: var(--pink-main) !important;
        }

        .btn-primary:hover {
            background: var(--pink-dark) !important;
            border-color: var(--pink-dark) !important;
        }

        /* FOOTER */
        .app-footer {
            background: #FFFFFF;
            border-top: 1px solid var(--pink-border);
            color: var(--text-muted);
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .app-content-header h3 {
                font-size: 18px;
            }
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list fs-5"></i>
                    </a>
                </li>

                <li class="nav-item d-none d-md-block">
                    <span class="nav-link fw-semibold">
                        Dashboard Admin
                    </span>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-calendar3 me-1"></i>
                        <?php echo date('d-m-Y'); ?>
                    </span>
                </li>

                <li class="nav-item">
                    <a href="../logout.php"
                       class="nav-link"
                       onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Keluar
                    </a>
                </li>

            </ul>

        </div>

    </nav>

    
<!-- SIDEBAR -->
<aside class="app-sidebar shadow" data-bs-theme="dark">

    <div class="sidebar-brand">
        <a href="index.php" class="brand-link text-center">
            <span class="brand-text">
                Dapur Jajanan Ibu
            </span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-3">

            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu"
                data-accordion="false">

                <li class="nav-header">
                    MENU UTAMA
                </li>

               
<!-- DASHBOARD -->
<li class="nav-item
    <?= in_array($page, [
        'dashboard',
        'total-jajanan',
        'jajanan-tersedia',
        'stok-jajanan'
    ]) ? 'menu-open' : '' ?>">

    <a href="#"
       class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>">

        <i class="nav-icon bi bi-grid-1x2-fill"></i>

        <p>
            Dashboard
            <i class="nav-arrow bi bi-chevron-right"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="index.php?page=total-jajanan"
               class="nav-link <?= $page == 'total-jajanan' ? 'active' : '' ?>">
                <i class="nav-icon bi bi-basket2"></i>
                <p>Total Jajanan</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="index.php?page=jajanan-tersedia"
               class="nav-link <?= $page == 'jajanan-tersedia' ? 'active' : '' ?>">
                <i class="nav-icon bi bi-check-circle"></i>
                <p>Jajanan Tersedia</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="index.php?page=stok-jajanan"
               class="nav-link <?= $page == 'stok-jajanan' ? 'active' : '' ?>">
                <i class="nav-icon bi bi-box-seam"></i>
                <p>Total Stok Jajanan</p>
            </a>
        </li>

    </ul>
</li>

                <!-- DATA JAJANAN -->
                <li class="nav-item">
                    <a href="index.php?page=jajanan"
                       class="nav-link <?= in_array($page, [
                           'jajanan',
                           'form-jajanan'
                       ]) ? 'active' : '' ?>">

                        <i class="nav-icon bi bi-basket2-fill"></i>
                        <p>Data Jajanan</p>
                    </a>
                </li>

                <!-- PROFIL USAHA -->
                <li class="nav-item">
                    <a href="index.php?page=profil-usaha"
                       class="nav-link <?= $page == 'profil-usaha' ? 'active' : '' ?>">

                        <i class="nav-icon bi bi-shop"></i>
                        <p>Profil Usaha</p>
                    </a>
                </li>

                <li class="nav-header mt-3">
                    AKUN
                </li>

                <!-- LOGOUT -->
                <li class="nav-item">
                    <a href="../logout.php"
                       class="nav-link"
                       onclick="return confirm('Apakah Anda yakin ingin keluar?')">

                        <i class="nav-icon bi bi-box-arrow-right"></i>
                        <p>Keluar</p>
                    </a>
                </li>

            </ul>

        </nav>
    </div>

</aside>


    <!-- MAIN CONTENT -->
    <main class="app-main">

        <div class="app-content">

            <div class="container-fluid">

                <?php
                include 'route.php';
                ?>

            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="app-footer">

        <div class="float-end d-none d-sm-inline">
            Jajanan Rumahan
        </div>

        <strong>
            © <?php echo date('Y'); ?> Dapur Jajanan Ibu.
        </strong>

        Dibuat dengan sepenuh hati.

    </footer>

</div>

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>

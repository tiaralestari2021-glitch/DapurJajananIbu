
<?php
session_start();
error_reporting(0);
date_default_timezone_set('Asia/Jakarta');

// CEK SESSION KONSUMEN
if (!isset($_SESSION['konsumen'])) {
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

    <title>Dapur Jajanan Ibu</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/plus-jakarta-sans@5.2.6/index.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">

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

        .navbar {
            background: #FFFFFF;
            border-bottom: 1px solid var(--pink-border);
            box-shadow: 0 2px 10px rgba(163, 68, 106, 0.04);
            padding: 14px 0;
        }

        .brand-link {
            text-decoration: none;
            color: var(--pink-dark);
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand-link:hover {
            color: var(--pink-main);
        }

        .navbar .nav-link {
            color: var(--pink-dark);
            font-weight: 600;
            padding: 9px 13px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .navbar .nav-link:hover {
            background: var(--pink-soft);
            color: var(--pink-main);
        }

        .navbar .nav-link.active {
            background: var(--pink-bg);
            color: var(--pink-dark);
            font-weight: 700;
        }

        .navbar-toggler {
            border-color: var(--pink-border);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(200, 95, 137, 0.15);
        }

        /* DROPDOWN AKUN */
        .user-dropdown {
            min-width: 210px;
            border: 1px solid var(--pink-border);
            border-radius: 10px;
            padding: 8px;
            box-shadow: 0 5px 18px rgba(163, 68, 106, 0.10);
        }

        .user-info {
            padding: 12px;
            text-align: center;
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--pink-bg);
            color: var(--pink-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin: 0 auto 8px;
        }

        .user-name {
            font-weight: 700;
            color: var(--pink-dark);
            margin-bottom: 3px;
        }

        .user-role {
            font-size: 11px;
            color: var(--text-muted);
        }

        .user-dropdown .dropdown-item {
            border-radius: 7px;
            padding: 9px 12px;
            font-weight: 600;
            font-size: 12px;
        }

        .user-dropdown .dropdown-item:hover {
            background: var(--pink-soft);
        }

        .main-content {
            min-height: 75vh;
            padding: 30px 0;
            background: #FFF1F6;
        }

        .page-title {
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
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            color: var(--pink-main);
        }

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

        .btn-primary {
            background: var(--pink-main) !important;
            border-color: var(--pink-main) !important;
            border-radius: 7px;
        }

        .btn-primary:hover {
            background: var(--pink-dark) !important;
            border-color: var(--pink-dark) !important;
        }

        footer {
            background: #FFFFFF;
            border-top: 1px solid var(--pink-border);
            color: var(--text-muted);
            font-size: 11px;
            padding: 20px 0;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 18px;
            }

            .navbar .nav-link {
                margin-top: 4px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">

        <div class="container">

            <a href="index.php" class="brand-link">
                <i class="bi bi-house-heart-fill me-2"></i>
                Dapur Jajanan Ibu
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a href="index.php?page=dashboard"
                            class="nav-link <?php echo ($page == 'dashboard') ? 'active' : ''; ?>">

                            <i class="bi bi-house-door me-1"></i>
                            Beranda

                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=jajanan"
                            class="nav-link <?php echo ($page == 'jajanan') ? 'active' : ''; ?>">

                            <i class="bi bi-basket2 me-1"></i>
                            Daftar Jajanan

                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=profil-usaha"
                            class="nav-link <?php echo ($page == 'profil-usaha') ? 'active' : ''; ?>">

                            <i class="bi bi-shop me-1"></i>
                            Tentang Kami

                        </a>
                    </li>

                    <!-- DROPDOWN AKUN KONSUMEN -->
                    <li class="nav-item dropdown ms-lg-2">

                        <a class="nav-link dropdown-toggle d-flex align-items-center"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <i class="bi bi-person-circle me-2 fs-5"></i>

                            <?php echo htmlspecialchars($_SESSION['nama'] ?? 'Konsumen'); ?>

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end user-dropdown">

                            <li>
                                <div class="user-info">

                                    <div class="user-avatar">
                                        <i class="bi bi-person-fill"></i>
                                    </div>

                                    <div class="user-name">
                                        <?php echo htmlspecialchars($_SESSION['nama'] ?? 'Konsumen'); ?>
                                    </div>

                                    <div class="user-role">
                                        Akun Konsumen
                                    </div>

                                </div>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item text-danger"
                                    href="../logout.php"
                                    onclick="return confirm('Apakah Anda yakin ingin keluar?')">

                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Keluar

                                </a>
                            </li>

                        </ul>

                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="container">

            <!-- JUDUL HALAMAN -->
            <div class="row mb-4">

                <div class="col-sm-6">

                    <h3 class="page-title mb-1">

                        <?php
                        if ($page == 'dashboard') {

                            echo 'Selamat Datang, ' .
                                htmlspecialchars($_SESSION['nama'] ?? 'Konsumen') . '!';

                        } elseif ($page == 'jajanan') {

                            echo 'Daftar Jajanan';

                        } elseif ($page == 'detail-jajanan') {

                            echo 'Detail Jajanan';

                        } elseif ($page == 'profil-usaha') {

                            echo 'Tentang Kami';

                        } else {

                            echo 'Dapur Jajanan Ibu';

                        }
                        ?>

                    </h3>

                </div>

                <div class="col-sm-6">

                    <ol class="breadcrumb float-sm-end">

                        <li class="breadcrumb-item">
                            <a href="index.php?page=dashboard">Beranda</a>
                        </li>

                        <li class="breadcrumb-item active">
                            <?php echo ucfirst($page); ?>
                        </li>

                    </ol>

                </div>

            </div>

            <!-- ISI HALAMAN -->
            <?php
            include 'route.php';
            ?>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>

        <div class="container">

            <div class="row">

                <div class="col-md-6">
                    <strong>
                        © <?php echo date('Y'); ?> Dapur Jajanan Ibu.
                    </strong>
                </div>

                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    Jajanan rumahan, dibuat dengan sepenuh hati.
                </div>

            </div>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

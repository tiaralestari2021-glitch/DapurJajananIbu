
<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set('Asia/Jakarta');

require_once 'config.php';
$db = new Database();

$pesan = "";

if (isset($_POST['cregister'])) {

    $tnama = trim($_POST['tnama']);
    $tuser = trim($_POST['tuser']);
    $temail = trim($_POST['temail']);
    $tpass = $_POST['tpass'];
    $tkonfirmasi = $_POST['tkonfirmasi'];

    // Validasi semua kolom
    if (
        empty($tnama) ||
        empty($tuser) ||
        empty($temail) ||
        empty($tpass) ||
        empty($tkonfirmasi)
    ) {

        $pesan = "Semua kolom wajib diisi!";

    } elseif (!filter_var($temail, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Format email tidak valid!";

    } elseif (strlen($tpass) < 6) {

        $pesan = "Password minimal 6 karakter!";

    } elseif ($tpass !== $tkonfirmasi) {

        $pesan = "Konfirmasi password tidak sesuai!";

    } else {

        // Cek username
        $cek = $db->get("users", [
            'user' => $tuser
        ]);

        if ($cek) {

            $pesan = "Username sudah digunakan!";

        } else {

            // Cek email
            $cekEmail = $db->get("users", [
                'email' => $temail
            ]);

            if ($cekEmail) {

                $pesan = "Email sudah digunakan!";

            } else {

                // Menyimpan akun konsumen
                // MD5 dipertahankan agar sesuai dengan login lama.
                $password = md5($tpass);

                $simpan = $db->insert("users", [
                    'nama' => $tnama,
                    'user' => $tuser,
                    'email' => $temail,
                    'pass' => $password,
                    'role' => 'konsumen'
                ]);

                if ($simpan) {

                    echo "<script>
                        alert('Registrasi berhasil! Silakan login.');
                        window.location='index.php';
                    </script>";
                    exit;

                } else {

                    $pesan = "Registrasi gagal! Silakan coba kembali.";

                }
            }
        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registrasi | Dapur Jajanan Ibu</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/plus-jakarta-sans@5.2.6/index.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
        href="assets/css/adminlte.css">

    <style>
        html,
        body.login-page {
            min-height: 100vh !important;
            background: #FCE8F0 !important;
        }

        body.login-page {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image: linear-gradient(
                135deg,
                #FFF1F6 0%,
                #FCE4ED 50%,
                #F8DCE8 100%
            ) !important;
        }

        .login-page {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh !important;
            background-color: #FCE8F0 !important;
            padding: 25px 0;
        }

        .login-box {
            width: 390px;
            max-width: 95%;
        }

        .login-logo {
            margin-bottom: 22px;
        }

        .login-logo a {
            text-decoration: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .brand-dark {
            color: #A3446A !important;
        }

        .brand-light {
            color: #E99BB8 !important;
        }

        .brand-subtitle {
            display: block;
            margin-top: 5px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
            color: #C58A9F;
        }

        .card {
            border: 1px solid #F5DCE6;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(163, 68, 106, 0.08);
            overflow: hidden;
            background: #FFFFFF;
        }

        .login-card-body {
            padding: 30px;
            background: #FFFFFF;
        }

        .login-box-msg {
            text-align: center;
            padding: 0;
            margin: 0 0 20px 0;
        }

        .login-box-msg strong {
            display: block;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.4;
            color: #A3446A;
            margin-bottom: 3px;
        }

        .login-box-msg span {
            display: block;
            font-size: 12px;
            color: #A88A96;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #876B78;
            margin-bottom: 6px;
        }

        .form-control {
            border-color: #F0D5E0;
            font-size: 13px;
            padding: 10px 12px;
        }

        .form-control:focus {
            border-color: #D77B9F;
            box-shadow: 0 0 0 0.2rem rgba(215, 123, 159, 0.15);
        }

        .input-group-text {
            background: #FFF0F5;
            border-color: #F0D5E0;
            color: #C36C91;
        }

        .btn-login {
            background: #C85F89;
            border: none;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 15px;
            border-radius: 7px;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: #A3446A;
            color: #FFFFFF;
        }

        .login-links {
            margin-top: 22px;
            text-align: center;
        }

        .login-links a {
            color: #BD6388;
            font-size: 12px;
            text-decoration: none;
        }

        .login-links a:hover {
            color: #8F365B;
            text-decoration: underline;
        }

        .login-footer {
            text-align: center;
            margin-top: 22px;
            font-size: 11px;
            color: #BD94A4;
        }

        @media (max-width: 420px) {
            .login-logo a {
                font-size: 27px;
            }

            .login-card-body {
                padding: 24px;
            }
        }
    </style>
</head>

<body class="login-page">

    <main class="login-box">

        <h1 class="login-logo text-center">

            <a href="index.php">
                <span class="brand-dark">Dapur Jajanan</span>
                <span class="brand-light">Ibu</span>
            </a>

            <span class="brand-subtitle">
                JAJANAN RUMAHAN
            </span>

        </h1>

        <div class="card">

            <div class="card-body login-card-body">

                <p class="login-box-msg">
                    <strong>Selamat Datang!</strong>
                    <span>Silakan buat akun untuk bergabung bersama kami.</span>
                </p>

                <?php if (!empty($pesan)) { ?>

                    <div class="alert alert-danger py-2"
                        style="font-size: 12px;">
                        <?= htmlspecialchars($pesan); ?>
                    </div>

                <?php } ?>

                <form method="post">

                    <!-- Nama Lengkap -->
                    <div class="mb-3">

                        <label class="form-label">Nama Lengkap</label>

                        <div class="input-group">

                            <input
                                type="text"
                                name="tnama"
                                class="form-control"
                                placeholder="Masukkan nama lengkap"
                                maxlength="100"
                                value="<?= htmlspecialchars($_POST['tnama'] ?? ''); ?>"
                                required
                            >

                            <div class="input-group-text">
                                <span class="bi bi-person"></span>
                            </div>

                        </div>

                    </div>

                    <!-- Username -->
                    <div class="mb-3">

                        <label class="form-label">Username</label>

                        <div class="input-group">

                            <input
                                type="text"
                                name="tuser"
                                class="form-control"
                                placeholder="Buat username"
                                maxlength="50"
                                value="<?= htmlspecialchars($_POST['tuser'] ?? ''); ?>"
                                required
                            >

                            <div class="input-group-text">
                                <span class="bi bi-people"></span>
                            </div>

                        </div>

                    </div>

                    <!-- Email -->
                    <div class="mb-3">

                        <label class="form-label">Email</label>

                        <div class="input-group">

                            <input
                                type="email"
                                name="temail"
                                class="form-control"
                                placeholder="Masukkan email aktif"
                                maxlength="100"
                                value="<?= htmlspecialchars($_POST['temail'] ?? ''); ?>"
                                required
                            >

                            <div class="input-group-text">
                                <span class="bi bi-envelope"></span>
                            </div>

                        </div>

                    </div>

                    <!-- Password -->
                    <div class="mb-3">

                        <label class="form-label">Password</label>

                        <div class="input-group">

                            <input
                                type="password"
                                name="tpass"
                                class="form-control"
                                placeholder="Minimal 6 karakter"
                                required
                            >

                            <div class="input-group-text">
                                <span class="bi bi-lock-fill"></span>
                            </div>

                        </div>

                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mb-4">

                        <label class="form-label">Konfirmasi Password</label>

                        <div class="input-group">

                            <input
                                type="password"
                                name="tkonfirmasi"
                                class="form-control"
                                placeholder="Ulangi password"
                                required
                            >

                            <div class="input-group-text">
                                <span class="bi bi-shield-lock"></span>
                            </div>

                        </div>

                    </div>

                    <!-- Tombol Daftar -->
                    <div class="d-grid">

                        <button
                            type="submit"
                            name="cregister"
                            class="btn btn-login">

                            <i class="bi bi-person-plus me-1"></i>
                            Daftar Sekarang

                        </button>

                    </div>

                </form>

                <div class="login-links">

                    <a href="index.php">
                        Sudah punya akun? Masuk di sini
                    </a>

                </div>

            </div>

        </div>

        <div class="login-footer">
            © <?php echo date('Y'); ?> Dapur Jajanan Ibu
            <br>
            Dibuat dengan sepenuh hati
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>

    <script src="assets/js/adminlte.js"></script>

</body>
</html>

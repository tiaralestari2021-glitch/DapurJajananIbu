
<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set('Asia/Jakarta');

require_once 'config.php';
$db = new Database();

$pesan = "";
$jenis_pesan = "";

// Memastikan pengguna sudah melewati halaman lupa password
if (!isset($_SESSION['reset_user'])) {
    header("Location: forgot-password.php");
    exit;
}

if (isset($_POST['csimpan'])) {

    $tpass = $_POST['tpass'];
    $tkonfirmasi = $_POST['tkonfirmasi'];

    if (empty($tpass) || empty($tkonfirmasi)) {

        $pesan = "Semua kolom harus diisi.";
        $jenis_pesan = "danger";

    } elseif (strlen($tpass) < 6) {

        $pesan = "Password minimal terdiri dari 6 karakter.";
        $jenis_pesan = "danger";

    } elseif ($tpass !== $tkonfirmasi) {

        $pesan = "Konfirmasi password tidak sesuai.";
        $jenis_pesan = "danger";

    } else {

        $user = $_SESSION['reset_user'];

        $password_baru = md5($tpass);

        $ubah = $db->save(
            "users",
            ['pass' => $password_baru],
            ['user' => $user]
        );

        if ($ubah > 0) {

            unset($_SESSION['reset_user']);

            echo "<script>
                alert('Password berhasil diperbarui. Silakan login kembali.');
                window.location.href = 'index.php';
            </script>";
            exit;

        } else {

            $pesan = "Password gagal diperbarui. Silakan coba kembali.";
            $jenis_pesan = "danger";

        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Reset Password | Dapur Jajanan Ibu</title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/adminlte.css">

    <style>

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #FFF1F6, #FCE0EA, #F8C9D9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            width: 390px;
            max-width: 95%;
        }

        .login-logo {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .login-logo a {
            color: #A3446A;
            text-decoration: none;
        }

        .login-logo span {
            color: #E99BB8;
        }

        .brand-subtitle {
            text-align: center;
            color: #A77B8D;
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(163, 68, 106, 0.10);
        }

        .card-body {
            padding: 30px;
        }

        .login-box-msg {
            color: #777;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 22px;
            text-align: center;
        }

        .form-control {
            border-color: #F0D5E0;
            font-size: 13px;
            padding: 11px 13px;
        }

        .form-control:focus {
            border-color: #D77FA2;
            box-shadow: 0 0 0 0.15rem rgba(215, 127, 162, 0.15);
        }

        .input-group-text {
            background: #FFF1F6;
            border-color: #F0D5E0;
            color: #A3446A;
        }

        .btn-pink {
            background: linear-gradient(135deg, #A3446A, #D77FA2);
            color: white;
            border: none;
            padding: 11px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 7px;
        }

        .btn-pink:hover {
            background: linear-gradient(135deg, #8F385B, #C96E94);
            color: white;
        }

        .link-pink {
            color: #A3446A;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .alert {
            font-size: 12px;
            border-radius: 8px;
        }

    </style>

</head>

<body>

    <main class="login-box">

        <h1 class="login-logo text-center">

            <a href="index.php">
                Dapur Jajanan <span>Ibu</span>
            </a>

        </h1>

        <div class="brand-subtitle">
            JAJANAN RUMAHAN
        </div>

        <div class="card">

            <div class="card-body">

                <p class="login-box-msg">

                    Silakan buat password baru untuk akun kamu.
                    Gunakan minimal 6 karakter.

                </p>

                <?php if (!empty($pesan)) : ?>

                    <div class="alert alert-<?php echo $jenis_pesan; ?> alert-dismissible fade show">

                        <?php echo htmlspecialchars($pesan); ?>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                        </button>

                    </div>

                <?php endif; ?>

                <form method="post">

                    <div class="input-group mb-3">

                        <input
                            type="password"
                            name="tpass"
                            class="form-control"
                            placeholder="Password baru"
                            required
                        >

                        <div class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </div>

                    </div>

                    <div class="input-group mb-3">

                        <input
                            type="password"
                            name="tkonfirmasi"
                            class="form-control"
                            placeholder="Konfirmasi password baru"
                            required
                        >

                        <div class="input-group-text">
                            <i class="bi bi-lock-fill"></i>
                        </div>

                    </div>

                    <div class="d-grid">

                        <button type="submit"
                            name="csimpan"
                            class="btn btn-pink">

                            <i class="bi bi-check-circle me-1"></i>
                            Simpan Password Baru

                        </button>

                    </div>

                </form>

                <p class="mt-4 mb-0">

                    <a href="index.php" class="link-pink">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali ke Login
                    </a>

                </p>

            </div>

        </div>

        <div class="text-center mt-4"
            style="font-size:11px; color:#A77B8D;">

            © <?php echo date('Y'); ?> Dapur Jajanan Ibu

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/adminlte.js"></script>

</body>
</html>

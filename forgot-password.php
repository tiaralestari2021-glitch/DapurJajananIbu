
<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set('Asia/Jakarta');

require_once 'config.php';
$db = new Database();

$pesan = "";
$jenis_pesan = "";

if (isset($_POST['ckirim'])) {

    $tuser = trim($_POST['tuser']);
    $temail = trim($_POST['temail']);

    if (empty($tuser) || empty($temail)) {

        $pesan = "Username dan email harus diisi.";
        $jenis_pesan = "danger";

    } else {

        $akun = $db->get("users", [
            'user' => $tuser,
            'email' => $temail
        ]);

        if ($akun) {

            $_SESSION['reset_user'] = $akun['user'];

            header("Location: reset-password.php");
            exit;

        } else {

            $pesan = "Username atau email tidak sesuai dengan akun.";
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

    <title>Lupa Password | Dapur Jajanan Ibu</title>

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

        .link-pink:hover {
            color: #D77FA2;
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
                    Lupa password kamu?
                    Masukkan username dan email yang
                    terdaftar untuk melanjutkan.
                </p>

                <?php if (!empty($pesan)) : ?>

                    <div class="alert alert-<?php echo $jenis_pesan; ?> alert-dismissible fade show"
                        role="alert">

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
                            type="text"
                            name="tuser"
                            class="form-control"
                            placeholder="Masukkan username"
                            value="<?php echo isset($_POST['tuser']) ? htmlspecialchars($_POST['tuser']) : ''; ?>"
                            required
                        >

                        <div class="input-group-text">
                            <i class="bi bi-person"></i>
                        </div>

                    </div>

                    <div class="input-group mb-3">

                        <input
                            type="email"
                            name="temail"
                            class="form-control"
                            placeholder="Masukkan alamat email"
                            value="<?php echo isset($_POST['temail']) ? htmlspecialchars($_POST['temail']) : ''; ?>"
                            required
                        >

                        <div class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </div>

                    </div>

                    <div class="d-grid">

                        <button type="submit"
                            name="ckirim"
                            class="btn btn-pink">

                            <i class="bi bi-arrow-right-circle me-1"></i>
                            Lanjutkan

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


<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set('Asia/Jakarta');

if (isset($_POST['clogin'])) {

    require_once 'config.php';
    $db = new Database();

    $tuser = trim($_POST['tuser']);
    $tpass = md5($_POST['tpass']);

    $ada = $db->countWhere("users", [
        'user' => $tuser,
        'pass' => $tpass
    ]);

    if ($ada > 0) {

        $d = $db->get("users", [
            'user' => $tuser
        ]);

        $role = strtolower(trim($d['role']));

        if ($role == 'admin') {

            $_SESSION['admin'] = true;

            header("Location: admin/index.php");
            exit;

        } elseif ($role == 'konsumen') {

            $_SESSION['konsumen'] = true;
            $_SESSION['nama'] = $d['nama'];

            header("Location: konsumen/index.php");
            exit;

        } else {

            echo "<script>alert('Role akun tidak dikenali!');</script>";

        }

    } else {

        echo "<script>alert('Username atau Password Salah!');</script>";

    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | Dapur Jajanan Ibu</title>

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
            margin: 0 0 15px 0;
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
            font-weight: 400;
            line-height: 1.4;
            color: #A88A96;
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

        .form-check-input:checked {
            background-color: #C85F89;
            border-color: #C85F89;
        }

        .form-check-label {
            font-size: 12px;
            color: #876B78;
        }

        .btn-login {
            background: #C85F89;
            border: none;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            padding: 9px 15px;
            border-radius: 7px;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: #A3446A;
            color: #FFFFFF;
        }

        .login-links {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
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
                    <strong>Senang bisa menyambut Anda.</strong>
                    <span>Silakan masuk untuk melanjutkan.</span>
                </p>

                <form method="post">

                    <div class="input-group mb-3">

                        <input
                            type="text"
                            name="tuser"
                            class="form-control"
                            placeholder="Username"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-people"></span>
                        </div>

                    </div>

                    <div class="input-group mb-3">

                        <input
                            type="password"
                            name="tpass"
                            class="form-control"
                            placeholder="Password"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>

                    </div>

                    <div class="row align-items-center">

                        <div class="col-8">

                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    value="1"
                                    id="remember"
                                    name="remember"
                                >

                                <label
                                    class="form-check-label"
                                    for="remember"
                                >
                                    Ingat saya
                                </label>

                            </div>

                        </div>

                        <div class="col-4">

                            <div class="d-grid">

                                <input
                                    type="submit"
                                    class="btn btn-login"
                                    name="clogin"
                                    value="Masuk"
                                >

                            </div>

                        </div>

                    </div>

                </form>

                <div class="login-links">

                    <a href="forgot-password.php">
                        Lupa Password?
                    </a>

                    <a href="register.php">
                        Mendaftar baru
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

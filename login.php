<?php
session_start();
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));

$koneksi = new mysqli("localhost", "root", "", "db_fafa");

if (isset($_SESSION['admin']) || isset($_SESSION['petugas']) || isset($_SESSION['dokter']) || isset($_SESSION['apoteker'])) {
    header("location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Informasi Klinik FAFA</title>
    <link rel="icon" href="images/favicon.png" type="image/x-icon">

    <!-- Bootstrap 5 CSS Offline & FontAwesome Offline -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/all.min.css" rel="stylesheet">
    <!-- Pastikan baris ini ada di dalam <head> -->
    <link href="css/themes/theme-pink.css" rel="stylesheet" />

    <style>
        :root {
            --pink-primary: #ec4899;
            --pink-hover: #db2777;
            --pink-bg: #fff5f8;
            --pink-border: #fbcfe8;
            --text-dark: #4a1525;
        }

        body {
            background: linear-gradient(135deg, #fce7f3 0%, #fff5f8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--text-dark);
        }

        .login-card {
            border: 1px solid var(--pink-border);
            border-radius: 1.25rem;
            box-shadow: 0 15px 35px rgba(236, 72, 153, 0.12);
            width: 100%;
            max-width: 420px;
            background-color: #ffffff;
        }

        .btn-primary-custom {
            background-color: var(--pink-primary);
            border: none;
            color: #ffffff;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 50rem;
            transition: all 0.2s ease-in-out;
        }

        .btn-primary-custom:hover {
            background-color: var(--pink-hover);
            color: #ffffff;
        }

        .form-control:focus {
            border-color: var(--pink-primary);
            box-shadow: 0 0 0 0.25rem rgba(236, 72, 153, 0.2);
        }
    </style>
</head>

<body>

    <div class="card login-card p-4 my-4">
        <div class="card-body">
            <div class="text-center mb-4">
                <img src="images/logofafa.png" width="80" alt="Logo" class="mb-3" onerror="this.src='images/favicon.png'">
                <h4 class="fw-bold m-0">Sistem Informasi Klinik FAFA</h4>
                <small class="text-muted">Silakan masuk ke akun Anda</small>
            </div>

            <?php
            if (isset($_POST['login'])) {
                $username = mysqli_real_escape_string($koneksi, $_POST['username']);
                $password = mysqli_real_escape_string($koneksi, $_POST['password']);

                $sql = $koneksi->query("SELECT * FROM tb_pengguna WHERE username='$username' AND password='$password'");
                $ketemu = $sql->num_rows;
                $data = $sql->fetch_assoc();

                if ($ketemu >= 1) {
                    if ($data['level'] == 'admin') {
                        $_SESSION['admin'] = $data['id'];
                    } elseif ($data['level'] == 'petugas') {
                        $_SESSION['petugas'] = $data['id'];
                    } elseif ($data['level'] == 'dokter') {
                        $_SESSION['dokter'] = $data['id'];
                    } elseif ($data['level'] == 'apoteker') {
                        $_SESSION['apoteker'] = $data['id'];
                    }
                    header("location:index.php");
                } else {
                    echo '<div class="alert alert-danger text-center py-2 mb-3 small rounded-3">Username atau Password salah!</div>';
                }
            }
            ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user text-muted"></i></span>
                        <input type="text" name="username" class="form-control border-start-0" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0" placeholder="Masukkan password" required>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" name="login" class="btn btn-primary-custom shadow-sm">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
session_start();
include 'koneksi.php';

// Jika sudah login, tidak perlu melihat form login lagi
if (!empty($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = md5($_POST['password']); // harus sama dengan format di kolom users.password

    // Prepared statement: aman dari tanda petik & SQL injection
    $stmt = mysqli_prepare($koneksi, "SELECT id_user, nama FROM users WHERE username = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);

    if ($data = mysqli_fetch_assoc($hasil)) {
        session_regenerate_id(true);
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama']    = $data['nama'];

        // Pastikan sesi tersimpan sebelum pindah halaman
        session_write_close();

        // Jika ada output (spasi/BOM/error) sebelum header, redirect gagal. Tampilkan penyebabnya.
        if (headers_sent($file, $baris)) {
            die("Redirect gagal: ada output di file $file baris $baris. Hapus spasi/enter/BOM sebelum tag &lt;?php.");
        }

        header("Location: index.php");
        exit;
    } else {
        $pesan = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .body {
            
        }
    .card {
        background: url('gambar/bg-login.jpg');
    }
    .login-title {
    color: #ffffff;
}

.form-label {
    color: #ffffff;
}
</style>
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body p-4">
                            <h4 class="text-center mb-4 login-title">Hallo Silahkan Login</h4>

                        <?php if (isset($pesan)) { ?>
                            <div class="alert alert-danger"><?= $pesan; ?></div>
                        <?php } ?>

                        <form method="POST" action="login.php">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <button type="submit" name="login" class="btn btn-success w-100">Login</button>                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
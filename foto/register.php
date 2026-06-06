<?php
// ============================================
// FILE: admin/register.php
// Halaman Registrasi Admin
// ============================================

session_start();

require_once '../config/database.php';

$error = '';
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek username sudah ada atau belum
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");

    if (mysqli_num_rows($cek) > 0) {

        $error = "----Username sudah digunakan!----";

    } else {

        // Simpan data ke database
        $query = "INSERT INTO users(nama, username, password)
                  VALUES('$nama', '$username', '$password')";

        if (mysqli_query($koneksi, $query)) {

            $sukses = "----Registrasi berhasil!----";

        } else {

            $error = "----Registrasi gagal!----";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Admin</title>

    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

<main>
    <div class="container">

        <div class="box">

            <h2 style="font-family: 'PMingLiU-ExtB';">
                Registrasi
            </h2>

            <!-- Notif Error -->
            <?php if ($error): ?>
                <div class="notif"
                style="
                background: transparent;
                color:red;
                width:400px;
                padding:10px;
                border-radius:12px;
                margin-bottom:10px;
                font-size:0.85rem;
                text-align:center;
                ">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Notif Sukses -->
            <?php if ($sukses): ?>
                <div class="notif"
                style="
                background: transparent;
                color:lime;
                width:400px;
                padding:10px;
                border-radius:12px;
                margin-bottom:10px;
                font-size:0.85rem;
                text-align:center;
                ">
                    <?php echo $sukses; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="input-box">
                    <input type="text" name="nama" required>
                    <label>Nama Lengkap</label>
                </div>

                <div class="input-box">
                    <input type="text" name="username" required>
                    <label>Username</label>
                </div>

                <div class="input-box">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>

                <button type="submit" class="btn">
                    DAFTAR
                </button>

                <div class="signup-link">
                    <p style="color:white; font-size:14px;">
                        Sudah punya akun?
                    </p>

                    <a href="login.php">Login</a>
                </div>

            </form>

        </div>

        <!-- Efek Background -->
        <?php for($i=0; $i<50; $i++): ?>
            <span style="--i:<?php echo $i; ?>;"></span>
        <?php endfor; ?>

    </div>
</main>

</body>
</html>
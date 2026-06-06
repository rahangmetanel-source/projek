<?php
// ============================================
// FILE: admin/login.php
// Halaman Login Admin (Pintu Masuk VIP!)
// ============================================

session_start(); // Nyalakan mesin gelang!

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

require_once '../config/database.php';

$error = '';

// Proses saat form login dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cari di database: ada user ini?
    $query = "SELECT * FROM users 
              WHERE username = '$username' 
              AND password = '$password'";

    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        // BERHASIL! Pasang gelang VIP!
        $user = mysqli_fetch_assoc($result);

        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_nama'] = $user['nama'];

        header("Location: ../dashboard.php?pesan=sukses");
        exit;
    } else {
        $error = "----Username atau password salah!----";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

<main>
    <div class="container">

        <div class="box">
        <h2 style="font-family: 'PMingLiU-ExtB';">Login</h2>

        <?php if ($error): ?>
            <div class="notif" style="background: transparent; color:red; width: 400px;  padding:10px; border-radius:12px; margin-bottom:10px; font-size:0.85rem; text-align: center;" >
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
           <div class="input-box">
                    <input type="text" name="username" required>
                    <label for="">Username </label>
                </div>
                <div class="input-box">
                    <input type="password" name="password" required>
                    <label for="">Password</label>
                </div>  

           <button type="submit" class="btn">LOGIN</button>
               <div class="signup-link">
                <p style="color: white; font-size:14px;">Belum Punya Akun?</p>
                <a href="register.php">Regristrasi</a>
               </div>
        </form>
        </div>
    <span style="--i:0;"></span>
        <span style="--i:1;"></span>
        <span style="--i:2;"></span>
        <span style="--i:3;"></span>
        <span style="--i:4;"></span>
        <span style="--i:5;"></span>
        <span style="--i:6;"></span>
        <span style="--i:7;"></span>
        <span style="--i:8;"></span>
        <span style="--i:9;"></span>
        <span style="--i:10;"></span>
        <span style="--i:11;"></span>
        <span style="--i:12;"></span>
        <span style="--i:13;"></span>
        <span style="--i:14;"></span>
        <span style="--i:15;"></span>
        <span style="--i:16;"></span>
        <span style="--i:17;"></span>
        <span style="--i:18;"></span>
        <span style="--i:19;"></span>
        <span style="--i:20;"></span>
        <span style="--i:21;"></span>
        <span style="--i:22;"></span>
        <span style="--i:23;"></span>
        <span style="--i:24;"></span>
        <span style="--i:25;"></span>
        <span style="--i:26;"></span>
        <span style="--i:27;"></span>
        <span style="--i:28;"></span>
        <span style="--i:29;"></span>
        <span style="--i:30;"></span>
        <span style="--i:31;"></span>
        <span style="--i:32;"></span>
        <span style="--i:33;"></span>
        <span style="--i:34;"></span>
        <span style="--i:35;"></span>
        <span style="--i:36;"></span>
        <span style="--i:37;"></span>
        <span style="--i:38;"></span>
        <span style="--i:39;"></span>
        <span style="--i:40;"></span>
        <span style="--i:41;"></span>
        <span style="--i:42;"></span>
        <span style="--i:43;"></span>
        <span style="--i:44;"></span>
        <span style="--i:45;"></span>
        <span style="--i:46;"></span>
        <span style="--i:47;"></span>
        <span style="--i:48;"></span>
        <span style="--i:49;"></span>

    </div>
</main>

</body>
</html>
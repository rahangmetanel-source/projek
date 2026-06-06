<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../config/database.php';

/* HITUNG TOTAL PROJECT */
$data = mysqli_query($koneksi, "SELECT * FROM projects");
$total_project = mysqli_num_rows($data);

$admin_nama = $_SESSION['admin_nama'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Gallery</title>

    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

    <div class="nav-samping">
        <h2 class="gel">My-Galery</h2>
        <a href="../index.php">Home<i class="bi bi-house"></i></a>
        <a href="../tampilkan.php">My Folder<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                fill="currentColor" class="bi bi-folder" viewBox="0 0 16 16">
                <path
                    d="M.54 3.87.5 3a2 2 0 0 1 2-2h3.672a2 2 0 0 1 1.414.586l.828.828A2 2 0 0 0 9.828 3h3.982a2 2 0 0 1 1.992 2.181l-.637 7A2 2 0 0 1 13.174 14H2.826a2 2 0 0 1-1.991-1.819l-.637-7a2 2 0 0 1 .342-1.31zM2.19 4a1 1 0 0 0-.996 1.09l.637 7a1 1 0 0 0 .995.91h10.348a1 1 0 0 0 .995-.91l.637-7A1 1 0 0 0 13.81 4zm4.69-1.707A1 1 0 0 0 6.172 2H2.5a1 1 0 0 0-1 .981l.006.139q.323-.119.684-.12h5.396z" />
            </svg></a>
        <a href="logout.php">Logout<i class="bi bi-box-arrow-right" style="color: white;"></i></a>
    </div>

    <div class="container-d">
        <div class="gel-1">
            <h4>Dashboard Gelery</h4>
            <a href="logout.php" class="logout-d">Logout</a>
        </div><br>
        <div class="gel-2">
            <h4>Dashboard Gelery</h4>
            <p>Kelola dan simpan foto-foto kamu di website ini</p>
        </div><br>
        <div class="card-ds">

            <div class="card-dalam-d">
                <i class="bi bi-images"></i>
                <h1>
                    <?php echo $total_project; ?>
                </h1>
                <p>Total Project</p>
            </div>

            <div class="card-dalam-d">
                <i class="bi bi-person-circle"></i>
                <h1>
                    <?php echo $admin_nama; ?>
                </h1>
                <p>Admin Login</p>
            </div>

            <div class="card-dalam-d">
                <i class="bi bi-calendar"></i>
                <h1>
                    <?php echo date('d M Y'); ?>
                </h1>
                <p>Tanggal Hari Ini</p>
            </div>

        </div>
    </div>

</body>

</html>
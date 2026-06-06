<?php
require_once "../config/database.php";

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$admin_nama = $_SESSION['admin_nama'];

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];

    // Ambil nama gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    // Folder upload
    $folder = "../uploads/";

    // Jika ada gambar baru
    if (!empty($gambar)) {
        move_uploaded_file($tmp, $folder . $gambar);
        $query = "UPDATE projects SET
                    judul = '$judul',
                    deskripsi = '$deskripsi',
                    gambar = '$gambar'
                  WHERE id = $id";
    } else {

        // Jika gambar tidak diganti
        $query = "UPDATE projects SET
                    judul = '$judul',
                    deskripsi = '$deskripsi'
                  WHERE id = $id";
    }

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../index.php?pesan=update");
        exit;
    } else {
        $error = "Gagal update: " . mysqli_error($koneksi);
    }
}

$query = "SELECT * FROM projects WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$project = mysqli_fetch_assoc($result);

if (!$project) {
    die("Data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <nav class="navbar-te">
        <div class="navbar-dalam">
            <a href="../index.php">My Website</a>
            <a href="tambah.php">Add My Project</a>
        </div>
    </nav>

    <main class="tmb-maine">
        <div class="tme-main-dlm">
            <h1>Edit Project</h1>

            <?php if (isset($error)) : ?>
            <div style="background:#ef4444;color:white;padding:12px;border-radius:8px;margin-bottom:15px;">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="tmb-form">

                <label>Judul Project:</label>
                <input type="text" name="judul" value="<?php echo $project['judul']; ?>" required>

                <label>Deskripsi:</label>
                <textarea name="deskripsi" rows="4" required><?php echo $project['deskripsi']; ?></textarea>

                <label>Gambar Project:</label>

                <img src="../uploads/<?php echo $project['gambar']; ?>" width="200"
                    style="display:block;margin-bottom:10px; border-radius: 8px; border: 2px solid black;">

                <input type="file" name="gambar" accept="image/*"><br>

                <button type="submit" class="btn-projet">Simpan Project</button>
                <a href="../index.php" style="display: inline-block; margin-top: 15px; color: #1900ff;">Kembali Ke
                    Dashboard</a>

            </form>
        </div>
    </main>

</body>

</html>
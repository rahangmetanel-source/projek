<?php
require_once "../config/database.php";
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = (int) $_GET['id'];

// 1. Ambil nama gambar dulu
$result = mysqli_query($koneksi, "SELECT gambar FROM projects WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if ($data) {
    $file = "../uploads/" . $data['gambar'];

    // 2. Hapus file jika ada
    if (!empty($data['gambar']) && file_exists($file)) {
        unlink($file);
    }

    // 3. Hapus data dari database
    $query = "DELETE FROM projects WHERE id = $id";
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../index.php?pesan=hapus");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }

} else {
    echo "Data tidak ditemukan!";
}



?>

    <?php
    require_once "../config/database.php";



    session_start();

    if(!isset($_SESSION['admin_id'])){
        header("Location: login.php");
        exit;
    }

    // $admin_nama = $_SESSION['admin_nama'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $judul = $_POST['judul'];
        $deskripsi = $_POST['deskripsi'];
        $gambar = '';

        // ---proses apload gambar----
    if($_FILES['gambar']['name'] != ''){
        $tipe_ok = ['image/jpeg',  'image/png', 'image/gif', 'image/webp'];

        if(in_array($_FILES['gambar']['type'], $tipe_ok)) {
            if($_FILES['gambar'] ['size'] <= 2000000){
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $gambar = time() . '.' . $ext;

            move_uploaded_file(
                $_FILES['gambar']['tmp_name'], '../uploads/' . $gambar );
            }else {
                $error = "Ukuran file anda terlalu besar! 2MB";
            }
        } else {
            $error = "Tipe file tidak diijinkan! Hanya JPG/PNG/GIF";
        }
    }

    if(!isset($error)){
        $query = "INSERT INTO projects (judul, deskripsi, gambar) 
    VALUES ('$judul', '$deskripsi', '$gambar')";

        if(mysqli_query($koneksi, $query)){
            header("Location: ../index.php?pesan=sukses");
            exit;
        }else {
            $error = "Gagal menyimpan: " . mysqli_error($koneksi);
        }
        
    }
    }

    // ---penutup apload ---
    ?>

    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tambah Projek</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>
        <nav class="navbar-te">
    <div class="navbar-dalam">
    <a href="../index.php" >My Website</a>
    <a href="tambah.php" >Add My Project</a>
    </div>
</nav>

        <main class="tmb-main">
            <div class="tmb-main-dlm">
            <h1>Add New Project</h1>
            <?php if (isset($error)) : ?>
            <div style="background: #ef4444; color: white; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
            <?php echo $error; ?>

            </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="tmb-form">
                <label>Judul Project:</label>
                <input type="text" name="judul" placeholder="Contoh Website Tokoh Online:" required>
                <label>Deskripsi:</label>
                <textarea name="deskripsi" rows="4" placeholder="Jelaskan Projet Ini..." required></textarea>
                <label>Gambar Project:</label>
                <input type="file" name="gambar" accept="image/*"><br>
                <button type="submit" class="btn-projet">Simpan Project</button>
                <a href="../index.php" style="display: inline-block; margin-top: 15px; color: #1900ff;">Kembali Ke Dashboard</a>
            </form>
            </div>
        </main>


    </body>
    </html>
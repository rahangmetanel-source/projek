<?php

require_once 'config/database.php';

$keyword = isset($_GET['cari']) ? $_GET['cari'] : '';

if ($keyword) {
    $query = "SELECT * FROM projects 
          WHERE judul LIKE '%$keyword%' 
          OR deskripsi LIKE '%$keyword%' 
          ORDER BY tanggal DESC";
} else {
    $query = "SELECT * FROM projects ORDER BY tanggal DESC";
}

$result = mysqli_query($koneksi, $query);
$total  = mysqli_num_rows($result);


// 3. Cek apakah ada pesan sukses dari tambah data
$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>


<body>
    <div class="nav-samping">
        <h2 class="gel">My-Galery</h2>
        <a href="foto/dashboard.php">DASHBOARD<i class="bi bi-speedometer2"></i></a>
        <a href="foto/tambah.php">Project<i class="bi bi-file-plus"></i></a>
        <a href="tampilkan.php">My Folder<i class="bi bi-speedometer"></i></a>
        <a href="foto/logout.php">Logout<i class="bi bi-box-arrow-right" style="color: white;"></i></a>
    </div>
    <div class="navbar">
        <div class="menu">
            <div class="menu-1">
                <h3 class="wel">Welcome........</h3>
            </div>



            <div class="menu-2">
                <form method="GET" action="" class="cari">
                    <input type="text" name="cari" placeholder="Cari judul, ..."
                        value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
                    <button type="submit" class="btn-cari">Cari</button>

                    <!-- Tombol reset -->
                    <a href="index.php" class="a-rst">Reset</a>
                </form>
            </div>
        
        </div>
    </div>





    <div class="container"><br>
    
        <?php $no = 1; ?>
        <?php while ($project = mysqli_fetch_assoc($result)) :?>

        <div class="card">
            <div class="card-dalam">
                <h3 style="color: black; text-shadow: 0 0 10px white;">
                    <?php echo $project['judul']; ?>
                </h3>
                <?php if ($project['gambar']) : ?>
                <img src="uploads/<?php echo $project['gambar'] ?>" class="gm" alt="<?php echo $project['judul']; ?>">
                <?php else : ?>
                <?php endif; ?>



                <p style="color: #000000; font-size: 20px" >
                    <?php echo $project['deskripsi']; ?>
                </p>
                <small style="color: #000000;">
                    <?php echo $project['tanggal']; ?>
                </small><br>
                <div class="tombol">
                    <a href="foto/edit.php?id=<?php echo $project['id']; ?>" class="edit"> Edit</a>
                    <a href="foto/delete.php?id=<?php echo $project['id']; ?>" class="hapus"
                        onclick="return confirm('Yakin Mau di Hapus?')"> Hapus</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>

    </div>
    </div>

</body>

</html>
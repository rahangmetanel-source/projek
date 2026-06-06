<?php

require_once 'config/database.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: foto/login.php");
    exit;
}


$folder = "uploads/";

$files = scandir($folder);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    
</head>
<body>
 <div class="jl">
<h2>Folder Gallery</h2>
<a href="foto/dashboard.php">Back My Dashboard</a>
</div>

 <div class="gal">
<?php
foreach($files as $file){

    if($file != "." && $file != ".."){

       echo "
        <div class='card-h'>

            <img src='uploads/$file' onclick='munculTombol(this)'>

            <form action='hapus.php' method='GET'>

                <input type='hidden' name='file' value='$file'>

                <button class='hapus-2'>
                    Hapus
                </button>

            </form>

        </div>
        ";

}

}
?>
</div> 
<script>
function munculTombol(img){

    // sembunyikan semua tombol dulu
    let semuaTombol = document.querySelectorAll('.hapus-2');
    semuaTombol.forEach(t => {
        t.style.display = 'none';
    });

    // tampilkan tombol di card yang diklik
    let card = img.parentElement;
    let tombol = card.querySelector('.hapus-2');

    tombol.style.display = 'block';
}
</script>

</body>
</html>


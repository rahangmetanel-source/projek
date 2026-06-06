<?php

require_once "config/database.php";
$file = $_GET['file'];

$path = "uploads/" . $file;

if(file_exists($path)){

    unlink($path);

}

header("Location: tampilkan.php");
exit;

?>
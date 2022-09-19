<?php
include('inc/config.php');
include('inc/baglanti.php');

$sql=('SELECT * FROM `admin`');
$sorgu = mysqli_query($con, $sql);

include('pages/header.php');
include('pages/adminler/index.php');
include('pages/footer.php');
?>

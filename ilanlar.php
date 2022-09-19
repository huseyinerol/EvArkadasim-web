<?php
include('inc/config.php');
include('inc/baglanti.php');

$sql='SELECT * FROM `evler` 
INNER JOIN uyeler ON evler.u_id=uyeler.id
WHERE 1';
$sorgu=mysqli_query($con,$sql);

include('user/header.php');
include('user/ilanlar/index.php');
include('user/footer.php');
?>

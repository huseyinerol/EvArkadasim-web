<?php
include('inc/config.php');
include('inc/baglanti.php');

$sql=('SELECT *, istekler.id AS id, istekler.detay AS detay, istekler.tarih AS tarih FROM `istekler` 
	INNER JOIN uyeler ON istekler.u_id = uyeler.id
	INNER JOIN evler ON istekler.ev_id = evler.id');
$sorgu = mysqli_query($con, $sql);

include('pages/header.php');
include('pages/istekler/index.php');
include('pages/footer.php');
?>

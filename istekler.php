<?php
include('inc/config.php');
include('inc/baglanti.php');

$u_id	= $_SESSION["id"];
$result = true;

$sql_gelen = 'SELECT *, istekler.id AS id, istekler.detay AS detay FROM `istekler` 
		INNER JOIN uyeler ON istekler.u_id = uyeler.id
		INNER JOIN evler ON istekler.ev_id = evler.id
        INNER JOIN meslekler ON uyeler.meslek_id = meslekler.id
		WHERE evler.u_id = '.$u_id;
		
$sql_giden = 'SELECT *, istekler.id AS id FROM `istekler` 
INNER JOIN evler ON istekler.ev_id = evler.id
INNER JOIN uyeler ON evler.u_id = uyeler.id
WHERE istekler.u_id = '.$u_id;

$gelenler = mysqli_query($con, $sql_gelen);
$gidenler = mysqli_query($con, $sql_giden);


include('user/header.php');
include('user/istek/istekler.php');
include('user/footer.php');
?>

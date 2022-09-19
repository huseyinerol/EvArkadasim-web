<?php
include('inc/config.php');
include('inc/baglanti.php');

$sql=('SELECT *, uyeler.id AS id FROM `uyeler` 
        INNER JOIN meslekler ON uyeler.meslek_id = meslekler.id');
$sorgu = mysqli_query($con, $sql);

include('pages/header.php');
include('pages/uyeler/index.php');
include('pages/footer.php');
?>
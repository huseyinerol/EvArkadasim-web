<?php
include('inc/config.php');
include('inc/baglanti.php');

$id = $_GET["id"]; 
$u_id	= $_SESSION["id"];

$yazilabilir = true;
$sql = "SELECT id FROM istekler WHERE u_id = $u_id AND ev_id = $id";
$sorgu = mysqli_query($con, $sql);
if($sorgu->num_rows) $yazilabilir = false;

$sql="SELECT * FROM evler WHERE id = $id";
$sorgu=mysqli_query($con,$sql);



$sonuc=mysqli_fetch_assoc($sorgu);
include('user/header.php');
include('user/ilan_detay/index.php');
include('user/footer.php');
?>

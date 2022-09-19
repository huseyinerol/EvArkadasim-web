<?php
include('inc/config.php');
include('inc/baglanti.php');

$u_id	= $_SESSION["id"];
$id 	= @$_GET['id'];
$onay	= @$_GET["onay"];

$result = true;

$sql = "UPDATE istekler SET onay = '$onay' WHERE id = '$id'";

$kaydet = mysqli_query($con, $sql) or $result = false;

if($result){
	$alert_message = str_replace([1, 2], ["Ev başarıyla onaylandı", "Ev başarıyla reddedildi"], $onay);
	$alert_class = "success";
	header("Refresh: 1; url=istekler.php");
} else {
	$alert_message = "Bir hata oluştu: ". mysqli_error($con);
	$alert_class = "danger";
}



include('user/header.php');
include('user/istek/islem.php');
include('user/footer.php');
?>

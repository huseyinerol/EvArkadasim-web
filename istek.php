<?php
include('inc/config.php');
include('inc/baglanti.php');

$u_id	= $_SESSION["id"];
$ev_id 	= @$_POST['ev_id'];
$detay 	= @$_POST['detay'];

$result = true;

$sql = "INSERT INTO istekler (u_id, ev_id, detay) VALUES ('$u_id', '$ev_id', '$detay')";

$kaydet = mysqli_query($con, $sql) or $result = false;

if($result){
	$alert_message = "İstek başarıyla gönderildi";
	$alert_class = "success";
} else {
	$alert_message = "Kayıt gerçekleşmedi: ". mysqli_error($con);
	$alert_class = "danger";
}



include('user/header.php');
include('user/istek/islem.php');
include('user/footer.php');
?>

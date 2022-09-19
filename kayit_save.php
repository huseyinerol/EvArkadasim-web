<?php
include('inc/config.php');
include('inc/baglanti.php');

if(isset($_POST["il"]) &&!empty($_POST["il"])){
	$il 		= $_POST["il"];
	$ilce		= $_POST["ilce"];
	$kat		= $_POST["kat"];
	$esya		= $_POST["esya"];
	$ozel_oda 	= $_POST["ozel_oda"];
	$aranan_c	= $_POST["aranan_c"];
	$kalan_c	= $_POST["kalan_c"];
	$kalan_s	= $_POST["kalan_s"];
	$sigara		= $_POST["sigara"];
	$kira		= $_POST["kira"];
	$depozito	= $_POST["depozito"];
	$detay		= $_POST["detay"];
	$u_id		= $_SESSION['id'];
	
	
	$result = true;
    if(isset($_SESSION['giris'])){
		$kaydet = mysqli_query($con,"insert into evler (id, u_id, il, ilce, kat, esya, ozel_oda, a_cinsiyet, k_cinsiyet, k_sayisi, sigara, kira, depozito, detay) 
						values (NULL, '$u_id', '$il', '$ilce', '$kat', '$esya', '$ozel_oda', '$aranan_c', '$kalan_c', '$kalan_s', '$sigara', '$kira', '$depozito','$detay')") or $result = false;
		if($result){
			$alert_class 	= "primary";
			$alert_message	= "Kayıt  başarılı!";
			header("Refresh: 1; url=ilanlar.php");
		} else {
			$alert_class 	= "danger";
			$alert_message	= "Kayıt başarısız!: ".mysqli_error($con);
		}
    } else {
		$result = false;
		$alert_class 	= "danger";
		$alert_message	= "Kayıt başarısız, kullanıcı girişi yapın!";
	}
}	


include('user/header.php');
include('user/kayit/save.php');
include('user/footer.php');
?>

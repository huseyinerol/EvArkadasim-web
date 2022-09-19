<?php
include('inc/config.php');
include('inc/baglanti.php');

if(isset($_POST["email"]) &&!empty($_POST["email"])){
	$ad			= $_POST["ad"];
	$soyad		= $_POST["soyad"];
	$email		= $_POST["email"];
	$sifre 		= $_POST["sifre"];
	$sifre2		= $_POST["sifre2"];

	if($sifre == $sifre2){
		$result = true;
		$kaydet = mysqli_query($con,"INSERT INTO admin (id, ad, soyad, email, sifre) values (NULL, '$ad', '$soyad', '$email', '$sifre')") or $result = false;
		if($result){
			$alert_class 	= "primary";
			$alert_message	= "Kayıt  başarılı!";
			header("Refresh: 1; url=adminler.php");
		} else {
			$alert_class 	= "danger";
			$alert_message	= "Kayıt başarısız!: ".mysqli_error($con);
		}
	}
}


include('pages/header.php');
include('pages/kayit/save.php');
include('pages/footer.php');
?>
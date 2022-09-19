<?php 
include('inc/config.php');
include('inc/baglanti.php');



	$email = $_POST["email"];
	$sifre = $_POST["sifre"];

	$sorgu = mysqli_query($con,"SELECT id, ad, soyad, sifre FROM admin WHERE email='$email' LIMIT 1");
	$record = mysqli_fetch_object($sorgu);

	if(isset($record->sifre)){
		if($sifre == $record->sifre){

			$_SESSION['giris']=true;
			$_SESSION['ad']=$record->ad;
			$_SESSION['soyad']=$record->soyad;
			$_SESSION['id']=$record->id;

			$alert_class 	= "primary";
			$alert_message	= "Giriş  başarılı, yönlendirileceksiniz...";

			$ad 		= $record->ad;
			$soyad 		= $record->soyad;
			
			header("Refresh: 2; url=anasayfa.php");
			
		} else {
			$alert_class 	= "danger";
			$alert_message	= "Giriş başarısız, yanlış şifre!";
			header("Refresh: 2; url=index.php");
		}
	} else {
		$alert_class 	= "danger";
		$alert_message	= "Giriş başarısız, böyle bir kullanıcı yok!";
		header("Refresh: 2; url=http://localhost/EvArkadasim/");
	}


include('pages/login_header.php');
include('pages/login/save.php');
include('pages/login_footer.php');
?>
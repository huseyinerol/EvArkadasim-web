<?php 
include('inc/config.php');
include('inc/baglanti.php');

if($page == "save") {
	$sayfalama = [
		'Giriş Yap'	=> "login.php", 
		'İşlem'		=> "login.php?p=save"
		];
	$page_main = 'user/login/save.php';

	$eposta = $_POST["eposta"];
	$sifre = $_POST["sifre"];

	$sorgu = mysqli_query($con,"SELECT id, isim, soyisim, sifre FROM uyeler WHERE eposta='$eposta' LIMIT 1");
	$record = mysqli_fetch_object($sorgu);

	if(isset($record->sifre)){
		if($sifre == $record->sifre){

			$_SESSION['giris']=true;
			$_SESSION['eposta']=$eposta;
			$_SESSION['id']=$record->id;

			$alert_class 	= "primary";
			$alert_message	= "Giriş  başarılı, yönlendirileceksiniz...";

			$isim 		= $record->isim;
			$soyisim 	= $record->soyisim;
			
			header("Refresh: 2; url=index.php");
			
		} else {
			$alert_class 	= "danger";
			$alert_message	= "Giriş başarısız, yanlış şifre!";
		}
	} else {
		$alert_class 	= "danger";
		$alert_message	= "Giriş başarısız, böyle bir kullanıcı yok!";
	}
} else if($page == "register") {
	$sayfalama = [
		'Giriş Yap'	=> "login.php", 
		'Kayıt Ol'	=> "login.php?p=register"
		];
	$sayfa_baslik = "Kayıt Ol";
	$page_main = 'user/login/register.php';
} else if($page == "register_save") {
	$sayfalama = [
		'Giriş Yap'	=> "login.php", 
		'Kayıt Ol'	=> "login.php?p=register",
		'İşlem'		=> "login.php?p=register_save"
		];
	$sayfa_baslik = "Kayıt Gerçekleştiriliyor";
	$page_main = 'user/login/register_save.php';

	$isim 		= $_POST["isim"];
	$soyisim	= $_POST["soyisim"];
	$eposta		= $_POST["eposta"];
	$sifre		= $_POST["sifre"];
	$sifre2 	= $_POST["sifre2"];

	$cinsiyet	= $_POST["cinsiyet"];
	$meslek		= $_POST["meslek"];
	$dogum		= $_POST["dogum"];
	$sigara		= $_POST["sigara"];
	$alkol		= $_POST["alkol"];
	$beslenme	= $_POST["beslenme"];

	$result = true;
	if($sifre == $sifre2){
		$kaydet = mysqli_query($con,"insert into uyeler (id, isim, soyisim, eposta, sifre, cinsiyet, dogum, meslek_id, sigara, alkol, beslenme) 
								values (NULL, '$isim', '$soyisim', '$eposta', '$sifre', '$cinsiyet', '$dogum', '$meslek', '$sigara', '$alkol', '$beslenme')") or $result = false;
		if($result){
			$alert_class 	= "primary";
			$alert_message	= "Kayıt  başarılı!";
		} else {
			$alert_class 	= "danger";
			$alert_message	= "Kayıt başarısız!";
		}
	} else {
		$result = false;
		$alert_class 	= "danger";
		$alert_message	= "Kayıt başarısız, şifre eşleşmiyor!";
	}
} 
 else {
	$sayfalama = [
		'Giriş Yap'	=> "login.php"
		];
	$sayfa_baslik = "Giriş Yap";
	$page_main = 'user/login/index.php';
}

include('user/header.php');
include($page_main);
include('user/footer.php');
?>
<?php
include('inc/config.php');
include('inc/baglanti.php');

if(isset($_POST["meslek"]) &&!empty($_POST["meslek"])){
	$id 		= $_POST["id"];
	$meslek		= $_POST["meslek"];

	
	$result = true;
	$kaydet = mysqli_query($con,"INSERT INTO meslekler (id, meslek) values (NULL, '$meslek')") or $result = false;
	if($result){
		$alert_class 	= "primary";
		$alert_message	= "Kayıt  başarılı!";
		header("Refresh: 1; url=anasayfa.php");
	} else {
		$alert_class 	= "danger";
		$alert_message	= "Kayıt başarısız!: ".mysqli_error($con);
	}
  
}	


include('pages/header.php');
include('pages/kayit/save.php');
include('pages/footer.php');
?>
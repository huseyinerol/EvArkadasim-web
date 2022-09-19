<?php


echo '
		<div class="card">
			<div class="card-body">
				<h5 class="card-title">'.$sonuc["il"].' </h5>
				<h6 class="card-subtitle mb-2 text-muted">'.$sonuc["ilce"].'</h6>
				<p class="card-text">Kira: '.$sonuc["kira"].'₺ Depozito: '.$sonuc["depozito"].'₺</p>
				<p class="card-text">Evin Katı:'.$sonuc["kat"].' Eşya Durumu: '.$sonuc["esya"].' Özel Oda Durumu: '.$sonuc["ozel_oda"].'</p>
				<p class="card-text">Sigara İçilebilme Durumu: '.$sonuc["sigara"].'</p>';
			if($sonuc["sigara"]==0)
				echo '<p class="card-text">Sigara İçilebilme Durumu: İçilemez </p>';
			else if($sonuc["sigara"]==1)
				echo '<p class="card-text">Sigara İçilebilme Durumu: İçilebilir </p>';
			if($sonuc["a_cinsiyet"]==1)
				echo '<p class="card-text">Aranılan Cinsiyet: Erkek </p>';
			else if($sonuc["a_cinsiyet"]==2)
				echo '<p class="card-text">Aranılan Cinsiyet: Kadın </p>';
			
			if($sonuc["k_cinsiyet"]==1)
				echo '<p class="card-text">Evde Kalanların Cinsiyeti: Erkek </p>';
			else if($sonuc["k_cinsiyet"]==2)
				echo '<p class="card-text">Evde Kalanların Cinsiyeti: Kadın </p>';
				
		echo'	<p class="card-text">Detay: '.$sonuc["detay"].'</p>';
		
?>


<?php if($yazilabilir){ ?>
<form action="istek.php" method="POST">
<input name="ev_id" value="<?=$sonuc['id']?>" hidden>
  <div class="form-group">
    <textarea class="form-control" name="detay" rows="3" placeholder="Mesajınız-İletişim bilgisi paylaşınız" required></textarea>
  </div>
<button type="submit" class="btn btn-primary">İstek Gönder</button>
</form>
<?php }else { ?>
<br>
<i><span class="badge">Bu ilana istek gönderdiniz</span></i>
<?php } ?>
</div>
</div>

Gelen İstekleriniz<br>
<?php while($istek = mysqli_fetch_assoc($gelenler)){ ?>
<div class="alert alert-<?=str_replace([0, 1, 2], ["info", "success", "danger"], $istek["onay"])?> text-left" role="alert">
  <span class="badge badge-<?=str_replace([0, 1, 2], ["info", "success", "danger"], $istek["onay"])?>">
	<?=str_replace([0, 1, 2], ["İstek beklemede", "<b>İsteğiniz kabul edildi!</b>", "İsteğiniz reddedildi."], $istek["onay"])?>
  </span> 
  <span class='text-capitalize'><b><?=$istek["isim"]?></b></span> 
  <span class='text-capitalize'><b><?=$istek["soyisim"]?></b></span> 
  size bir istek yolladı!
  
  <button type="button" class="btn btn-danger btn-sm float-right fa fa-times"></button> 
  <button type="button" class="btn btn-success btn-sm float-right mr-1 fa fa-check"></button> 
  <div style="margin-top: 3px">
	  <span class="badge badge-light"><?=($istek["cinsiyet"] == 2) ? 'Kadın' : 'Erkek'?></span> 
	  <span class="badge badge-light"><?=($istek["sigara"]) ? 'Sigara içiyor' : 'Sigara içmiyor'?></span>
	  <span class="badge badge-light"><?=str_replace([0, 1, 2], ["Alkol kullanmıyor", "Sosyal içici", "Alkol kullanıyor"], $istek["alkol"])?></span>
	  <span class="badge badge-light"><?=str_replace([0, 1, 2], ["Vejeteryan/Vegan değil", "Vejeteryan", "Vegan"], $istek["beslenme"])?></span>
	  <span class="badge badge-light"><?=$istek["meslek"]?></span>
	  <br>
	  <span class="badge badge "><b>Mesaj:</b> <?=$istek["detay"]?></span>
	  <br>
  </div>
</div>
<?php } ?>

Gönderilen İstekleriniz<br>
<?php while($istek = mysqli_fetch_assoc($gidenler)){ ?>
<a href="ilan_detay.php?id=<?=$istek["id"]?>" class="text-decoration-none" target="_blank">
<div class="alert alert-<?=str_replace([0, 1, 2], ["warning", "success", "danger"], $istek["onay"])?> text-left" role="alert">
  <span class="badge badge-<?=str_replace([0, 1, 2], ["warning", "success", "danger"], $istek["onay"])?>">
	<?=str_replace([0, 1, 2], ["İstek beklemede", "<b>İsteğiniz kabul edildi!</b>", "İsteğiniz reddedildi."], $istek["onay"])?>
  </span> 
  <span class='text-capitalize'><b><?=$istek["isim"]?></b></span> 
  <span class='text-capitalize'><b><?=$istek["soyisim"]?></b></span> 
  tarafından açılan ev ilanı 
  <div style="margin-top: 3px">
	  <span class="badge badge-light"><?=$istek["il"]?></span> 
	  <span class="badge badge-light"><?=$istek["ilce"]?></span>
	  <span class="badge badge-light"><?=($istek["esya"]) ? 'Eşyalı' : 'Eşyasız'?></span> 
	  <span class="badge badge-light"><?=($istek["depozito"]) ? 'Depozitosuz' : 'Depozitolu'?></span> 
	  <span class="badge badge-light"><?=$istek["kira"]?>₺</span> 
	  <br>
	  <span class="badge badge"><b>Detay:</b> <?=$istek["detay"]?></span>
	  <br>
  </div>
</div>
</a>
<?php } ?>
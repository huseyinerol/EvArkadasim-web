Gelen İstekleriniz<br>
<?php while($istek = mysqli_fetch_assoc($gelenler)){ 
$alert_class = str_replace([0, 1, 2], ["info", "success", "danger"], $istek["onay"]);?>
<div class="alert alert-<?=$alert_class?> text-left" role="alert">
  <span class="badge badge-<?=$alert_class?>">
	<i class="fa fa-<?=str_replace([0, 1, 2], ["hourglass", "check", "times"], $istek["onay"])?>"></i>
  </span> 
  <b class='text-capitalize'><?=$istek["isim"]?></b>
  <b class='text-capitalize'><?=$istek["soyisim"]?></b> 
  size bir istek yolladı!

  <?php if(!$istek["onay"]) { ?>
  <a href="istek_onay.php?onay=2&id=<?=$istek["id"]?>" class="btn btn-danger btn-sm float-right fa fa-times"></a> 
  <a href="istek_onay.php?onay=1&id=<?=$istek["id"]?>" class="btn btn-success btn-sm float-right mr-1 fa fa-check"></a> 
  <?php } ?>

  <div style="margin-top: 3px">
	  <span class="badge badge-<?=$alert_class?>"><?=($istek["cinsiyet"] == 2) ? 'Kadın' : 'Erkek'?></span> 
	  <span class="badge badge-<?=$alert_class?>"><?=($istek["sigara"]) ? 'Sigara içiyor' : 'Sigara içmiyor'?></span>
	  <span class="badge badge-<?=$alert_class?>"><?=str_replace([0, 1, 2], ["Alkol kullanmıyor", "Sosyal içici", "Alkol kullanıyor"], $istek["alkol"])?></span>
	  <span class="badge badge-<?=$alert_class?>"><?=str_replace([0, 1, 2], ["Vejeteryan/Vegan değil", "Vejeteryan", "Vegan"], $istek["beslenme"])?></span>
	  <span class="badge badge-<?=$alert_class?>"><?=$istek["meslek"]?></span>
	  <br>
	  <span class="badge badge "><b>Mesaj:</b> <?=$istek["detay"]?></span>
	  <br>
  </div>
</div>
<?php } ?>

Gönderilen İstekleriniz<br>
<?php while($istek = mysqli_fetch_assoc($gidenler)){ 
$alert_class = str_replace([0, 1, 2], ["warning", "success", "danger"], $istek["onay"]);?>
<a href="ilan_detay.php?id=<?=$istek["id"]?>" class="text-decoration-none" target="_blank">
<div class="alert alert-<?=$alert_class?> text-left" role="alert">
  <span class="badge badge-<?=$alert_class?>">
	<i class="fa fa-<?=str_replace([0, 1, 2], ["hourglass", "check", "times"], $istek["onay"])?>"></i>
  </span> 
  <span class='text-capitalize'><b><?=$istek["isim"]?></b></span> 
  <span class='text-capitalize'><b><?=$istek["soyisim"]?></b></span> 
  tarafından açılan ev ilanı 
  <div style="margin-top: 3px">
	  <span class="badge badge-<?=$alert_class?>"><?=$istek["il"]?></span> 
	  <span class="badge badge-<?=$alert_class?>"><?=$istek["ilce"]?></span>
	  <span class="badge badge-<?=$alert_class?>"><?=($istek["esya"]) ? 'Eşyalı' : 'Eşyasız'?></span> 
	  <span class="badge badge-<?=$alert_class?>"><?=($istek["depozito"]) ? 'Depozitosuz' : 'Depozitolu'?></span> 
	  <span class="badge badge-<?=$alert_class?>"><?=$istek["kira"]?>₺</span> 
	  <br>
	  <span class="badge badge"><b>Detay:</b> <?=$istek["detay"]?></span>
	  <br>
  </div>
</div>
</a>
<?php } ?>
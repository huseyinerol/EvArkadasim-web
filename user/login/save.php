<div class="alert alert-<?php echo $alert_class;?> role="alert">
  <?php echo (isset($isim)) ? "Hoşgeldin, <b>$isim $soyisim</b> <br>" : ""; ?> <?php echo $alert_message;?>
</div>
<a href="javascript:history.back()">Geri dön</a>
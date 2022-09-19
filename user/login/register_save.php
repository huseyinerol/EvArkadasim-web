<div class="alert alert-<?php echo $alert_class;?> role="alert">
  <?php echo ($result) ? "Kaydınız tamamlandı, <b>$isim $soyisim</b> <br>" : ""; ?> <?php echo $alert_message;?>
</div>
<?php echo ($result) ? '<a href="login.php">Giriş yapmak için tıklayınız</a>' : '<a href="javascript:history.back()">Geri dön</a>'?>
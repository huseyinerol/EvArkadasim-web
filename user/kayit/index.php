<form class="form-register" method="POST" action="kayit_save.php">
  <div class="text-center mb-4">
    <h1 class="h3 mb-3 font-weight-normal">Ev Kaydı Oluştur</h1>
  </div>
<div class="form-group">
<div class="form-row">
  <div class="form-label-group col-md-6">
	<select id="inputIl" name="il" class="form-control" required="">
		<option selected disabled value>İl Seçiniz</option>
		<option>Ankara</option>
		<option>İstanbul</option>
		<option>İzmir</option>
	</select>
  </div>
  
  <div class="form-label-group col-md-6">
	<select id="inputIlce" name="ilce" class="form-control" required="">
		<option selected disabled value>İlçe Seçiniz</option>
		<option>Merkez</option>
		<option>Çankaya</option>
		<option>Gölbaşı</option>
	</select>
  </div>
</div>
</div>

<div class="form-group">
<div class="form-row">
	<div class="form-label-group col-md-4">
		<input id="inputKat" name="kat" type="text" class="form-control" placeholder="Kat" required="">
		<label for="inputKat">Kat Giriniz (Sayı İle)</label>
    </div>  
	<div class="form-label-group col-md-4">
	<select id="inputEsya" name="esya" class="form-control">
	<option selected disabled value="">Eşya Durumu</option>
	<option value="0">Eşya Yok</option>
	<option value="1">Eşya Var</option>
	</select>
	</div>
    <div class="form-label-group col-md-4">
	  <select id="inputOzel_oda" name="ozel_oda" class="form-control">
	  <option selected disabled value="">Özel Oda Durumu</option>
	  <option value="0">Özel Oda Yok</option>
	  <option value="1">Özel Oda Var</option>
	  </select>
    </div>
</div>
</div>

<div class="form-group">
<div class="form-row">
    <div class="form-label-group col-md-4">
	  <select id="inputSigara" name="sigara" class="form-control">
	  <option selected disabled value="">Sigara İçilebilme Durumu</option>
	  <option value="0">İçilemez</option>
	  <option value="1">İçilebilir</option>
	  </select>
    </div>
	
	<div class="form-label-group col-md-4">
	  <select id="inputAranan_c" name="aranan_c" class="form-control">
	  <option selected disabled value="">Aranılan Cinsiyet</option>
	  <option value="1">Erkek</option>
	  <option value="2">Kadın</option>
	  </select>
	</div>
    <div class="form-label-group col-md-4">
	  <select id="inputKalan_c" name="kalan_c" class="form-control">
	  <option selected disabled value="">Kalanların Cinsiyeti</option>
	  <option value="1">Erkek</option>
	  <option value="2">Kadın</option>
	  </select>
    </div>
</div>
</div>

<div class="form-group">
<div class="form-row">
  <div class="form-label-group col-md-4">
    <input id="inputKalan_s" name="kalan_s" type="text" class="form-control" placeholder="Kalan Kişi Sayısı" required="">
    <label for="inputKalan_s">Kalan Kişi Sayısı</label>
  </div>
  
  <div class="form-label-group col-md-4">
    <input id="inputKira" name="kira" type="text" class="form-control" placeholder="Kira" required="">
    <label for="inputKira">Kira</label>
  </div>
  <div class="form-label-group col-md-4">
    <input id="inputDepozito" name="depozito" type="text" class="form-control" placeholder="Depozito" required="">
    <label for="inputDepozito">Depozito</label>
  </div>
</div>
</div>

<div class="form-group">
  <div class="form-label-group">
    <textarea id="inputDetay" name="detay" class="form-control" rows="3" placeholder="Detaylar" required=""></textarea>
	<label for="inputDetay"></label>
  </div>
</div>

	<button class="btn btn-primary btn-block" type="submit">Kaydet</button>
</form>

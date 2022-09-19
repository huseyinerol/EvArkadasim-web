<form class="form-register" method="POST" action="?p=register_save">
  <div class="text-center mb-4">
    <h1 class="h3 mb-3 font-weight-normal">Kayıt Ol</h1>
  </div>
<div class="form-group">
<div class="form-row">
  <div class="form-label-group col-md-6">
    <input id="inputIsim" name="isim" type="text" class="form-control" placeholder="Isim" required>
    <label for="inputIsim">İsim</label>
  </div>
  
  <div class="form-label-group col-md-6">
    <input id="inputSoyisim" name="soyisim" type="text" class="form-control" placeholder="Soyisim" required>
    <label for="inputSoyisim">Soyisim</label>
  </div>
</div>
</div>
<div class="form-group">
  <div class="form-label-group">
    <input id="inputEposta" name="eposta" type="email" class="form-control" placeholder="E-Posta Adresi" required>
    <label for="inputEposta">E-Posta Adresi</label>
  </div>
</div>

<div class="form-group">
<div class="form-row">
  <div class="form-label-group col-md-6">
    <input id="inputSifre" name="sifre" type="password" class="form-control" placeholder="Şifre" required>
    <label for="inputSifre">Şifre</label>
  </div>
  
  <div class="form-label-group col-md-6">
    <input id="inputSifre2" name="sifre2" type="password" class="form-control" placeholder="Şifre Tekrar" required>
    <label for="inputSifre2">Şifre Tekrar</label>
  </div>
</div>
</div>

<div class="form-group">
<div class="form-row">
    <div class="form-label-group col-md-4">
	<select id="inputCinsiyet" name="cinsiyet" class="form-control">
	  <option selected disabled value="">Cinsiyet Seçin</option>
	  <option value="1">Erkek</option>
	  <option value="2">Kadın</option>
	</select>                
    </div>
	<div class="form-label-group col-md-4">
	
	
	
		<select id="inputMeslek" name="meslek" class="form-control">
			<option selected>Meslek Seçiniz...</option>
			<?php 
			$sql_meslek = "SELECT * FROM meslekler";
			$query_meslek = mysqli_query($con, $sql_meslek);
			
			while($meslek = mysqli_fetch_assoc($query_meslek)){
				echo "<option value={$meslek['id']}>{$meslek['meslek']}</option>";
			}
			?>
		</select>				
    </div>
    <div class="form-group col-md-4">	
		<input id="inputDogum" name="dogum" type="date" class="form-control" required>                  
    </div>
</div>
</div>

<div class="form-group">
<div class="form-row">
    <div class="form-label-group col-md-4">
	  <select id="inputSigara" name="sigara" class="form-control" required>
	  <option selected disabled value="">Sigara Seçimi</option>
	  <option value="0">Kullanmıyorum</option>
	  <option value="1">Kullanıyorum</option>
	  </select>
      
    </div>
	<div class="form-label-group col-md-4">
	<select id="inputAlkol" name="alkol" class="form-control">
	<option selected disabled value="">Alkol Seçimi</option>
	<option value="0">Kullanmıyorum</option>
	<option value="1">Bazen Kullanıyorum</option>
	<option value="2">Kullanıyorum</option>
	</select>
	</div>
    <div class="form-label-group col-md-4">
	  <select id="inputBeslenme" name="beslenme" class="form-control">
	  <option selected disabled value="">Beslenme Seçimi</option>
	  <option value="0">Vegan yada Vejateryan Değilim</option>
	  <option value="1">Vejateryan</option>
	  <option value="2">Vegan</option>
	  </select>
    </div>
</div>
</div>
  
  <div class="checkbox mb-3" >
    <label>
      <input type="checkbox" value="accept" required="" > Üyelik sözleşmesini okudum, kabul ediyorum
    </label>
  </div>
  <button class="btn btn-primary btn-block" type="submit">Kaydet</button>
</form>
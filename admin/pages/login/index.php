<form class="form-signin" method="POST" action="login.php">
  <div class="text-center mb-4">
    <h1 class="h3 mb-3 font-weight-normal" style="color:#467161;" >Giriş Yap</h1>
  </div>
<div class="form-group">

  <div class="form-label-group">
    <input  id="email" name="email" type="email" class="form-control" placeholder="Email adresi" required="" autofocus="">
    <label for="inputEmail"></label>
  </div>
</div>
  
<div class="form-group">
  <div class="form-label-group">
    <input id="sifre" name="sifre" type="password" class="form-control" placeholder="Şifre" required="">
    <label for="inputSifre"></label>
  </div>
</div>
  
  <div class="checkbox">
    <label>
      <input type="checkbox" value="beni_hatirla">
      Beni Hatırla!
    </label>
  </div>

  <button class="btn btn-primary  btn-block" type="submit">Giriş Yap</button>
</form>

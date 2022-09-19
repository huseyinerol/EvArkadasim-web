<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Yönetici Ekle</h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
	<form class="form-register" method="POST" action="admin_save.php">
      <div class="row">
        <div class="col-md-6">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">YÖNETİCİ EKLE</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
            <div class="card-body">
			  
			  <div class="form-group">
			  <div class="form-row">
			  <div class="form-label-group col-md-6">
				<label for="inputAd">Adı</label>
			  	<input id="inputAd" name="ad" type="text" class="form-control" placeholder="Adı" required>			  	
			  </div>
			  
			  <div class="form-label-group col-md-6">
				<label for="inputSoyad">Soyadı</label>
			  	<input id="inputSoyad" name="soyad" type="text" class="form-control" placeholder="Soyadı" required>
			  </div>
			  </div>
			  </div>
			  <div class="form-group">
			  <div class="form-label-group">
				<label for="inputEmail">E-Mail Adresi</label>
			  	<input id="inputEmail" name="email" type="email" class="form-control" placeholder="E-Mail Adresi" required>			  	
			  </div>
			  </div>
			  
			  <div class="form-group">
			  <div class="form-row">
			  <div class="form-label-group col-md-6">
				<label for="inputSifre">Şifre</label>
			  	<input id="inputSifre" name="sifre" type="password" class="form-control" placeholder="Şifre" required>			  	
			  </div>
			  
			  <div class="form-label-group col-md-6">
				<label for="inputSifre2">Şifre Tekrar</label>
			  	<input id="inputSifre2" name="sifre2" type="password" class="form-control" placeholder="Şifre Tekrar" required>			  	
			  </div>
			  </div>
			  </div>
			  
			  
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        
      </div>
      <div class="row">
        <div class="col-12">
          <a href="anasayfa.php" class="btn btn-secondary">İptal</a>
		  <a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a>
          <input type="submit" value="Admin Ekle" class="btn btn-success">
        </div>
      </div>
	</form>
    </section>
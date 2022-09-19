 <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>İstekler</h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">	
	  
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">İstekler Tablosu</h3>

                <div class="card-tools">
                  <div class="input-group input-group-sm" style="width: 150px;">
                    <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

                    <div class="input-group-append">
                      <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                    </div>
                  </div>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Üye Ad ve Soyad</th>
                      <th>Ev Konumu</th>
                      <th>Tarih</th>
					  <th>Detay</th>
					  <th>Onay Durumu</th>
                    </tr>
                  </thead>
                  <tbody>
				  <?php while($istek = mysqli_fetch_assoc($sorgu)){ ?>
                    <tr>
                      <td><?=$istek["id"]?></td>
                      <td><?=$istek["isim"]?> <?=$istek["soyisim"]?></td>
                      <td><?=$istek["il"]?> <?=$istek["ilce"]?></td>
                      <td><?=$istek["tarih"]?></td>
					  <td><?=$istek["detay"]?></td>
					  <td><?=str_replace([0, 1, 2], ["Bekliyor", "Onaylandı", "Onaylanmadı"], $istek["onay"])?></td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
		
      </div><!-- /.container-fluid -->
    </section>

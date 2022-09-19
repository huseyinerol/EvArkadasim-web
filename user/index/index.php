<form class="form-register" action="arama.php" method="POST">
<div class="card bg-secondary text-white">
  <div class="card-header">
    <h4>Hemen Kalacak Yer Aramaya Başla!</h4>
  </div>
  <div class="card-body">
    <h5 class="card-title">Kalacak yere mi ihtiyacın var? Hemen aramaya başla.</h5>
	<div class="row" style="margin:auto position:relative" >
          <div class="col-md-5 mb-3">
            <label for="country">Şehir</label>
            <select class="form-control custom-select d-block w-100" name="search" required="">
              <option selected disabled value>Seçiniz...</option>
              <option>Ankara</option>
			  <option>İstanbul</option>
			  <option>İzmir</option>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label for="ara">Ara</label>
			<button class="btn btn-primary" type="submit">HEMEN ARA</button>
          </div>
        </div>
    		 

  </div>
</div> 
</form>
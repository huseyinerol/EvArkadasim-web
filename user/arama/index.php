<?php
if(isset($_POST['search'])){
    $searcq = $_POST['search'];
    $output = '';
    
    $query = mysqli_query($con,"SELECT * FROM `evler`
	INNER JOIN uyeler ON evler.u_id=uyeler.id
    WHERE il LIKE '%$searcq%'");
    $count = mysqli_num_rows($query);
}
 

 if($count != 0 ){
    $i = 1;
	echo '<div class="card-deck">';
		while($sonuc=mysqli_fetch_assoc($query)){
		
		echo '
		<div class="card col mb-4" style="width: 18rem;">
			<div class="card-body">
				<h5 class="card-title">'.$sonuc["il"].' '.$sonuc["ilce"].'</h5>
				<h6 class="card-subtitle mb-2 text-muted">Ev Sahibi: '.$sonuc["isim"].' '.$sonuc["soyisim"].'</h6>
				<p class="card-text">Kira:'.$sonuc["kira"].'₺</p>
				<p class="card-text">Depozito Miktarı: '.$sonuc["depozito"].'₺</p>';
				
			if($sonuc["a_cinsiyet"]==1)
				echo '<p class="card-text">Aranılan Cinsiyet: Erkek </p>';
			else if($sonuc["a_cinsiyet"]==2)
				echo '<p class="card-text">Aranılan Cinsiyet: Kadın </p>';
			
			if($sonuc["k_cinsiyet"]==1)
				echo '<p class="card-text">Evde Kalanların Cinsiyeti: Erkek </p>';
			else if($sonuc["k_cinsiyet"]==2)
				echo '<p class="card-text">Evde Kalanların Cinsiyeti: Kadın </p>';
				
		echo' <a href="ilan_detay.php?id='.$sonuc['id'].'" class="card-link">İlan Detayı</a>
			</div>
		</div>
		';
		if($i%2 == 0) echo '</div><div class="card-deck">';
		$i++;
	}
    }

    if($count==0) {
        $output = 'Sonuç bulunamadı';
        echo  '<div class="alert alert-danger" role="alert">
        '.$output.'</div>';
    }
  	
    ?>

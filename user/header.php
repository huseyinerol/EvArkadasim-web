<!doctype html>
<html lang="tr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="/docs/4.0/assets/img/favicons/favicon.ico">

    <title>Ev Arkadaşım</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/4.0/examples/cover/">

    <!-- Bootstrap core CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
    <!-- Custom styles for this template -->
    <link href="css/cover.css" rel="stylesheet">
	<link href="css/sb-admin.css" rel="stylesheet">
  </head>

  <body class="text-center">

    <div class="cover-container d-flex h-100 p-3 mx-auto flex-column">
      <header class="masthead mb-auto">
        <div class="inner">
          <h3 class="masthead-brand">Ev Arkadaşım</h3>
          <nav class="nav nav-masthead justify-content-center">
            <a class="nav-link" href="index.php">Ana Sayfa</a>
            <a class="nav-link" href="ilanlar.php">İlanlar </a>
			<?php
            error_reporting(0);
            session_start();
            if(isset($_SESSION['giris'])){
                echo '
                
                <div class="btn-group">
                      <a class="btn nav-link dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">  
                       &nbsp;&nbsp;&nbsp;'.$_SESSION['eposta'].'
                      </a>
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
						<a class="dropdown-item" href="istekler.php">İstekler</a>
						<a class="dropdown-item" href="kayit.php">Ev Kaydı Oluştur</a>
                        <a class="dropdown-item" href="user/session/session_stop.php">Oturum Kapat</a>
                      </div>
                    </div>
                ';
            }
            else{				
                echo  '<a href="login.php" class="btn nav-link"  >Oturum Aç</a>';
            }
			?>
          </nav>
        </div>
      </header>
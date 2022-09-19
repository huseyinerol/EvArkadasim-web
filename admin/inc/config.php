<?php
session_start();
$mysql_address 	= "localhost";
$mysql_username = "root";
$mysql_password	= "";
$mysql_database	= "evarkadasim";


$site_adres		= "http://localhost/EvArkadasim";
$site_baslik	= "Ev Arkadaşım";



$page = @$_GET["p"];

$sayfalama = []; // default boş

<?php

$con = mysqli_connect($mysql_address,$mysql_username,$mysql_password,$mysql_database);

if(mysqli_connect_errno()){
	die("Failed to connect to Mysql".mysqli_connect_error);
}

mysqli_set_charset($con,"utf8");
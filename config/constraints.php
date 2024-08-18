<?php 
   //strting the session
    session_start();
//create constant to store non repleating values
define('SITEURL','');
define('LOCALHOST','localhost');
define('DB_USERNAME','root');
define('DB_PASSWORD','');
define('DB_NAME','food-order');



$conn=mysqli_connect(LOCALHOST,DB_USERNAME,DB_PASSWORD) or die(mysqli_error());
$db_select=mysqli_select_db($conn,'food-order') or die(mysqli_error());


?>
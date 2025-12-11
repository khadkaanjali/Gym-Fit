<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'fitlife_gym';
$conn = mysqli_connect($host,$user,$pass,$db);
if(!$conn){
    die('DB Connection Error: '.mysqli_connect_error());}
define('BASE_URL','/fitlife-gym/');
?>
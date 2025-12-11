<?php
require_once 'inc.php';
function isLoggedIn(){
return isset($_SESSION['user_id']);
}
function requireLogin(){
if(!isLoggedIn()){
header('Location: login.php'); exit;
}
}
function flash($key='message',$val=null){
if($val===null){
if(isset($_SESSION[$key])){ $m = $_SESSION[$key]; unset($_SESSION[$key]); return $m; }
return null;
}
$_SESSION[$key] = $val;
}
function esc($s){ global $conn; return htmlspecialchars($s,ENT_QUOTES); }
?>
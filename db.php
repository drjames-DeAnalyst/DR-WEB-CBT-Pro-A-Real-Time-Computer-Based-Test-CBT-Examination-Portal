<?php
$mysqli = new mysqli("localhost","root","","drweb_cbt_pro");
if($mysqli->connect_error){
    die("Database Connection Failed");
}
session_start();
?>
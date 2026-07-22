<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "firstcrud";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Connection fail".mysqli_connect_error());
}

?>
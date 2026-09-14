<?php
$host = "localhost";
$user = "root";
$pw = "";
$db = "db_penjualan_handphone";

$conn = mysqli_connect($host,$user,$pw,$db);

if(!$conn){
    die("koneksi error : ".mysqli_connect_error());
}
?>
<?php
include "koneksi.php";
$id = $_GET['id'];
$sql = "DELETE FROM crud WHERE id='$id'";
$query = mysqli_query($conn, $sql);
if($query){
    header("Location:index.php");
}else{
    echo "Data gagal dihapus!";
}
?>
<?php
include "koneksi.php";
$nama = $_POST['nama'];
$jk = $_POST['jk'];
$alamat = $_POST['alamat'];
$nohp = $_POST['nohp'];
$tgllahir = $_POST['tgllahir'];
$sql = "INSERT INTO crud(nama,jk,alamat,nohp,tgllahir)
        VALUES('$nama','$jk','$alamat','$nohp','$tgllahir')";
$query = mysqli_query($conn,$sql);
if($query){
    header("Location:index.php");
}else{
    echo "Data gagal disimpan!";
}
?>
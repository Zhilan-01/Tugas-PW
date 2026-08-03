<?php
include "koneksi.php";
$id = $_POST['id'];
$nama = $_POST['nama'];
$jk = $_POST['jk'];
$alamat = $_POST['alamat'];
$nohp = $_POST['nohp'];
$tgllahir = $_POST['tgllahir'];
$sql = "UPDATE crud SET
        nama='$nama',
        jk='$jk',
        alamat='$alamat',
        nohp='$nohp',
        tgllahir='$tgllahir'
        WHERE id='$id'";
$query = mysqli_query($conn, $sql);

if($query){
    header("Location:index.php");
}else{
    echo "Data gagal diupdate!";
}

?>
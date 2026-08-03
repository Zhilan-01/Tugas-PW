<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM crud WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}
body{
    background:#f4f4f4;
}
.container{
    width:800px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}
h2{
    text-align:center;
    margin-bottom:20px;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
table, th, td{
    border:1px solid #ccc;
}
th{
    background:#007bff;
    color:white;
}
th,td{
    padding:10px;
    text-align:center;
}
input[type=text],
input[type=date]{
    width:100%;
    padding:8px;
    margin:5px 0 12px;
    border:1px solid #ccc;
    border-radius:5px;
}
input[type=radio]{
    margin-left:10px;
}
button{
    background:#007bff;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:5px;
    cursor:pointer;
}
button:hover{
    background:#0056b3;
}
a{
    text-decoration:none;
    padding:6px 12px;
    border-radius:5px;
    color:white;
}
.edit{
    background:green;
}
.hapus{
    background:red;
}
</style>
</head>
<body>
<h2>EDIT DATA</h2>
<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?php echo $d['id']; ?>">
<table>
<tr>
    <td>Nama</td>
    <td>
        <input type="text" name="nama" value="<?php echo $d['nama']; ?>">
    </td>
</tr>
<tr>
    <td>Jenis Kelamin</td>
    <td>

        <input type="radio" name="jk" value="Laki-laki"
        <?php if($d['jk']=="Laki-laki") echo "checked"; ?>>
        Laki-laki
        <input type="radio" name="jk" value="Perempuan"
        <?php if($d['jk']=="Perempuan") echo "checked"; ?>>
        Perempuan

    </td>
</tr>
<tr>
    <td>Alamat</td>
    <td>
        <input type="text" name="alamat" value="<?php echo $d['alamat']; ?>">
    </td>
</tr>
<tr>
    <td>No HP</td>
    <td>
        <input type="text" name="nohp" value="<?php echo $d['nohp']; ?>">
    </td>
</tr>
<tr>
    <td>Tanggal Lahir</td>
    <td>
        <input type="date" name="tgllahir" value="<?php echo $d['tgllahir']; ?>">
    </td>
</tr>
<tr>
    <td></td>
    <td>
        <button type="submit" value="Update">Update</button>
    </td>
</tr>
</table>
</form>
</body>
</html>
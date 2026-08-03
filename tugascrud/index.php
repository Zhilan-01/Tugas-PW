<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD</title>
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
    color:black;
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
    <h2 align="center">INPUT DATA</h2>
    <form action="simpan.php" method="POST">
        
    <table>
        <tr>
            <td>Nama</td>
            <td>
            <input type="text" name="nama">
        </td>
    </tr>
<tr>
    <td>Jenis Kelamin</td>
    <td>
        <input type="radio" name="jk" value="Laki-laki">Laki-laki
        <input type="radio" name="jk" value="Perempuan">Perempuan
    </td>
</tr>
<tr>
    <td>Alamat</td>
    <td>
        <input type="text" name="alamat">
    </td>
</tr>
<tr>
    <td>No HP</td>
    <td>
        <input type="text" name="nohp">
    </td>
</tr>
<tr>
    <td>Tanggal Lahir</td>
    <td>
        <input type="date" name="tgllahir">
    </td>
</tr>
<tr>
    <td>
        <button type="submit" value="Simpan">Simpan</button>
    </td>
</tr>
</table>
</form>
<hr>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>JK</th>
    <th>Alamat</th>
    <th>No HP</th>
    <th>Tanggal Lahir</th>
    <th>Aksi</th>
</tr>
<?php
$data = mysqli_query($conn,"SELECT * FROM crud");
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?php echo $d['id']; ?></td>
    <td><?php echo $d['nama']; ?></td>
    <td><?php echo $d['jk']; ?></td>
    <td><?php echo $d['alamat']; ?></td>
    <td><?php echo $d['nohp']; ?></td>
    <td><?php echo $d['tgllahir']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $d['id']; ?>">Hapus</a>
    </td>
</tr>
<?php
}
?>
</table>
</body>
</html>
<?php
session_start();
if(!isset($_SESSION['login'])){
    header("location:login.php");
    exit;
}
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama_pelanggan = $_POST['nama_pelanggan'];
    $no_hp = $_POST['no_hp'];

    mysqli_query(
        $conn,
        "INSERT INTO pelanggan
        (nama_pelanggan, no_hp)
        VALUES
        ('$nama_pelanggan','$no_hp')"
    );

    header("location:pelanggan.php");
    exit;
}


if(isset($_POST['update'])){

    $id_pelanggan = $_POST['id_pelanggan'];
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $no_hp = $_POST['no_hp'];

    mysqli_query(
        $conn,
        "UPDATE pelanggan SET
        nama_pelanggan='$nama_pelanggan',
        no_hp='$no_hp'
        WHERE id_pelanggan='$id_pelanggan'"
    );

    header("location:pelanggan.php");
    exit;
}


if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query(
        $conn,
        "DELETE FROM pelanggan
        WHERE id_pelanggan='$id'"
    );

    header("location:pelanggan.php");
    exit;
}


$edit = false;

if(isset($_GET['edit'])){

    $id = $_GET['edit'];

    $query_edit = mysqli_query(
        $conn,
        "SELECT * FROM pelanggan
        WHERE id_pelanggan='$id'"
    );

    $data_edit = mysqli_fetch_assoc($query_edit);

    $edit = true;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data Pelanggan</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f4f4;
    color:black;
}

.sidebar{
    width:230px;
    height:100vh;
    background:#1b4332;
    position:fixed;
    left:0;
    top:0;
    color:white;
    padding:25px 15px;
}

.sidebar h2{
    text-align:center;
}

.sidebar p{
    text-align:center;
    font-size:13px;
    margin:8px;
}

.sidebar hr{
    margin:20px 0;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    margin:5px 0;
    border-radius:4px;
}

.sidebar a:hover{
    background:#000;
}

.content{
    margin-left:230px;
    padding:30px;
}

.header{
    background:white;
    padding:20px;
    border:1px solid #cfcfcf;
    margin-bottom:25px;
    border-radius:4px;
}

.header h2{
    color:#1b4332;
    margin-bottom:8px;
}

.box{
    background:white;
    border:1px solid #cfcfcf;
    padding:25px;
    border-radius:4px;
    margin-bottom:25px;
}

.box h3{
    color:#1b4332;
    margin-bottom:20px;
}

form{
    max-width:600px;
}

label{
    font-weight:bold;
}

input{
    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:15px;
    border:1px solid #999;
    border-radius:4px;
}

input:focus{
    outline:none;
    border-color:#1b4332;
}

button{
    background:#1b4332;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:4px;
    cursor:pointer;
}

button:hover{
    background:black;
}

.batal{
    background:black;
    color:white;
    text-decoration:none;
    padding:10px 20px;
    border-radius:4px;
    margin-left:5px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table,
th,
td{
    border:1px solid #cfcfcf;
}

th{
    background:#1b4332;
    color:white;
}

th,
td{
    padding:12px;
    text-align:center;
}

.edit{
    background:#1b4332;
    color:white;
    padding:7px 12px;
    text-decoration:none;
    border-radius:4px;
}

.hapus{
    background:black;
    color:white;
    padding:7px 12px;
    text-decoration:none;
    border-radius:4px;
    margin-left:5px;
}

</style>

</head>

<body>

<?php include "sidebar.php"; ?>


<div class="content">

    <div class="header">

        <h2>Data Pelanggan</h2>

        <p>Kelola data pelanggan.</p>

    </div>


    <div class="box">

        <h3>
            <?php echo $edit ? "Edit Pelanggan" : "Tambah Pelanggan"; ?>
        </h3>


        <form method="POST">

            <?php if($edit){ ?>

                <input
                    type="hidden"
                    name="id_pelanggan"
                    value="<?php echo $data_edit['id_pelanggan']; ?>"
                >

            <?php } ?>


            <label>Nama Pelanggan</label>

            <input
                type="text"
                name="nama_pelanggan"
                placeholder="Masukkan nama pelanggan"
                value="<?php echo $edit ? $data_edit['nama_pelanggan'] : ''; ?>"
                required
            >


            <label>Nomor HP</label>

            <input
                type="text"
                name="no_hp"
                placeholder="Contoh: 081234567890"
                value="<?php echo $edit ? $data_edit['no_hp'] : ''; ?>"
                required
            >


            <?php if($edit){ ?>

                <button type="submit" name="update">
                    Update
                </button>

                <a href="pelanggan.php" class="batal">
                    Batal
                </a>

            <?php }else{ ?>

                <button type="submit" name="simpan">
                    Simpan
                </button>

            <?php } ?>

        </form>

    </div>


    <div class="box">

        <h3>Daftar Pelanggan</h3>


        <table>

            <tr>

                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Nomor HP</th>
                <th>Aksi</th>

            </tr>


            <?php

            $data = mysqli_query(
                $conn,
                "SELECT * FROM pelanggan
                ORDER BY id_pelanggan DESC"
            );

            $no = 1;

            while($d = mysqli_fetch_assoc($data)){

            ?>

            <tr>

                <td>
                    <?php echo $no++; ?>
                </td>


                <td>
                    <?php echo $d['nama_pelanggan']; ?>
                </td>


                <td>
                    <?php echo $d['no_hp']; ?>
                </td>


                <td>

                    <a
                        href="pelanggan.php?edit=<?php echo $d['id_pelanggan']; ?>"
                        class="edit"
                    >
                        Edit
                    </a>


                    <a
                        href="pelanggan.php?hapus=<?php echo $d['id_pelanggan']; ?>"
                        class="hapus"
                        onclick="return confirm('Yakin ingin menghapus pelanggan ini?')"
                    >
                        Hapus
                    </a>

                </td>

            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>
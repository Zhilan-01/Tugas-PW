<?php
session_start();
if(!isset($_SESSION['login'])){
    header("location:login.php");
    exit;
}
include "koneksi.php";

if(isset($_POST['simpan'])){

    $id_merek = $_POST['id_merek'];
    $nama_handphone = $_POST['nama_handphone'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query(
        $conn,
        "INSERT INTO handphone
        (id_merek, nama_handphone, harga, stok)
        VALUES
        ('$id_merek','$nama_handphone','$harga','$stok')"
    );

    header("location:handphone.php");
    exit;
}


if(isset($_POST['update'])){

    $id_handphone = $_POST['id_handphone'];
    $id_merek = $_POST['id_merek'];
    $nama_handphone = $_POST['nama_handphone'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query(
        $conn,
        "UPDATE handphone SET
        id_merek='$id_merek',
        nama_handphone='$nama_handphone',
        harga='$harga',
        stok='$stok'
        WHERE id_handphone='$id_handphone'"
    );

    header("location:handphone.php");
    exit;
}


if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query(
        $conn,
        "DELETE FROM handphone WHERE id_handphone='$id'"
    );

    header("location:handphone.php");
    exit;
}


$edit = false;

if(isset($_GET['edit'])){

    $id = $_GET['edit'];

    $query_edit = mysqli_query(
        $conn,
        "SELECT * FROM handphone WHERE id_handphone='$id'"
    );

    $data_edit = mysqli_fetch_assoc($query_edit);

    $edit = true;
}


$merek = mysqli_query(
    $conn,
    "SELECT * FROM merek ORDER BY nama_merek ASC"
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data Handphone</title>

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

input,
select{
    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:15px;
    border:1px solid #999;
    border-radius:4px;
}

input:focus,
select:focus{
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

        <h2>Data Handphone</h2>

        <p>Kelola data handphone yang tersedia.</p>

    </div>


    <div class="box">

        <h3>
            <?php echo $edit ? "Edit Handphone" : "Tambah Handphone"; ?>
        </h3>


        <form method="POST">


            <?php if($edit){ ?>

                <input
                    type="hidden"
                    name="id_handphone"
                    value="<?php echo $data_edit['id_handphone']; ?>"
                >

            <?php } ?>


            <label>Merek Handphone</label>

            <select name="id_merek" required>

                <option value="">
                    -- Pilih Merek --
                </option>

                <?php while($m = mysqli_fetch_assoc($merek)){ ?>

                    <option
                        value="<?php echo $m['id_merek']; ?>"

                        <?php

                        if(
                            $edit &&
                            $data_edit['id_merek'] == $m['id_merek']
                        ){
                            echo "selected";
                        }

                        ?>

                    >

                        <?php echo $m['nama_merek']; ?>

                    </option>

                <?php } ?>

            </select>


            <label>Nama Handphone</label>

            <input
                type="text"
                name="nama_handphone"
                placeholder="Contoh: Samsung Galaxy A54"
                value="<?php echo $edit ? $data_edit['nama_handphone'] : ''; ?>"
                required
            >


            <label>Harga</label>

            <input
                type="number"
                name="harga"
                placeholder="Contoh: 8500000"
                value="<?php echo $edit ? $data_edit['harga'] : ''; ?>"
                required
            >


            <label>Stok</label>

            <input
                type="number"
                name="stok"
                placeholder="Contoh: 10"
                value="<?php echo $edit ? $data_edit['stok'] : ''; ?>"
                required
            >


            <?php if($edit){ ?>

                <button type="submit" name="update">
                    Update
                </button>

                <a href="handphone.php" class="batal">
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

        <h3>Daftar Handphone</h3>


        <table>

            <tr>

                <th>No</th>
                <th>Merek</th>
                <th>Nama Handphone</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>

            </tr>


            <?php

            $data = mysqli_query(
                $conn,
                "SELECT handphone.*, merek.nama_merek
                FROM handphone
                JOIN merek
                ON handphone.id_merek = merek.id_merek
                ORDER BY handphone.id_handphone DESC"
            );

            $no = 1;

            while($d = mysqli_fetch_assoc($data)){

            ?>

            <tr>

                <td>
                    <?php echo $no++; ?>
                </td>


                <td>
                    <?php echo $d['nama_merek']; ?>
                </td>


                <td>
                    <?php echo $d['nama_handphone']; ?>
                </td>


                <td>
                    Rp <?php echo number_format($d['harga'],0,',','.'); ?>
                </td>


                <td>
                    <?php echo $d['stok']; ?>
                </td>


                <td>

                    <a
                        href="handphone.php?edit=<?php echo $d['id_handphone']; ?>"
                        class="edit"
                    >
                        Edit
                    </a>


                    <a
                        href="handphone.php?hapus=<?php echo $d['id_handphone']; ?>"
                        class="hapus"
                        onclick="return confirm('Yakin ingin menghapus handphone ini?')"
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
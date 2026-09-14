<?php
session_start();
if(!isset($_SESSION['login'])){
    header("location:login.php");
    exit;
}
include "koneksi.php";

if(isset($_POST['simpan'])){

    $id_pelanggan = $_POST['id_pelanggan'];
    $id_handphone = $_POST['id_handphone'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];

    $query_handphone = mysqli_query(
        $conn,
        "SELECT * FROM handphone WHERE id_handphone='$id_handphone'"
    );

    $handphone = mysqli_fetch_assoc($query_handphone);

    $harga = $handphone['harga'];
    $stok = $handphone['stok'];

    $total = $harga * $jumlah;


    if($jumlah > $stok){

        echo "<script>
            alert('Stok handphone tidak mencukupi!');
            window.location='transaksi.php';
        </script>";

    }else{

        mysqli_query(
            $conn,
            "INSERT INTO transaksi
            (id_pelanggan, id_handphone, tanggal, jumlah, total, status)
            VALUES
            ('$id_pelanggan','$id_handphone','$tanggal','$jumlah','$total','Pending')"
        );

        header("location:transaksi.php");
        exit;

    }

}


$pelanggan = mysqli_query(
    $conn,
    "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC"
);


$handphone = mysqli_query(
    $conn,
    "SELECT * FROM handphone WHERE stok > 0 ORDER BY nama_handphone ASC"
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Transaksi Penjualan</title>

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
    background:black;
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

.status-pending{
    background:#eee;
    padding:6px 10px;
    border-radius:4px;
    font-size:13px;
}

</style>

</head>

<body>

<?php include "sidebar.php"; ?>


<div class="content">


    <div class="header">

        <h2>Transaksi Penjualan</h2>

        <p>Masukkan transaksi penjualan handphone.</p>

    </div>


    <div class="box">

        <h3>Tambah Transaksi</h3>


        <form method="POST">


            <label>Pelanggan</label>

            <select name="id_pelanggan" required>

                <option value="">
                    -- Pilih Pelanggan --
                </option>

                <?php while($p = mysqli_fetch_assoc($pelanggan)){ ?>

                    <option value="<?php echo $p['id_pelanggan']; ?>">

                        <?php echo $p['nama_pelanggan']; ?>

                    </option>

                <?php } ?>

            </select>



            <label>Handphone</label>

            <select name="id_handphone" required>

                <option value="">
                    -- Pilih Handphone --
                </option>

                <?php while($l = mysqli_fetch_assoc($handphone)){ ?>

                    <option value="<?php echo $l['id_handphone']; ?>">

                        <?php echo $l['nama_handphone']; ?>
                        -
                        Rp <?php echo number_format($l['harga'],0,',','.'); ?>

                        (Stok: <?php echo $l['stok']; ?>)

                    </option>

                <?php } ?>

            </select>



            <label>Tanggal Transaksi</label>

            <input
                type="date"
                name="tanggal"
                value="<?php echo date('Y-m-d'); ?>"
                required
            >



            <label>Jumlah Pembelian</label>

            <input
                type="number"
                name="jumlah"
                min="1"
                placeholder="Masukkan jumlah handphone"
                required
            >



            <button type="submit" name="simpan">

                Simpan Transaksi

            </button>


        </form>

    </div>



    <div class="box">

        <h3>Daftar Transaksi Pending</h3>


        <table>

            <tr>

                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Handphone</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Status</th>

            </tr>


            <?php

            $data = mysqli_query(
                $conn,
                "SELECT transaksi.*,
                pelanggan.nama_pelanggan,
                handphone.nama_handphone

                FROM transaksi

                JOIN pelanggan
                ON transaksi.id_pelanggan = pelanggan.id_pelanggan

                JOIN handphone
                ON transaksi.id_handphone = handphone.id_handphone

                WHERE transaksi.status='Pending'

                ORDER BY transaksi.id_transaksi DESC"
            );


            $no = 1;

            while($d = mysqli_fetch_assoc($data)){

            ?>

            <tr>

                <td>
                    <?php echo $no++; ?>
                </td>


                <td>
                    <?php echo $d['tanggal']; ?>
                </td>


                <td>
                    <?php echo $d['nama_pelanggan']; ?>
                </td>


                <td>
                    <?php echo $d['nama_handphone']; ?>
                </td>


                <td>
                    <?php echo $d['jumlah']; ?>
                </td>


                <td>
                    Rp <?php echo number_format($d['total'],0,',','.'); ?>
                </td>


                <td>

                    <span class="status-pending">

                        <?php echo $d['status']; ?>

                    </span>

                </td>

            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>
<?php
session_start();
if(!isset($_SESSION['login'])){
    header("location:login.php");
    exit;
}
include "koneksi.php";

if(isset($_GET['selesai'])){

    $id_transaksi = $_GET['selesai'];


    $query = mysqli_query(
        $conn,
        "SELECT * FROM transaksi
        WHERE id_transaksi='$id_transaksi'
        AND status='Pending'"
    );


    $transaksi = mysqli_fetch_assoc($query);


    if($transaksi){

        $id_handphone = $transaksi['id_handphone'];
        $jumlah = $transaksi['jumlah'];


        $data_handphone = mysqli_query(
            $conn,
            "SELECT * FROM handphone
            WHERE id_handphone='$id_handphone'"
        );


        $handphone = mysqli_fetch_assoc($data_handphone);


        if($handphone['stok'] >= $jumlah){

            mysqli_query(
                $conn,
                "UPDATE handphone
                SET stok = stok - '$jumlah'
                WHERE id_handphone='$id_handphone'"
            );


            mysqli_query(
                $conn,
                "UPDATE transaksi
                SET status='Selesai'
                WHERE id_transaksi='$id_transaksi'"
            );


            header("location:penyelesaian.php");
            exit;

        }else{

            echo "<script>

                alert('Stok handphone tidak mencukupi!');

                window.location='penyelesaian.php';

            </script>";

        }

    }

}


?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Penyelesaian Transaksi</title>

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
}

.box h3{
    color:#1b4332;
    margin-bottom:20px;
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

.selesai{
    background:#1b4332;
    color:white;
    text-decoration:none;
    padding:8px 12px;
    border-radius:4px;
}

.selesai:hover{
    background:black;
}

.kosong{
    text-align:center;
    padding:20px;
}

</style>

</head>

<body>


<?php include "sidebar.php"; ?>


<div class="content">


    <div class="header">

        <h2>Penyelesaian Transaksi</h2>

        <p>Selesaikan transaksi yang masih berstatus Pending.</p>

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
                <th>Aksi</th>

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

            $jumlah_data = mysqli_num_rows($data);


            if($jumlah_data > 0){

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

                    <a
                        href="penyelesaian.php?selesai=<?php echo $d['id_transaksi']; ?>"
                        class="selesai"
                        onclick="return confirm('Yakin ingin menyelesaikan transaksi ini?')"
                    >

                        Selesaikan

                    </a>

                </td>


            </tr>


            <?php

                }

            }else{

            ?>


            <tr>

                <td
                    colspan="7"
                    class="kosong"
                >

                    Tidak ada transaksi Pending.

                </td>

            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>

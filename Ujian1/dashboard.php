<?php

session_start();

if(!isset($_SESSION['login'])){
    header("location:login.php");
}

include "koneksi.php";

$handphone = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM handphone")
);

$merek = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM merek")
);

$pelanggan = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM pelanggan")
);

$transaksi = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM transaksi")
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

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

.sidebar{
    width:230px;
    height:100vh;
    background:#1b4332;
    position:fixed;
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
}

.header h2{
    color:#1b4332;
}

.cards{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.card{
    width:220px;
    background:white;
    border:1px solid #cfcfcf;
    padding:25px;
}

.card h3{
    margin-bottom:15px;
}

.card h2{
    color:#1b4332;
}

</style>

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="header">

        <h2>Dashboard</h2>

        <p>Selamat datang di Sistem Penjualan Handphone</p>

    </div>

    <div class="cards">

        <div class="card">

            <h3>Total Handphone</h3>

            <h2>
                <?php echo $handphone; ?>
            </h2>

        </div>


        <div class="card">

            <h3>Total Merek</h3>

            <h2>
                <?php echo $merek; ?>
            </h2>

        </div>


        <div class="card">

            <h3>Total Pelanggan</h3>

            <h2>
                <?php echo $pelanggan; ?>
            </h2>

        </div>


        <div class="card">

            <h3>Total Transaksi</h3>

            <h2>
                <?php echo $transaksi; ?>
            </h2>

        </div>

    </div>

</div>

</body>

</html>
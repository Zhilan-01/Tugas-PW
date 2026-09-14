<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background-image:url(background.jpg);
    background-size:cover;
    background-position:center;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{
    width:450px;
    padding:30px;
    border:1px solid #cfcfcf;
    background:#fff;
    border-radius:4px;
    text-align:center;
}

.login-box h2{
    margin-bottom:10px;
    color:#1b4332;
}

.login-box p{
    margin-bottom:20px;
}

.login-box input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #999;
    border-radius:4px;
}

.login-box input:focus{
    outline:none;
    border-color:#1b4332;
}

.login-box button{
    width:100%;
    background:#1b4332;
    color:white;
    border:none;
    padding:10px;
    margin-top:10px;
    border-radius:4px;
    cursor:pointer;
}

.login-box button:hover{
    background:black;
}

.error{
    background:#f8d7da;
    padding:10px;
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="login-box">

    <h2>HANDPHONE STORE</h2>

    <p>Sistem Penjualan Handphone</p>

    <?php

    if(isset($_GET['pesan'])){
        echo "<div class='error'>Username atau Password Salah!</div>";
    }

    ?>

    <form action="proses_login.php" method="POST">

        <input
            type="text"
            name="username"
            placeholder="Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>

</html>
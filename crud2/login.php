<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
    <style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:Arial, Helvetica, sans-serif;
    }
    body{
        background-image:url(background.jpg);
        color:black;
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
        margin-bottom:20px;
        color:#1b4332;
    }
    .login-box input[type=text],
    .login-box input[type=password]{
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
        padding:10px 20px;
        margin-top:10px;
        border-radius:4px;
        cursor:pointer;
    }
    .login-box button:hover{
        background:#000;
    }
    .login-box a{
        text-decoration:none;
        color:#1b4332;
        font-weight:bold;
    }
    .login-box a:hover{
        color:#000;
    }
</style>
<div class="login-box">
    <h2>LOGIN</h2>
    <form action="proses_login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
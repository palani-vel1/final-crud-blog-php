<?php
session_start();

if(isset($_SESSION['user'])){
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD Blog App</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
}

.container{
    width:400px;
    padding:40px;
    border-radius:20px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
    text-align:center;
}

h1{
    margin-bottom:20px;
}

p{
    margin-bottom:30px;
    color:#ddd;
}

.btn{
    display:block;
    width:100%;
    padding:14px;
    margin:15px 0;
    text-decoration:none;
    color:white;
    border-radius:10px;
    font-size:18px;
}

.register{
    background:#00c6ff;
}

.login{
    background:#7f5af0;
}

.footer{
    margin-top:20px;
    opacity:0.7;
}

</style>
</head>

<body>

<div class="container">

<h1>  BLOG APP</h1>

<p>
Secure PHP & MySQL CRUD Application
</p>

<a href="register.php" class="btn register">
Create Account
</a>

<a href="login.php" class="btn login">
Login
</a>

<div class="footer">
Developed by  Palani Vel 
</div>

</div>

</body>
</html>
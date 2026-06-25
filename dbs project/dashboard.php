<?php
session_start();


if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit();
}

$name = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>

body{
    margin:0;
    font-family:Arial;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#154d97,#8ab6df);
    color:white;
}

.box{
    text-align:center;
    padding:40px;
    border-radius:15px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(10px);
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
}

h1{
    font-size:40px;
}

.logout{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:red;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

</style>

</head>
<body>

<div class="box">

    <h1> Welcome <?php echo $name; ?></h1>

    <p>You have successfully logged in</p>

    <a class="logout" href="index.php">Logout</a>

</div>

</body>
</html>
<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "fakebook";
$conn = mysqli_connect($host,$user,$pass);
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
mysqli_query($conn,$sql);
mysqli_select_db($conn,$dbname);

$table = "CREATE TABLE IF NOT EXISTS users(

id INT AUTO_INCREMENT PRIMARY KEY,

fullname VARCHAR(100),

email VARCHAR(100),

password VARCHAR(100)

)";

mysqli_query($conn,$table);

?>
<?php

include "db.php";

$id = $_GET['id'];

$select = "SELECT * FROM users WHERE id='$id'";

$result = mysqli_query($conn,$select);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE users
            SET fullname='$name',
            email='$email'
            WHERE id='$id'";

    mysqli_query($conn,$sql);

    header("Location: admin.php");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Update User</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    background:linear-gradient(135deg,#154d97,#8ab6df);

    padding:20px;
}

/* UPDATE BOX */

.box{
    width:420px;

    padding:40px 35px;

    border-radius:24px;

    background:rgba(255,255,255,0.15);

    backdrop-filter:blur(12px);

    box-shadow:
    0 8px 32px rgba(0,0,0,0.25);

    border:1px solid rgba(255,255,255,0.2);
}

/* HEADING */

.box h2{
    text-align:center;

    color:white;

    margin-bottom:25px;

    font-size:32px;

    letter-spacing:1px;
}

/* INPUTS */

input{
    width:100%;

    padding:15px;

    margin-top:14px;

    border:none;
    outline:none;

    border-radius:14px;

    background:rgba(255,255,255,0.2);

    color:white;

    font-size:15px;

    transition:0.3s;
}

input::placeholder{
    color:#eaeaea;
}

input:focus{
    background:rgba(255,255,255,0.3);

    transform:scale(1.02);
}

/* BUTTON */

button{
    width:100%;

    padding:15px;

    margin-top:18px;

    border:none;

    border-radius:14px;

    background:white;

    color:#1877f2;

    font-size:17px;

    font-weight:bold;

    cursor:pointer;

    transition:0.3s;
}

button:hover{
    background:#d4e5ff;

    box-shadow:0 5px 15px rgba(0,0,0,0.2);

    transform:translateY(-2px);
}

</style>

</head>
<body>

<div class="box">

<h2>Update User</h2>

<form method="post">

<input type="text"
name="name" placeholder="Full Name"
value="<?php echo $row['fullname']; ?>">

<input type="email"
name="email" placeholder="Email"
value="<?php echo $row['email']; ?>">

<button type="submit"
name="update">

Update

</button>

</form>

</div>

</body>
</html>
<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

     $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE email='$email' 
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['username'] = $row['fullname'];

        header("Location:dashboard.php");
        exit();

    }
    else{

        echo "<script>
        alert('Invalid Email or Password');
        window.location.href='index.php';
        </script>";
        exit();

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FakeBook</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="left">
<h1>FakeBook</h1>
<p>Connect with friends and the world around you.</p>
</div>

<div class="right">

<div class="login-box">

<form method="POST">

<input type="email"
       name="email"
       placeholder="Email address"
       required>

<input type="password"
       name="password"
       placeholder="Password"
       required>

<button type="submit"
        name="login"
        class="login-btn">

Log In

</button>

<a href="#" class="forgot">
Forgot password?
</a>

<hr>

<a href="signup.php" style="text-decoration:none;">

<button type="button" class="create-btn">
Create New Account
</button>

</a>

</form>

<!-- <p style="color:white;text-align:center;margin-top:10px;">
<?php echo $message; ?>
</p> -->

</div>
</div>

</div>

</body>
</html>
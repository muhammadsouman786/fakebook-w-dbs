<?php
include "db.php";

if(isset($_POST['signup'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = "SELECT * FROM users
              WHERE fullname='$name'
              OR email='$email'";

    $result = mysqli_query($conn,$check);

    if(mysqli_num_rows($result) > 0){

        echo "
        <script>
            alert('This username or email is already taken');
        </script>
        ";

    }else{

        $sql = "INSERT INTO users(fullname,email,password)
                VALUES('$name','$email','$password')";

        mysqli_query($conn,$sql);

        echo "
        <script>
            alert('Account Created Successfully');
            window.location.href='index.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup</title>
<link rel="stylesheet" href="signup.css">
</head>
<body>

<form method="POST" class="signup-form">

<h2>Create Account</h2>

<input type="text"
       name="name"
       placeholder="Full Name"
       required>

<input type="email"
       name="email"
       placeholder="Email"
       required>

<input type="password"
       name="password"
       placeholder="Password"
       required>

<button type="submit"
        name="signup"
        class="login-btn">

Sign Up

</button>

</form>
<div class="nav">
    <a href="admin.php">Admin Panel</a>
</div>
</body>
</html>
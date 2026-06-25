<?php

include "db.php";

// Search
if(isset($_POST['search'])){

    $search = $_POST['search'];

    $sql = "SELECT * FROM users
            WHERE id='$search'
            OR fullname LIKE '%$search%'";

}else{

    $sql = "SELECT * FROM users";
}

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Panel</title>
<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    min-height:100vh;

    background:linear-gradient(135deg,#154d97,#8ab6df);

    padding:30px;
}

/* HEADING */

h1{
    color:white;

    margin-bottom:25px;

    text-align:center;

    font-size:38px;

    letter-spacing:1px;
}

/* SEARCH BAR */

form{
    display:flex;

    justify-content:center;

    gap:10px;

    margin-bottom:30px;
}

input{
    width:320px;

    padding:14px;

    border:none;
    outline:none;

    border-radius:14px;

    background:rgba(255,255,255,0.2);

    backdrop-filter:blur(10px);

    color:white;

    font-size:15px;

    border:1px solid rgba(255,255,255,0.2);
}

input::placeholder{
    color:#eaeaea;
}

input:focus{
    background:rgba(255,255,255,0.3);
}

/* BUTTON */

button{
    padding:14px 22px;

    border:none;

    border-radius:14px;

    background:white;

    color:#1877f2;

    font-size:15px;

    font-weight:bold;

    cursor:pointer;

    transition:0.3s;
}

button:hover{
    background:#d4e5ff;

    transform:translateY(-2px);
}

/* TABLE */

table{
    width:100%;

    border-collapse:collapse;

    overflow:hidden;

    border-radius:20px;

    background:rgba(255,255,255,0.15);

    backdrop-filter:blur(12px);

    box-shadow:0 8px 32px rgba(0,0,0,0.25);

    border:1px solid rgba(255,255,255,0.2);
}

/* TABLE HEAD */

th{
    padding:18px;

    color:white;

    background:rgba(255,255,255,0.18);

    font-size:16px;
}

/* TABLE DATA */

td{
    padding:16px;

    text-align:center;

    color:white;

    border-top:1px solid rgba(255,255,255,0.1);
}


a{
    text-decoration:none;

    color:white;

    padding:10px 16px;

    border-radius:12px;

    font-weight:bold;

    transition:0.3s;
}



.update{
    background:#16a34a;
}


.delete{
    background:#dc2626;
}



.update:hover,
.delete:hover{
    opacity:0.85;

    transform:scale(1.05);
}

</style>

</head>
<body>

<h1>Registered Users</h1>

<form method="post">

<input type="text"
name="search"
placeholder="Search by ID or Name">

<button type="submit"
name="searchbtn">

Search

</button>

</form>

<br>

<table>

<tr>

<th>ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Password</th>
<th>Update</th>
<th>Delete</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['password']; ?></td>

<td>

<a class="update"
href="update.php?id=<?php echo $row['id']; ?>">

Update

</a>

</td>

<td>

<a class="delete"
href="delete.php?id=<?php echo $row['id']; ?>">

Delete

</a>

</td>

</tr>

<?php
}
?>

</table>

</body>
</html>
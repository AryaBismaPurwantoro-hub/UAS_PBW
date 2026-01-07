<?php 
session_start();
if($_SESSION['status'] != "login") header("location:login.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h1>
        <nav>
            <a href="liatuser.php">Manajemen User</a> | 
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</body>
</html>
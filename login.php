<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System | LaptopVerse</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="light-theme"> <div class="auth-container">
        <div class="login-box">
            <h2>Login Admin</h2>
            <p>Masukkan kredensial Anda untuk masuk ke sistem</p>
            
            <form action="act_user.php" method="POST">
                <div class="input-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" name="login" class="btn-primary">Login</button>
            </form>
            
            <?php 
            // Menampilkan pesan error jika login gagal (dikirim dari act_user.php)
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "gagal"){
                    echo "<p style='color:red; font-size:12px; margin-top:10px;'>Username atau Password salah!</p>";
                }
            }
            ?>
        </div>
    </div>

</body>
</html>
<?php
// Data Laptop disimpan dalam Array PHP agar mudah dikelola
$laptops = [
    [
        "no" => "1",
        "judul" => "Laptop Bisnis (Business Laptop)",
        "gambar" => "business_laptop.jpg",
        "deskripsi" => "Laptop yang dirancang untuk produktivitas, keamanan tingkat tinggi, dan daya tahan baterai yang lama.",
        "merek" => "ThinkPad (Lenovo)",
        "kelebihan" => "Daya tahan (build quality), keyboard yang nyaman, port I/O lengkap."
    ],
    [
        "no" => "2",
        "judul" => "Laptop Gaming (Gaming Laptop)",
        "gambar" => "gaming_laptop.jpg",
        "deskripsi" => "Laptop berperforma tinggi yang dilengkapi dengan kartu grafis (GPU) diskrit yang kuat dan prosesor cepat.",
        "merek" => "ROG (ASUS)",
        "kelebihan" => "Performa terbaik, layar refresh rate tinggi, desain agresif."
    ],
    [
        "no" => "3",
        "judul" => "Ultrabook/Laptop Tipis & Ringan",
        "gambar" => "ultrabook.jpg",
        "deskripsi" => "Laptop yang mengutamakan portabilitas tanpa mengorbankan performa untuk tugas harian.",
        "merek" => "MacBook Air (Apple)",
        "kelebihan" => "Sangat tipis, ringan, desain elegan, baterai sangat awet."
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jenis-Jenis Laptop - Versi PHP</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="light-theme">

    <div id="loginPage" class="auth-container">
        <div class="login-box">
            <h2>Selamat Datang</h2>
            <p>Silahkan login untuk melihat katalog</p>
            <form id="loginForm">
                <input type="text" id="username" placeholder="Username" required>
                <input type="password" id="password" placeholder="Password" required>
                <button type="submit" class="btn-primary">Login</button>
            </form>
        </div>
    </div>

    <div id="mainPage" class="main-content" style="display: none;">
        <header class="navbar">
            <div class="header-left">
                <span class="icon">💻</span>
                <h1>Jenis-Jenis Laptop</h1>
            </div>
            <button id="themeToggle" class="btn-theme">Dark Mode</button>
        </header>

        <main class="container">
            <?php foreach ($laptops as $laptop): ?>
                <section class="card">
                    <h2><?php echo $laptop['no'] . ". " . $laptop['judul']; ?></h2>
                    <div class="card-content">
                        <img src="<?php echo $laptop['gambar']; ?>" alt="<?php echo $laptop['judul']; ?>">
                        <p><?php echo $laptop['deskripsi']; ?></p>
                        <ul>
                            <li><strong>Merek:</strong> <?php echo $laptop['merek']; ?></li>
                            <li><strong>Kelebihan:</strong> <?php echo $laptop['kelebihan']; ?></li>
                        </ul>
                    </div>
                </section>
            <?php endforeach; ?>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>
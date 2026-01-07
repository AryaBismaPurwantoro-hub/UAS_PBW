<?php include 'koneksi.php'; ?>
<html>
<head>
    <title>Daftar User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Daftar Pengguna</h2>
        <a href="form.php">[+] Tambah User Baru</a>
        <table border="1" width="100%">
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Aksi</th>
            </tr>
            <?php
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM users");
            while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['username']; ?></td>
                    <td>
                        <a href="edituser.php?id=<?php echo $d['id']; ?>">Edit</a> |
                        <a href="act_deleteuser.php?id=<?php echo $d['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
        </table>
    </div>
</body>
</html>
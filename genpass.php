<?php
// PHP modern menggunakan hash, bukan md5 lagi agar aman dari hacker
echo password_hash("admin123", PASSWORD_DEFAULT);
?>
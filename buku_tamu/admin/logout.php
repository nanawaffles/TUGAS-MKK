<?php
session_start();
session_destroy(); // Menghancurkan sesi
header("Location: index1.php"); // Mengarahkan kembali ke halaman login
exit;
?>
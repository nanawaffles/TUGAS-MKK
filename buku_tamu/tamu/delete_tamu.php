<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../admin/index1.php");
    exit();
}

include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Query untuk menghapus data
    $sql = "DELETE FROM tamu WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: tamu.php?status=deleted");
    } else {
        header("Location: tamu.php?status=error");
    }
} else {
    header("Location: tamu.php");
}
?>
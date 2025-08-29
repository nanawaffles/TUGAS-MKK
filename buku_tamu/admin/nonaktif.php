<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // lebih aman dari injeksi SQL

    $query = mysqli_query($conn, "SELECT status FROM admin WHERE id = $id");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $statusSekarang = $data['status'];

        if ($statusSekarang === 'aktif') {
            // Nonaktifkan dan catat waktu
            $update = mysqli_query($conn, "UPDATE admin SET status = 'nonaktif', nonaktif_sejak = NOW() WHERE id = $id");
        } else {
            // Aktifkan dan kosongkan waktu nonaktif
            $update = mysqli_query($conn, "UPDATE admin SET status = 'aktif', nonaktif_sejak = NULL WHERE id = $id");
        }

        if ($update) {
            // Redirect balik ke dashboard
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<script>alert('Gagal mengubah status'); window.location.href='dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Data tidak ditemukan'); window.location.href='dashboard.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='dashboard.php';</script>";
}
?>

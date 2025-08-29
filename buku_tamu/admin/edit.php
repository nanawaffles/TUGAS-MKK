<?php
include './koneksi.php';
session_start();

// Ambil ID dari GET
$id = $_GET['id'];

// Ambil data admin berdasarkan ID
$data = mysqli_query($conn, "SELECT * FROM admin WHERE id=$id");
$row = mysqli_fetch_assoc($data);

// Jika tombol simpan ditekan
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];

    $update = mysqli_query($conn, "UPDATE admin SET nama='$nama', username='$username' WHERE id=$id");

    if ($update) {
        $_SESSION['nama'] = $nama; // Update juga session biar dashboard ikut berubah
        echo "<script>alert('Data berhasil diupdate'); window.location='dashboard.php';</script>";
    } else {
        echo "Gagal update data";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Data Admin</title>
  <style>
    body {
      font-family: Arial;
      background: #f1f5f9;
      padding: 50px;
    }
    .box {
      width: 400px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    input {
      width: 100%;
      padding: 8px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      background-color: #0066cc;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    h2 {
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>Edit Data Admin</h2>
    <form method="POST">
      <label>Nama</label>
      <input type="text" name="nama" value="<?= $row['nama'] ?>" required>

      <label>Username</label>
      <input type="text" name="username" value="<?= $row['username'] ?>" required>

      <button type="submit" name="submit">Simpan Perubahan</button>
    </form>
  </div>
</body>
</html>
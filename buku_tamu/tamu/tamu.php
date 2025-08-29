<?php
include '../koneksi.php';

// Ambil tahun filter
$tahun_filter = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date("Y");

// Pencarian nama
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter tanggal
$dari = isset($_GET['dari']) ? $_GET['dari'] : '';
$sampai = isset($_GET['sampai']) ? $_GET['sampai'] : '';

$where = "WHERE YEAR(tanggal) = $tahun_filter";
if ($search != '') {
    $where .= " AND nama LIKE '%$search%'";
}
if ($dari != '' && $sampai != '') {
    $where .= " AND tanggal BETWEEN '$dari' AND '$sampai'";
}

// Hitung total data
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM tamu $where");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data
$query = mysqli_query($conn, "SELECT * FROM tamu $where ORDER BY tanggal DESC, waktu DESC LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Tamu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 0;
    }

    .header {
        background: #2c3e50;
        color: white;
        padding: 15px;
        text-align: center;
        font-size: 1.5em;
        font-weight: bold;
        border-radius: 8px;
        margin: 20px auto;
        width: 80%;
    }

    .container {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        width: 80%;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .filter {
        margin-bottom: 15px;
        text-align: center;
    }

    .filter input, .filter button {
        padding: 7px;
        margin: 3px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    .filter button {
        background: #3498db;
        color: white;
        border: none;
        cursor: pointer;
    }

    .filter button:hover {
        background: #2980b9;
    }

    .filter .reset-btn {
        background: #e74c3c;
        color: white;
        padding: 7px 15px;
        border-radius: 5px;
        text-decoration: none;
    }
    .filter .reset-btn:hover {
        background: darkred;
    }

    table {
        width: 90%;
        border-collapse: collapse;
        margin: 10px auto;
    }

    table thead {
        background: #2c3e50;
        color: white;
    }

    table th, table td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    table tr:hover {
        background: #f2f2f2;
    }

    .delete-btn {
        background: none;
        border: none;
        color: #e74c3c;
        font-size: 1.5em;
        cursor: pointer;
        transition: all 0.3s;
    }

    .delete-btn:hover {
        color: darkred;
        transform: scale(1.1);
    }

    .pagination {
        margin-top: 15px;
        text-align: center;
    }

    .pagination a {
        padding: 7px 12px;
        margin: 2px;
        border: 1px solid #3498db;
        color: #3498db;
        border-radius: 5px;
        text-decoration: none;
    }

    .pagination a.active {
        background: #3498db;
        color: white;
    }

    .pagination a:hover {
        background: #2980b9;
        color: white;
    }

    /* Tombol kembali dashboard */
    .back-btn {
        margin: 20px auto;
        text-align: center;
    }

    .back-btn a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #2c3e50;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 15px;
        font-weight: bold;
        transition: all 0.3s ease;
        box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    }

    .back-btn a:hover {
        background: #34495e;
        transform: translateY(-2px);
    }

    .back-btn a i {
        font-size: 16px;
    }

  </style>
</head>
<body>

<div class="header">Daftar Tamu</div>

<div class="container">
  <form method="GET" class="filter">
    <label>Dari: <input type="date" name="dari" value="<?= $dari ?>"></label>
    <label>Sampai: <input type="date" name="sampai" value="<?= $sampai ?>"></label>
    <button type="submit"><i class="fas fa-search"></i> Tampilkan</button>
    <a href="?" class="reset-btn">Reset</a>
  </form>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Instansi</th>
        <th>Keperluan</th>
        <th>Tanggal</th>
        <th>Waktu</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = $offset + 1;
      while ($row = mysqli_fetch_assoc($query)) {
          echo "<tr>
              <td>{$no}</td>
              <td>{$row['nama']}</td>
              <td>{$row['instansi']}</td>
              <td>{$row['keperluan']}</td>
              <td>{$row['tanggal']}</td>
              <td>{$row['waktu']}</td>
              <td>
                  <button class='delete-btn' onclick='hapusData({$row['id']})' title='Hapus Data'>
                      <i class='fas fa-minus-circle'></i>
                  </button>
              </td>
          </tr>";
          $no++;
      }
      ?>
    </tbody>
  </table>

  <div class="back-btn">
    <a href="../admin/dashboard.php"><i class="fas fa-file-alt"></i> Kembali ke Dashboard</a>
  </div>

  <div class="pagination">
    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?page=<?= $i ?>&tahun=<?= $tahun_filter ?>&search=<?= $search ?>&dari=<?= $dari ?>&sampai=<?= $sampai ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>
  </div>
</div>

<script>
function hapusData(id) {
    if (confirm("Yakin ingin menghapus data ini?")) {
        window.location.href = "delete_tamu.php?id=" + id;
    }
}
</script>

</body>
</html>
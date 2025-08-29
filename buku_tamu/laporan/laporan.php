<?php
// --- Koneksi ke database ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "recepsionis";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// --- Tahun sekarang ---
$tahun_sekarang = date("Y");

// --- Ambil filter tahun ---
$tahun_filter = isset($_GET['tahun']) ? (int)$_GET['tahun'] : $tahun_sekarang;

// --- Ambil data tamu terakhir ---
$tamu_terakhir = mysqli_query($koneksi, "SELECT * FROM tamu ORDER BY tanggal DESC LIMIT 1");
$tamu = mysqli_fetch_assoc($tamu_terakhir);

// --- Ambil data grafik per bulan ---
$grafik = mysqli_query($koneksi, "
    SELECT MONTH(tanggal) AS bulan, COUNT(*) AS jumlah
    FROM tamu
    WHERE YEAR(tanggal) = '$tahun_filter'
    GROUP BY MONTH(tanggal)
    ORDER BY MONTH(tanggal)
");

$data_grafik = [];
while ($row = mysqli_fetch_assoc($grafik)) {
    $data_grafik[] = $row;
}

// Nama bulan
$nama_bulan = [
    1 => "Januari", 2 => "Februari", 3 => "Maret", 4 => "April",
    5 => "Mei", 6 => "Juni", 7 => "Juli", 8 => "Agustus",
    9 => "September", 10 => "Oktober", 11 => "November", 12 => "Desember"
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tamu</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* ====== Global ====== */
        body {
            font-family: "Poppins", Arial, sans-serif;
            margin: 20px;
            background: linear-gradient(135deg, #f3f6fa, #ffffff);
            color: #333;
        }

        .container {
            max-width: 950px;
            margin: auto;
        }

        /* ====== Heading ====== */
        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            color: #0d6efd;
            letter-spacing: 1px;
        }

        h5 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            color: #444;
        }

        /* ====== Card Style ====== */
        .card {
            border-radius: 16px;
            border: none;
            background: #fff;
            padding: 20px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-3px);
        }

        /* ====== Form Filter Tahun ====== */
        .input-group-text {
            border-radius: 8px 0 0 8px;
            font-weight: bold;
        }

        .form-select {
            border-radius: 0 8px 8px 0;
            border: 1px solid #ddd;
            box-shadow: none !important;
        }
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 6px rgba(13,110,253,0.4) !important;
        }

        /* ====== Info Tamu Terakhir ====== */
        p strong {
            color: #0d6efd;
        }

        /* ====== Tombol Aksi ====== */
        .btn-custom {
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }
        .btn-custom:hover {
            transform: translateY(-2px);
        }

        /* Warna tombol */
        .btn-secondary {
            background: #6c757d;
            border: none;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745, #218838);
            border: none;
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #218838, #1e7e34);
        }

        /* ====== Grafik ====== */
        canvas {
            margin-top: 15px;
        }

        /* ====== Responsif ====== */
        @media (max-width: 576px) {
            .input-group {
                flex-direction: column;
            }
            .input-group-text {
                border-radius: 8px 8px 0 0;
            }
            .form-select {
                border-radius: 0 0 8px 8px;
            }
        }
    </style>
</head>
<body>
<div class="container">

    <h2>Laporan Tamu</h2>

    <!-- Filter Tahun -->
    <div class="text-center mb-4">
        <form method="GET" action="" class="d-inline-block">
            <div class="input-group">
                <label class="input-group-text bg-primary text-white fw-bold" for="tahun">Tahun</label>
                <select name="tahun" id="tahun" class="form-select" onchange="this.form.submit()">
                    <?php for ($t = 2019; $t <= $tahun_sekarang; $t++): ?>
                        <option value="<?= $t ?>" <?= ($t == $tahun_filter) ? 'selected' : '' ?>>
                            <?= $t ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
        </form>
    </div>

    <!-- Tamu Terakhir -->
    <h5 class="fw-bold">👤 Tamu Terakhir Datang</h5>
    <?php if ($tamu): ?>
        <p><strong>Nama:</strong> <?= $tamu['nama'] ?></p>
        <p><strong>Tanggal:</strong> <?= $tamu['tanggal'] ?></p>
    <?php else: ?>
        <p class="text-muted">Belum ada tamu.</p>
    <?php endif; ?>

    <!-- Grafik -->
    <div class="card p-3 mb-4">
        <h5 class="fw-bold">📊 Grafik Tamu per Bulan Tahun <?= $tahun_filter ?></h5>
        <canvas id="grafikTamu"></canvas>
    </div>

    <!-- Tombol Aksi -->
    <div class="text-center">
        <a href="../admin/dashboard.php" class="btn btn-secondary btn-custom me-2">⬅️ Kembali</a>
        <button class="btn btn-success btn-custom" onclick="downloadChart()">⬇️ Download Grafik</button>
    </div>
</div>

<script>
    const dataGrafik = <?= json_encode($data_grafik) ?>;
    const namaBulan = <?= json_encode($nama_bulan) ?>;

    const labels = [];
    const dataJumlah = [];

    for (let i = 1; i <= 12; i++) {
        labels.push(namaBulan[i]);
        const found = dataGrafik.find(item => item.bulan == i);
        dataJumlah.push(found ? parseInt(found.jumlah) : 0);
    }

    const ctx = document.getElementById('grafikTamu').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Tamu',
                data: dataJumlah,
                backgroundColor: 'rgba(0,123,255,0.7)',
                borderColor: '#0056b3',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false }},
            scales: { y: { beginAtZero: true }}
        }
    });

    // Fungsi download grafik sebagai PNG
    function downloadChart() {
        const link = document.createElement('a');
        link.href = chart.toBase64Image();
        link.download = "laporan_tamu_<?= $tahun_filter ?>.png";
        link.click();
    }
</script>
</body>
</html>
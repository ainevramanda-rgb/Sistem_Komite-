<?php
session_start();

// Proteksi Halaman: Jika belum login, dilempar kembali ke login.php
if (!isset($_SESSION['login_admin'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

$nisn = isset($_GET['nisn']) ? mysqli_real_escape_string($koneksi, $_GET['nisn']) : '';

// 1. Ambil data siswa berdasarkan NISN dari tabel_siswa
$query_siswa = mysqli_query($koneksi, "SELECT * FROM tabel_siswa WHERE nisn = '$nisn'");
if (!$query_siswa) {
    die("Query Error: " . mysqli_error($koneksi));
}
$data_siswa = mysqli_fetch_assoc($query_siswa);

// 2. Daftar bulan dalam setahun
$bulan_array = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

// 3. Ambil data pembayaran kas siswa dari tabel_kas jika datanya ada
$data_pembayaran = [];
if ($data_siswa) {
    $query_bayar = mysqli_query($koneksi, "SELECT * FROM tabel_kas WHERE nisn = '$nisn'");
    while ($row = mysqli_fetch_assoc($query_bayar)) {
        // Jika sudah ada pembayaran pada bulan tersebut, tandai LUNAS
        $data_pembayaran[$row['bulan']] = 'LUNAS';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran Kas - Sistem Komite TU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f6fa; }
        .navbar-custom { background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%); }
        .card-custom { border: none; border-radius: 15px; background: #ffffff; box-shadow: 0 4px 20px rgba(0,0,0,0.02); padding: 25px; }
    </style>
</head>
<body>

    <!-- NAVBAR SERAGAM -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3 px-4 mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-wallet2 me-2"></i> Sistem Komite <span class="badge bg-white text-primary ms-1">TU</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav gap-2 ms-4 me-auto">
                    <li class="nav-item"><a class="nav-link text-white-50 px-3 fw-medium" href="index.php"><i class="bi bi-cash-coin me-2"></i> Pembayaran</a></li>
                    <li class="nav-item"><a class="nav-link active bg-white bg-opacity-25 rounded-pill px-4 fw-bold text-white" href="siswa.php"><i class="bi bi-people-fill me-2"></i> Data Siswa</a></li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 px-3 py-2 rounded-pill small fw-semibold">
                        <i class="bi bi-person-badge-fill text-warning me-1"></i> Petugas: <span class="text-warning"><?php echo isset($_SESSION['nama_petugas']) ? $_SESSION['nama_petugas'] : 'Bendahara TU'; ?></span>
                    </span>
                    <a href="logout.php" class="btn btn-danger btn-sm fw-bold px-3 rounded-pill shadow-sm" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?');">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="card card-custom shadow-sm mb-4">
            <?php if ($data_siswa): ?>
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div>
                        <h4 class="fw-bold text-dark m-0"><i class="bi bi-person-badge text-primary me-2"></i><?php echo htmlspecialchars($data_siswa['nama']); ?></h4>
                        <p class="text-muted small mt-1 mb-0">
                            NISN: <span class="fw-semibold text-dark"><?php echo htmlspecialchars($data_siswa['nisn']); ?></span> | 
                            Kelas: <span class="fw-semibold text-dark"><?php echo htmlspecialchars($data_siswa['kelas']); ?></span> | 
                            Tahun Ajaran: <span class="fw-semibold text-dark"><?php echo htmlspecialchars($data_siswa['tahun_ajaran']); ?></span>
                        </p>
                    </div>
                    <div>
                        <a href="siswa.php" class="btn btn-outline-secondary btn-sm fw-bold px-3">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle small text-nowrap m-0">
                        <thead class="table-light fw-bold text-secondary">
                            <tr>
                                <th class="py-3">BULAN</th>
                                <th class="py-3">STATUS PEMBAYARAN KAS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bulan_array as $bulan): ?>
                                <?php 
                                    // Cek apakah bulan ini ada dalam riwayat pembayaran
                                    $status = isset($data_pembayaran[$bulan]) ? $data_pembayaran[$bulan] : 'BELUM BAYAR';
                                    $badge_class = ($status == 'LUNAS') ? 'bg-success' : 'bg-danger';
                                ?>
                                <tr>
                                    <td class="fw-bold text-dark py-3"><?php echo $bulan; ?></td>
                                    <td class="py-3">
                                        <span class="badge <?php echo $badge_class; ?> px-3 py-2 fw-bold text-white" style="font-size: 12px;">
                                            <i class="bi bi-<?php echo ($status == 'LUNAS') ? 'check-circle-fill' : 'x-circle-fill'; ?> me-1"></i>
                                            <?php echo $status; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning border-0 shadow-sm rounded-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Data siswa tidak ditemukan atau NISN <strong><?php echo htmlspecialchars($nisn); ?></strong> belum terdaftar di database.
                </div>
                <div class="mt-3">
                    <a href="siswa.php" class="btn btn-secondary btn-sm fw-bold"><i class="bi bi-arrow-left me-1"></i> Kembali ke Data Siswa</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
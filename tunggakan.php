<?php 
session_start();

// PROTEKSI: Jika belum login, paksa kembali ke halaman login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php'; 

// Ambil NISN dari URL browser
$nisn = $_GET['nisn'] ?? '';

// Ambil data detail profil siswa berdasarkan NISN
$query_siswa = mysqli_query($koneksi, "SELECT * FROM tabel_siswa WHERE nisn = '$nisn'");
$siswa = mysqli_fetch_assoc($query_siswa);

// Jika NISN ngawur atau tidak ada di database, hentikan proses
if (!$siswa) {
    echo "<script>alert('Data siswa tidak ditemukan!'); window.location='siswa.php';</script>";
    exit;
}

// Daftar 12 bulan dalam satu tahun ajaran untuk dicocokkan nanti
$daftar_bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Tunggakan - <?= htmlspecialchars($siswa['nama']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-wallet2 me-2"></i>Sistem Komite TU</a>
                <div class="navbar-nav flex-row">
                    <a class="nav-link text-white bg-white bg-opacity-10 rounded px-3 me-2" href="index.php"><i class="bi bi-cash-coin me-1"></i> Pembayaran</a>
                    <a class="nav-link text-white bg-white bg-opacity-10 rounded px-3" href="siswa.php"><i class="bi bi-people-fill me-1"></i> Data Siswa</a>
                </div>
            </div>
            <div class="d-flex align-items-center text-white small gap-3">
                <span><i class="bi bi-person-circle me-1"></i> Petugas: <strong><?= $_SESSION['nama_user']; ?></strong></span>
                <a href="logout.php" class="btn btn-sm btn-outline-light fw-bold" onclick="return confirm('Yakin ingin keluar?')">
                    <i class="bi bi-box-arrow-left me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-9">
                
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body d-flex justify-content-between align-items-center py-4">
                        <div>
                            <span class="text-muted small fw-bold text-uppercase d-block mb-1">Lembar Kontrol Transaksi</span>
                            <h3 class="fw-bold text-primary mb-1"><?= htmlspecialchars($siswa['nama']); ?></h3>
                            <p class="text-muted mb-0 fw-medium">
                                <i class="bi bi-card-text me-1"></i> NISN: <strong><?= htmlspecialchars($siswa['nisn']); ?></strong> 
                                <span class="mx-2">|</span> 
                                <i class="bi bi-door-open me-1"></i> Kelas: <strong><?= htmlspecialchars($siswa['kelas']); ?></strong>
                            </p>
                        </div>
                        <a href="siswa.php" class="btn btn-outline-secondary fw-bold shadow-sm">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="fw-bold mb-0 text-secondary"><i class="bi bi-calendar-check me-2"></i>Status Pembayaran Iuran Komite</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-4" style="width: 80px;">No</th>
                                        <th>Nama Bulan</th>
                                        <th>Status Penagihan</th>
                                        <th>Nominal Bayar</th>
                                        <th class="pe-4">Tanggal Pembayaran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    foreach ($daftar_bulan as $bulan) {
                                        // PINTAR: Cek secara realtime ke database apakah siswa ini sudah mencicil bulan tersebut
                                        $cek_bayar = mysqli_query($koneksi, "SELECT * FROM tabel_pembayaran WHERE nisn = '$nisn' AND bulan = '$bulan'");
                                        $data_bayar = mysqli_fetch_assoc($cek_bayar);
                                        
                                        if ($data_bayar) {
                                            // Hijau kalau sudah lunas terisi
                                            $status = '<span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> LUNAS</span>';
                                            $nominal = 'Rp ' . number_format($data_bayar['jumlah'], 0, ',', '.');
                                            $tanggal = date('d M Y', strtotime($data_bayar['tanggal_bayar']));
                                        } else {
                                            // Merah menyala kalau belum bayar
                                            $status = '<span class="badge bg-danger bg-opacity-10 text-danger fw-bold px-3 py-2 rounded-pill"><i class="bi bi-exclamation-circle-fill me-1"></i> BELUM BAYAR</span>';
                                            $nominal = '<span class="text-muted fw-normal">-</span>';
                                            $tanggal = '<span class="text-muted fw-normal">-</span>';
                                        }
                                    ?>
                                    <tr>
                                        <td class="ps-4 text-muted small"><?= $no++; ?></td>
                                        <td class="fw-bold text-dark"><?= $bulan; ?></td>
                                        <td><?= $status; ?></td>
                                        <td class="fw-bold text-secondary"><?= $nominal; ?></td>
                                        <td class="text-muted small pe-4"><?= $tanggal; ?></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi Halaman: Jika belum login, dilempar kembali ke login.php
if (!isset($_SESSION['login_admin'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

// Ambil total seluruh saldo komite yang terkumpul
$total_saldo = 0;
$query_total = mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM tabel_kas");
if ($query_total) {
    $res_total = mysqli_fetch_assoc($query_total);
    if (!empty($res_total['total'])) {
        $total_saldo = intval($res_total['total']);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Dana Komite - SMA Negeri 1 Padang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; color: #333333; }
        .header-laporan { border-bottom: 3px solid #000000; padding-bottom: 15px; margin-bottom: 30px; }
        .table-laporan th { background-color: #f8f9fa !important; color: #495057; font-weight: 700; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; border-bottom: 2px solid #dee2e6; }
        .table-laporan td { font-size: 13px; vertical-align: middle; }
        .text-total { font-weight: 700; color: #1e3a8a; }
        @media print {
            body { background-color: #ffffff; }
            .btn-print { display: none; }
            .table-laporan th { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="container my-5">
        <div class="d-flex justify-content-end gap-2 mb-4 btn-print">
            <button onclick="window.print();" class="btn btn-primary fw-bold px-4">Cetak Laporan</button>
            <button onclick="window.close();" class="btn btn-secondary fw-bold px-4">Tutup</button>
        </div>

        <div class="text-center header-laporan">
            <h3 class="fw-bold m-0 text-uppercase" style="letter-spacing: 1px;">Sistem Informasi Komite Sekolah</h3>
            <h4 class="fw-bold m-0 text-uppercase text-primary">SMA Negeri 1 Padang</h4>
            <p class="text-muted m-0 mt-1" style="font-size: 13px;">Jl. Belanti Raya No.11, Lolong Belanti, Kec. Padang Utara, Kota Padang</p>
        </div>

        <div class="text-center mb-4">
            <h5 class="fw-bold m-0 text-uppercase" style="color: #1e293b;">Laporan Rekapitulasi Pembayaran Dana Komite</h5>
            <small class="text-muted">Dibuat otomatis oleh sistem pada: <?php echo date('d F Y H:i'); ?> WIB</small>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-laporan align-middle m-0">
                <thead>
                    <tr class="text-center">
                        <th style="width: 5%;">No</th>
                        <th style="width: 15%;">Tanggal</th>
                        <th style="width: 10%;">NISN</th>
                        <th>Nama Siswa</th>
                        <th style="width: 10%;">Kelas</th>
                        <th style="width: 15%;">Tahun Ajaran</th>
                        <th style="width: 12%;">Bulan</th>
                        <th style="width: 15%;" class="text-end">Jumlah Setoran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Ambil seluruh data dari tabel_kas
                    $q_rekap = mysqli_query($koneksi, "SELECT id, tanggal, nisn, siswa, kelas, tahun_ajaran, bulan, jumlah FROM tabel_kas ORDER BY id DESC");
                    
                    if (mysqli_num_rows($q_rekap) > 0) {
                        while ($r = mysqli_fetch_assoc($q_rekap)) {
                            
                            $ta_tampil = trim($r['tahun_ajaran']);
                            
                            // JIKA KOSONG ATAU STRIP: Lakukan pencarian paksa cadangan langsung saat rendering halaman
                            if (empty($ta_tampil) || $ta_tampil == '-') {
                                $current_nisn = trim($r['nisn']);
                                $current_siswa = trim($r['siswa']);
                                
                                // Cari di tabel siswa berdasarkan NISN atau kemiripan Nama
                                $q_fallback = mysqli_query($koneksi, "SELECT tahun_ajaran FROM tabel_siswa WHERE nisn LIKE '%$current_nisn%' OR nama LIKE '%$current_siswa%' LIMIT 1");
                                if (mysqli_num_rows($q_fallback) > 0) {
                                    $res_fallback = mysqli_fetch_assoc($q_fallback);
                                    $ta_tampil = $res_fallback['tahun_ajaran'];
                                    
                                    // Sekaligus langsung perbaiki datanya secara permanen di database kas agar meringankan server berikutnya
                                    if(!empty($ta_tampil)) {
                                        mysqli_query($koneksi, "UPDATE tabel_kas SET tahun_ajaran = '$ta_tampil' WHERE id = '".$r['id']."'");
                                    }
                                }
                            }
                            
                            // Proteksi akhir jika di master data siswa pun benar-benar belum diisi tahun ajarannya
                            if (empty($ta_tampil)) {
                                $ta_tampil = "2025/2026";
                            }
                            
                            echo "<tr>
                                <td class='text-center'>".$no++."</td>
                                <td class='text-center'>".date('d-m-Y', strtotime($r['tanggal']))."</td>
                                <td class='text-center fw-bold'>".htmlspecialchars($r['nisn'])."</td>
                                <td>".htmlspecialchars($r['siswa'])."</td>
                                <td class='text-center'>".htmlspecialchars($r['kelas'])."</td>
                                <td class='text-center'><span class='badge bg-light text-dark border px-2 py-1'>".htmlspecialchars($ta_tampil)."</span></td>
                                <td class='text-center'><span class='badge bg-light text-secondary border px-2 py-1'>".htmlspecialchars($r['bulan'])."</span></td>
                                <td class='text-end fw-bold text-success'>Rp ".number_format($r['jumlah'], 0, ',', '.')."</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center py-4 text-muted'>Belum ada data riwayat transaksi pembayaran komite.</td></tr>";
                    }
                    ?>
                    <tr class="table-light">
                        <td colspan="7" class="text-end text-total uppercase py-3">Total Saldo Komite Terkumpul:</td>
                        <td class="text-end text-total text-success py-3" style="font-size: 15px;">Rp <?php echo number_format($total_saldo, 0, ',', '.'); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="row mt-5 pt-4 btn-print">
            <div class="col-8"></div>
            <div class="col-4 text-center" style="font-size: 13px;">
                <p class="mb-5">Padang, <?php echo date('d F Y'); ?><br>Bendahara Komite Sekolah,</p>
                <p class="fw-bold text-decoration-underline m-0">Bendahara SMAN 1 Padang</p>
                <small class="text-muted">NIP. ...................................</small>
            </div>
        </div>
    </div>

</body>
</html>


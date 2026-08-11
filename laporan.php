<?php
session_start();

// PROTEKSI: Jika belum login, paksa kembali ke halaman login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Ambil kata kunci pencarian atau filter bulan jika ada
$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : "";
$filter_bulan = isset($_GET['bulan']) ? mysqli_real_escape_string($koneksi, $_GET['bulan']) : "";

// Menyusun Query SQL dinamis berdasarkan filter yang dipilih petugas
$query_string = "SELECT * FROM tabel_pembayaran WHERE 1=1";

if ($keyword != "") {
    $query_string .= " AND (nama LIKE '%$keyword%' OR nisn LIKE '%$keyword%')";
}
if ($filter_bulan != "") {
    $query_string .= " AND bulan = '$filter_bulan'";
}

$query_string .= " ORDER BY id DESC";
$ambil_data = mysqli_query($koneksi, $query_string);

// Hitung total akumulasi dana dari data yang tampil/terfilter
$total_laporan = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Pembayaran Komite Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; color: #333; }
        .card-custom { border: none; border-radius: 12px; }
        /* Pengaturan khusus mode cetak kertas (A4/F4) */
        @media print {
            body { background-color: #fff; font-size: 12px; }
            .no-print { display: none !important; }
            .card-custom { box-shadow: none !important; }
            .table th { background-color: #f8f9fa !important; color: #000 !important; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4 no-print py-3">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard</a>
            <button class="btn btn-primary fw-bold px-4" onclick="window.print()">
                <i class="bi bi-printer-fill me-2"></i>Cetak Dokumen / Simpan PDF
            </button>
        </div>
    </nav>

    <div class="container my-4">
        
        <div class="card card-custom shadow-sm bg-white p-4 mb-4 no-print">
            <h6 class="fw-bold text-secondary mb-3"><i class="bi bi-funnel-fill me-2"></i>Filter Parameter Laporan</h6>
            <form action="laporan.php" method="GET" class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="cari" class="form-control" placeholder="Cari Nama Siswa atau NISN..." value="<?= htmlspecialchars($keyword); ?>" autocomplete="off">
                </div>
                <div class="col-md-4">
                    <select name="bulan" class="form-select">
                        <option value="" selected>-- Semua Bulan Transaksi --</option>
                        <?php
                        $bulan_list = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        foreach ($bulan_list as $bln) {
                            $selected = ($filter_bulan == $bln) ? "selected" : "";
                            echo "<option value='$bln' $selected>$bln</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary w-100 fw-bold"><i class="bi bi-search me-2"></i>Filter</button>
                    <?php if($keyword != "" || $filter_bulan != ""): ?>
                        <a href="laporan.php" class="btn btn-outline-danger" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="card card-custom shadow-sm bg-white p-5">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold mb-1">LAPORAN REKAPITULASI PEMBAYARAN KOMITE</h4>
                <h5 class="fw-semibold text-muted mb-2">SMA / SMK NEGERI KOTA</h5>
                <p class="mb-0 small text-secondary">Jl. Pendidikan No. 123 | Telp: (021) 555-1234</p>
                <?php if($filter_bulan != ""): ?>
                    <span class="badge bg-secondary mt-2 px-3 py-2 no-print">Periode Bulan: <?= $filter_bulan; ?></span>
                <?php endif; ?>
                <hr class="border-2 opacity-50 my-3" style="border-top: 3px double #000;">
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light text-center small fw-bold">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 18%;">Tanggal Bayar</th>
                            <th style="width: 15%;">NISN</th>
                            <th>Nama Lengkap Siswa</th>
                            <th style="width: 12%;">Kelas</th>
                            <th style="width: 15%;">Bulan Ke-</th>
                            <th style="width: 18%;">Jumlah Dana</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if(mysqli_num_rows($ambil_data) == 0){
                            echo "<tr><td colspan='7' class='text-center py-4 text-muted italic'>Tidak ada arsip data transaksi yang sesuai dengan parameter filter laporan.</td></tr>";
                        }
                        while($row = mysqli_fetch_assoc($ambil_data)){
                            $total_laporan += $row['jumlah'];
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= date('d/m/Y H:i', strtotime($row['tanggal_bayar'])); ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['nisn']); ?></td>
                            <td><?= htmlspecialchars($row['nama']); ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['kelas']); ?></td>
                            <td class="text-center"><span class="badge bg-dark bg-opacity-10 text-dark border-0 px-2.5 py-1 rounded-pill"><?= $row['bulan']; ?></span></td>
                            <td class="text-end fw-bold text-success">Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="6" class="text-end text-uppercase py-3">Total Seluruh Dana Masuk :</td>
                            <td class="text-end text-success fs-5 py-2">Rp <?= number_format($total_laporan, 0, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="row mt-5 pt-3">
                <div class="col-md-4 col-6 text-center offset-md-8 offset-6">
                    <p class="mb-1">Kota, <?= date('d F Y'); ?></p>
                    <p class="mb-5 fw-semibold">Bendahara Komite Sekolah,</p>
                    <div class="mx-auto border-bottom border-dark mt-5" style="width: 180px;"></div>
                    <p class="mt-1 small text-muted">NIP. .............................</p>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


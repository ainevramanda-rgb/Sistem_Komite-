<<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login_admin'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$query = mysqli_query($koneksi, "SELECT * FROM tabel_kas WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data transaksi tidak ditemukan.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran #KOM-<?php echo str_pad($data['id'], 5, '0', STR_PAD_LEFT); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; background-color: #ffffff; color: #000000; }
        .struk-container { max-width: 500px; margin: 30px auto; padding: 20px; border: 1px dashed #000000; }
        .line { border-top: 1px dashed #000000; margin: 10px 0; }
        
        /* CSS Khusus: Menyembunyikan tombol navigasi saat cetak printer */
        @media print {
            .no-print { display: none !important; }
            .struk-container { border: none; margin: 0; padding: 0; }
        }
    </style>
</head>
<body>

    <div class="container max-width-500 mt-4 no-print text-center">
        <div class="d-flex justify-content-center gap-2" style="max-width: 500px; margin: 0 auto;">
            <a href="index.php" class="btn btn-secondary fw-bold shadow-sm w-50"><i class="bi bi-arrow-left-circle me-2"></i>Kembali</a>
            <button onclick="window.print()" class="btn btn-primary fw-bold shadow-sm w-50"><i class="bi bi-printer me-2"></i>Cetak Struk</button>
        </div>
    </div>

    <div class="struk-container">
        <div class="text-center">
            <h6 class="fw-bold m-0 text-uppercase">BUKTI SETORAN KOMITE</h6>
            <p class="m-0" style="font-size: 12px;">Loket Tata Usaha (TU) Sekolah</p>
            <p class="m-0 text-muted" style="font-size: 11px;">Tanggal: <?php echo date('d/m/Y H:i', strtotime($data['tanggal'])); ?></p>
        </div>
        
        <div class="line"></div>
        
        <table class="w-100 table-borderless">
            <tr>
                <td style="width: 30%;">No. Struk</td>
                <td>: #KOM-<?php echo str_pad($data['id'], 5, '0', STR_PAD_LEFT); ?></td>
            </tr>
            <tr>
                <td>NISN</td>
                <td>: <?php echo htmlspecialchars($data['nisn']); ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>: <?php echo htmlspecialchars($data['siswa']); ?></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>: <?php echo htmlspecialchars($data['kelas']); ?></td>
            </tr>
        </table>
        
        <div class="line"></div>
        
        <table class="w-100 table-borderless">
            <tr>
                <td>Pembayaran Bulan <strong class="text-uppercase"><?php echo htmlspecialchars($data['bulan']); ?></strong></td>
                <td class="text-end">Rp <?php echo number_format($data['jumlah'], 0, ',', '.'); ?></td>
            </tr>
        </table>
        
        <div class="line"></div>
        
        <table class="w-100 table-borderless fw-bold">
            <tr>
                <td>TOTAL BAYAR</td>
                <td class="text-end">Rp <?php echo number_format($data['jumlah'], 0, ',', '.'); ?></td>
            </tr>
        </table>
        
        <div class="line"></div>
        
        <div class="text-center mt-3" style="font-size: 11px;">
            <p class="m-0">Terima Kasih.</p>
            <p class="m-0">Simpan struk sebagai bukti sah.</p>
        </div>
    </div>

</body>
</html>


<?php
include 'koneksi.php';

// Pastikan ada parameter ID yang dikirim
if (!isset($_GET['id'])) {
    die("Data transaksi tidak ditemukan.");
}

$id = $_GET['id'];

// Ambil data transaksi berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM tabel_pembayaran WHERE id = '$id'");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    die("Transaksi tidak terdaftar.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran Komite - #<?= $data['id']; ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm; /* Standar ukuran kertas printer thermal */
            margin: 0 auto;
            padding: 10px;
            font-size: 12px;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3px 0; vertical-align: top; }
        .w-50 { width: 40%; }
        .footer { margin-top: 20px; font-size: 10px; }
    </style>
</head>
<body>

    <div class="text-center">
        <h3 style="margin-bottom: 5px;">KUITANSI PEMBAYARAN</h3>
        <p style="margin: 0;">Komite Sekolah SMA / SMK</p>
        <p style="margin: 0; font-size: 10px;">Jl. Pendidikan No. 123</p>
    </div>

    <div class="line"></div>

    <table>
        <tr>
            <td class="w-50">No. Transaksi</td>
            <td>: #<?= $data['id']; ?></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: <?= date('d/m/Y H:i', strtotime($data['tanggal_bayar'])); ?></td>
        </tr>
        <tr>
            <td>NISN</td>
            <td>: <?= htmlspecialchars($data['nisn']); ?></td>
        </tr>
        <tr>
            <td>Nama Siswa</td>
            <td>: <?= htmlspecialchars($data['nama']); ?></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>: <?= htmlspecialchars($data['kelas']); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr style="font-weight: bold;">
            <td>Deskripsi</td>
            <td class="text-right">Total</td>
        </tr>
        <tr>
            <td>Pembayaran Komite<br><small>Bulan: <?= $data['bulan']; ?></small></td>
            <td class="text-right" style="vertical-align: bottom;">Rp <?= number_format($data['jumlah'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr style="font-weight: bold; font-size: 14px;">
            <td>TOTAL BAYAR</td>
            <td class="text-right">Rp <?= number_format($data['jumlah'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="text-center footer">
        <p>Terima Kasih Atas Pembayaran Anda</p>
        <p style="font-style: italic;">Sistem Informasi Komite TU Sekolah</p>
    </div>

    <script>
        window.print();
        // Otomatis menutup tab kuitansi setelah print dibatalkan atau selesai
        window.onafterprint = function() {
            window.close();
        };
    </script>

</body>
</html>


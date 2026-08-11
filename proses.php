<?php
// 1. Validasi Akses Login Keamanan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika belum login, tendang kembali ke halaman login
if (!isset($_SESSION['login']) && !isset($_SESSION['status_login'])) {
    header("Location: login.php");
    exit;
}

// 2. Hubungkan dengan koneksi database
include 'koneksi.php';

// 3. Memproses Aksi Simpan Data saat Form disubmit
if (isset($_POST['simpan'])) {
    // Ambil data dan bersihkan input untuk keamanan
    $nisn   = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas  = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $bulan  = mysqli_real_escape_string($koneksi, $_POST['bulan']);
    $jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah']);
    
    // Pastikan field utama tidak kosong
    if (!empty($nisn) && !empty($bulan) && !empty($jumlah)) {
        
        // Query Simpan Data ke dalam database
        $query_simpan = "INSERT INTO tabel_pembayaran (nisn, nama, kelas, bulan, jumlah) 
                         VALUES ('$nisn', '$nama', '$kelas', '$bulan', '$jumlah')";
        
        $eksekusi = mysqli_query($koneksi, $query_simpan);
        
        if ($eksekusi) {
            // REDIRECT MEMBAWA PARAMETER SUKSES AGAR ALERTS DI INDEX.PHP MUNCUL
            header("Location: index.php?status=sukses");
            exit;
        } else {
            // Jika query gagal dieksekusi database
            header("Location: index.php?status=gagal");
            exit;
        }
    } else {
        // Jika ada input penting yang kosong
        header("Location: index.php?status=gagal");
        exit;
    }
} else {
    // Jika file diakses langsung tanpa menekan tombol simpan form
    header("Location: index.php");
    exit;
}
?>


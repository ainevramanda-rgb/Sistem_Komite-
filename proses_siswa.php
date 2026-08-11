<?php
// WAJIB: session_start() harus berada di baris nomor 1, paling atas sebelum kode apa pun!
session_start();
 
include 'koneksi.php';
 
if (isset($_POST['tambah_siswa'])) {
    // Ambil data dari form dan amankan dari SQL Injection
    $nisn  = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $jk    = mysqli_real_escape_string($koneksi, $_POST['jk']);
 
    // 1. Cek dulu apakah NISN sudah ada di database supaya tidak kembar
    $cek_nisn = mysqli_query($koneksi, "SELECT * FROM tabel_siswa WHERE nisn = '$nisn'");
   
    if (mysqli_num_rows($cek_nisn) > 0) {
        // Jika NISN sudah ada, set notifikasi gagal dan balikkan ke siswa.php
        $_SESSION['notifikasi'] = 'gagal';
        header("Location: siswa.php");
        exit(); // Hentikan script
    }
 
    // 2. Jika NISN aman, lakukan query INSERT ke database
    $query = "INSERT INTO tabel_siswa (nisn, nama, kelas, jk) VALUES ('$nisn', '$nama', '$kelas', '$jk')";
    $simpan = mysqli_query($koneksi, $query);
   
    if ($simpan) {
        // Jika berhasil disimpan ke database
        $_SESSION['notifikasi'] = 'sukses';
    } else {
        // Jika terjadi error pada query database
        $_SESSION['notifikasi'] = 'gagal';
    }
   
    // 3. Alihkan halaman kembali ke siswa.php agar tidak tertahan di halaman kosong
    header("Location: siswa.php");
    exit();
   
} else {
    // Jika file ini diakses langsung tanpa nge-klik tombol form
    header("Location: siswa.php");
    exit();
}
?>
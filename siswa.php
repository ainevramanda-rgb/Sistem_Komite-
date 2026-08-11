<?php
session_start();

// Proteksi Halaman: Jika belum login, dilempar kembali ke login.php
if (!isset($_SESSION['login_admin'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

// Proses Tambah Manual
if (isset($_POST['tambah_siswa'])) {
    $nisn          = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama_siswa    = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $kelas         = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tahun_ajaran  = mysqli_real_escape_string($koneksi, $_POST['tahun_ajaran']);

    $query_insert = "INSERT INTO tabel_siswa (nisn, nama, kelas, jenis_kelamin, tahun_ajaran) 
                     VALUES ('$nisn', '$nama_siswa', '$kelas', '$jenis_kelamin', '$tahun_ajaran')";
    
    if (mysqli_query($koneksi, $query_insert)) {
        header("Location: siswa.php?status=sukses");
        exit();
    } else {
        $pesan_gagal = "Gagal menyimpan data siswa: " . mysqli_error($koneksi);
    }
}

// Proses Hapus Siswa
if (isset($_GET['hapus'])) {
    $nisn_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM tabel_siswa WHERE nisn = '$nisn_hapus'");
    header("Location: siswa.php?status=hapus_sukses");
    exit();
}

// Menangkap kata kunci pencarian jika ada
$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';

// Query data siswa dengan filter pencarian
if ($keyword != '') {
    $query_sql = "SELECT * FROM tabel_siswa WHERE nama LIKE '%$keyword%' OR nisn LIKE '%$keyword%' ORDER BY nisn DESC";
} else {
    $query_sql = "SELECT * FROM tabel_siswa ORDER BY nisn DESC";
}

$result_siswa = mysqli_query($koneksi, $query_sql);
$total_siswa = mysqli_num_rows($result_siswa);

// Ambil NISN berikutnya untuk form input manual
$query_last = mysqli_query($koneksi, "SELECT nisn FROM tabel_siswa ORDER BY nisn DESC LIMIT 1");
$last_data = mysqli_fetch_assoc($query_last);
$next_nisn = ($last_data && is_numeric($last_data['nisn'])) ? str_pad($last_data['nisn'] + 1, 5, '0', STR_PAD_LEFT) : '10001';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Sistem Komite TU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f6fa; }
        .navbar-custom { background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%); }
        .card-custom { border: none; border-radius: 15px; background: #ffffff; box-shadow: 0 4px 20px rgba(0,0,0,0.02); padding: 20px; }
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
        <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 alert-dismissible fade show d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2"></i> <div>Data siswa baru berhasil disimpan!</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'hapus_sukses'): ?>
            <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4 alert-dismissible fade show d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <div>Data siswa berhasil dihapus dari sistem.</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Form Input Siswa Baru -->
        <div class="card card-custom shadow-sm mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person-plus-fill text-primary me-2"></i>Tambah Data Siswa Baru</h6>
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold text-secondary">NISN</label>
                        <input type="text" name="nisn" class="form-control form-control-sm bg-light" value="<?php echo $next_nisn; ?>" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap Siswa</label>
                        <input type="text" name="nama_siswa" class="form-control form-control-sm" placeholder="Masukkan nama siswa" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold text-secondary">Kelas</label>
                        <input type="text" name="kelas" class="form-control form-control-sm" placeholder="Contoh: X - IPS" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold text-secondary">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select form-select-sm" required>
                            <option value="">Pilih...</option>
                            <option value="L">Laki-laki (L)</option>
                            <option value="P">Perempuan (P)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" class="form-control form-control-sm" value="2025/2026" required>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="submit" name="tambah_siswa" class="btn btn-primary btn-sm px-4 fw-bold py-2"><i class="bi bi-save me-1"></i> Simpan Data Siswa</button>
                </div>
            </form>
        </div>

        <!-- Master Data Siswa & Form Pencarian -->
        <div class="card card-custom shadow-sm mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark m-0"><i class="bi bi-people-fill text-primary me-2"></i>Master Data Siswa</h6>
                
                <div class="d-flex align-items-center gap-2">
                    <form method="GET" action="" class="d-flex gap-1 m-0">
                        <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama / NISN..." value="<?php echo htmlspecialchars($keyword); ?>" style="width: 200px;">
                        <button type="submit" class="btn btn-outline-primary btn-sm px-3 fw-bold">Cari</button>
                        <?php if ($keyword != ''): ?>
                            <a href="siswa.php" class="btn btn-outline-secondary btn-sm px-2">Reset</a>
                        <?php endif; ?>
                    </form>
                    <span class="badge bg-secondary px-3 py-2">Total: <?php echo $total_siswa; ?></span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle small text-nowrap m-0">
                    <thead class="table-light fw-bold text-secondary">
                        <tr>
                            <th>NISN</th>
                            <th>NAMA SISWA</th>
                            <th>KELAS</th>
                            <th>JENIS KELAMIN</th>
                            <th>TAHUN AJARAN</th>
                            <th>CEK KAS</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total_siswa > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result_siswa)): ?>
                                <tr>
                                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($row['nisn']); ?></td>
                                    <td><span class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama']); ?></span></td>
                                    <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo ($row['jenis_kelamin'] == 'L') ? 'info' : 'warning'; ?> bg-opacity-15 text-dark px-2 py-1">
                                            <?php echo htmlspecialchars($row['jenis_kelamin']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['tahun_ajaran']); ?></td>
                                    <td>
                                        <a href="cek_siswa.php?nisn=<?php echo $row['nisn']; ?>" class="btn btn-outline-success btn-sm px-2 py-1" style="font-size: 11px;">
                                            <i class="bi bi-wallet2"></i> Cek Kas
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="siswa.php?hapus=<?php echo $row['nisn']; ?>" class="btn btn-danger btn-sm px-2 py-1 fw-bold" style="font-size: 11px;" onclick="return confirm('Yakin ingin menghapus data siswa ini?')">
                                            <i class="bi bi-trash-fill"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Data siswa tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
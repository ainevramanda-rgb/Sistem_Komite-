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

$pesan_sukses = "";
$pesan_gagal = "";

// 1. OTOMATISASI DAN PENYELARASAN STRUKTUR DATABASE
mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS tabel_setting (kunci VARCHAR(50) PRIMARY KEY, nilai VARCHAR(255))");
mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS tabel_siswa (nisn VARCHAR(20) PRIMARY KEY, nama VARCHAR(100), kelas VARCHAR(50), jenis_kelamin VARCHAR(20))");
mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS tabel_kas (id INT AUTO_INCREMENT PRIMARY KEY, tanggal DATE, nisn VARCHAR(20), siswa VARCHAR(100), kelas VARCHAR(50), bulan VARCHAR(20), jumlah INT)");

// Cek kolom 'tahun_ajaran' di tabel_siswa agar tidak terjadi Unknown Column Error
$cek_kolom_ta = mysqli_query($koneksi, "SHOW COLUMNS FROM tabel_siswa LIKE 'tahun_ajaran'");
if (mysqli_num_rows($cek_kolom_ta) == 0) {
    mysqli_query($koneksi, "ALTER TABLE tabel_siswa ADD tahun_ajaran VARCHAR(20) NULL AFTER jenis_kelamin");
}

// Cek kolom 'tahun_ajaran' di tabel_kas agar data tahun ajaran tersimpan di riwayat kas
$cek_kolom_ta_kas = mysqli_query($koneksi, "SHOW COLUMNS FROM tabel_kas LIKE 'tahun_ajaran'");
if (mysqli_num_rows($cek_kolom_ta_kas) == 0) {
    mysqli_query($koneksi, "ALTER TABLE tabel_kas ADD tahun_ajaran VARCHAR(20) NULL AFTER bulan");
}

$cek_awal = mysqli_query($koneksi, "SELECT * FROM tabel_setting WHERE kunci = 'target_komite'");
if (mysqli_num_rows($cek_awal) == 0) {
    mysqli_query($koneksi, "INSERT INTO tabel_setting (kunci, nilai) VALUES ('target_komite', '150000000')");
}

// 2. PROSES SIMPAN TRANSAKSI PEMBAYARAN
if (isset($_POST['simpan_transaksi'])) {
    $tanggal_sekarang = date('Y-m-d');
    $nisn = mysqli_real_escape_string($koneksi, trim($_POST['nisn']));
    $siswa = mysqli_real_escape_string($koneksi, trim($_POST['siswa']));
    $kelas = mysqli_real_escape_string($koneksi, trim($_POST['kelas']));
    $bulan = mysqli_real_escape_string($koneksi, $_POST['bulan']);
    $tahun_ajaran = mysqli_real_escape_string($koneksi, $_POST['tahun_ajaran']);
    $jumlah = 150000; 

    if(!empty($nisn) && !empty($bulan) && !empty($siswa)) {
        $query_save = "INSERT INTO tabel_kas (tanggal, nisn, siswa, kelas, bulan, tahun_ajaran, jumlah) VALUES ('$tanggal_sekarang', '$nisn', '$siswa', '$kelas', '$bulan', '$tahun_ajaran', '$jumlah')";
        if (mysqli_query($koneksi, $query_save)) {
            $id_baru = mysqli_insert_id($koneksi);
            header("Location: index.php?status=transaksi_sukses&cetak_id=" . $id_baru);
            exit();
        } else {
            $pesan_gagal = "Gagal menyimpan transaksi: " . mysqli_error($koneksi);
        }
    } else {
        $pesan_gagal = "Mohon pilih siswa dan bulan terlebih dahulu.";
    }
}

// 3. PROSES UPDATE TARGET KOMITE
if (isset($_POST['update_target'])) {
    $target_baru = intval(preg_replace("/[^0-9]/", "", $_POST['target_komite']));
    if(mysqli_query($koneksi, "UPDATE tabel_setting SET nilai = '$target_baru' WHERE kunci = 'target_komite'")) {
        header("Location: index.php?status=target_sukses");
        exit();
    }
}

// Ambil data nilai Dashboard
$target_dana = 150000000; 
$query_ambil_target = mysqli_query($koneksi, "SELECT nilai FROM tabel_setting WHERE kunci = 'target_komite' LIMIT 1");
if ($query_ambil_target && mysqli_num_rows($query_ambil_target) > 0) {
    $target_dana = intval(mysqli_fetch_assoc($query_ambil_target)['nilai']);
}

$total_dana_masuk = 0; 
$query_hitung_dana = mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM tabel_kas");
if ($query_hitung_dana) {
    $res_dana = mysqli_fetch_assoc($query_hitung_dana);
    if (!empty($res_dana['total'])) $total_dana_masuk = intval($res_dana['total']);
}
$sisa_target = max(0, $target_dana - $total_dana_masuk);

if (isset($_GET['status'])) {
    if ($_GET['status'] == 'target_sukses') $pesan_sukses = "Target dana komite berhasil diperbarui!";
    if ($_GET['status'] == 'transaksi_sukses') {
        $pesan_sukses = "Setoran dana komite siswa berhasil disimpan!";
        if(isset($_GET['cetak_id'])) {
            $pesan_sukses .= " <a href='cetak_struk.php?id=".$_GET['cetak_id']."' target='_blank' class='btn btn-dark btn-sm ms-2 fw-bold'><i class='bi bi-printer-fill me-1'></i> Cetak Struk Barusan</a>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Komite TU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f6fa; }
        .navbar-custom { background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%); }
        .card-custom { border: none; border-radius: 15px; background: #ffffff; box-shadow: 0 4px 20px rgba(0,0,0,0.02); padding: 20px; }
        .choices__inner { background-color: #ffffff; border: 1px solid #dee2e6; border-radius: 0.375rem; min-height: 38px; padding: 4px 8px; font-size: 14px; }
        .choices__list--dropdown { border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3 px-4 mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-wallet2 me-2"></i> Sistem Komite <span class="badge bg-white text-primary ms-1">TU</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav gap-2 ms-4 me-auto">
                    <li class="nav-item"><a class="nav-link active bg-white bg-opacity-25 rounded-pill px-4 fw-bold text-white" href="index.php"><i class="bi bi-cash-coin me-2"></i> Pembayaran</a></li>
                    <li class="nav-item"><a class="nav-link text-white-50 px-3 fw-medium" href="siswa.php"><i class="bi bi-people-fill me-2"></i> Data Siswa</a></li>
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
        <?php if(!empty($pesan_sukses)): ?><div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 alert-dismissible fade show d-flex align-items-center"><i class="bi bi-check-circle-fill me-2"></i> <div><?php echo $pesan_sukses; ?></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <?php if(!empty($pesan_gagal)): ?><div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $pesan_gagal; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

        <div class="row g-4 mb-4">
            <div class="col-md-4"><div class="card card-custom border-start border-primary border-4 shadow-sm"><p class="text-muted small fw-bold text-uppercase mb-1">Target Komite <span class="text-primary btn-ubah ms-1" style="font-size:11px; cursor:pointer;" data-bs-toggle="modal" data-bs-target="#modalTarget"><i class="bi bi-pencil-square"></i> Ubah</span></p><h3 class="fw-bold text-dark m-0">Rp <?php echo number_format($target_dana, 0, ',', '.'); ?></h3></div></div>
            <div class="col-md-4"><div class="card card-custom border-start border-success border-4 shadow-sm"><p class="text-muted small fw-bold text-uppercase mb-1">Total Dana Masuk</p><h3 class="fw-bold text-success m-0">Rp <?php echo number_format($total_dana_masuk, 0, ',', '.'); ?></h3></div></div>
            <div class="col-md-4"><div class="card card-custom border-start border-danger border-4 shadow-sm"><p class="text-muted small fw-bold text-uppercase mb-1">Sisa Target</p><h3 class="fw-bold text-danger m-0">Rp <?php echo number_format($sisa_target, 0, ',', '.'); ?></h3></div></div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-custom shadow-sm">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Input Pembayaran</h6>
                    <form action="index.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Cari Siswa (Ketik Nama / NISN)</label>
                            <select name="nisn" id="selectNisn" class="form-select form-select-sm" required>
                                <option value="">-- Cari NISN atau Nama --</option>
                                <?php
                                // PERBAIKAN SELEKSI QUERY: Kolom nama, kelas, nisn, dan tahun_ajaran dipanggil secara eksplisit
                                $q_siswa = mysqli_query($koneksi, "SELECT nisn, nama, kelas, tahun_ajaran FROM tabel_siswa ORDER BY nama ASC");
                                while($s = mysqli_fetch_assoc($q_siswa)){
                                    $n_clean = htmlspecialchars(trim($s['nama']), ENT_QUOTES, 'UTF-8');
                                    $k_clean = htmlspecialchars(trim($s['kelas']), ENT_QUOTES, 'UTF-8');
                                    $ta_clean = htmlspecialchars(trim($s['tahun_ajaran']), ENT_QUOTES, 'UTF-8');
                                    echo "<option value='".trim($s['nisn'])."' data-nama='".$n_clean."' data-kelas='".$k_clean."' data-ta='".$ta_clean."'>".trim($s['nisn'])." - ".$n_clean."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Nama Siswa</label>
                            <input type="text" name="siswa" id="inputNama" class="form-control form-control-sm bg-light" placeholder="Terisi otomatis..." readonly required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Kelas</label>
                            <input type="text" name="kelas" id="inputKelas" class="form-control form-control-sm bg-light" placeholder="Terisi otomatis..." readonly required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" id="inputTa" class="form-control form-control-sm bg-light" placeholder="Terisi otomatis..." readonly required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Bulan</label>
                            <select name="bulan" class="form-select form-select-sm" required>
                                <option value="">Pilih Bulan</option>
                                <option value="Januari">Januari</option><option value="Februari">Februari</option><option value="Maret">Maret</option>
                                <option value="April">April</option><option value="Mei">Mei</option><option value="Juni">Juni</option>
                                <option value="Juli">Juli</option><option value="Agustus">Agustus</option><option value="September">September</option>
                                <option value="Oktober">Oktober</option><option value="November">November</option><option value="Desember">Desember</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Jumlah Bayar</label>
                            <input type="text" class="form-control form-control-sm fw-bold text-success bg-light" value="Rp 150.000" readonly>
                        </div>
                        <button type="submit" name="simpan_transaksi" class="btn btn-primary w-100 fw-bold btn-sm py-2"><i class="bi bi-credit-card me-1"></i> Simpan Transaksi</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card card-custom shadow-sm mb-4">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Grafik Capaian Dana Komite</h6>
                    <div class="d-flex justify-content-between small fw-bold mb-1"><span>Dana Terkumpul</span><span>Rp <?php echo number_format($total_dana_masuk,0,',','.'); ?></span></div>
                    <div class="progress mb-2" style="height: 12px;"><div class="progress-bar bg-success" style="width: <?php echo ($target_dana > 0) ? ($total_dana_masuk/$target_dana)*100 : 0; ?>%"></div></div>
                    <div class="d-flex justify-content-between small fw-bold mb-1"><span>Sisa Target</span><span>Rp <?php echo number_format($sisa_target,0,',','.'); ?></span></div>
                    <div class="progress" style="height: 12px;"><div class="progress-bar bg-danger" style="width: <?php echo ($target_dana > 0) ? ($sisa_target/$target_dana)*100 : 0; ?>%"></div></div>
                </div>

                <div class="card card-custom shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-dark m-0"><i class="bi bi-clock-history text-primary me-2"></i>Transaksi Terakhir</h6>
                        <a href="rekap.php" target="_blank" class="btn btn-success btn-sm fw-bold px-3"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Rekap</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small text-nowrap m-0">
                            <thead class="table-light fw-bold text-secondary">
                                <tr><th>TANGGAL</th><th>SISWA</th><th>KELAS</th><th>BULAN</th><th>JUMLAH</th><th class="text-center">STRUK</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                $q_transaksi = mysqli_query($koneksi, "SELECT * FROM tabel_kas ORDER BY id DESC LIMIT 5");
                                if(mysqli_num_rows($q_transaksi) > 0) {
                                    while($t = mysqli_fetch_assoc($q_transaksi)) {
                                        echo "<tr>
                                            <td>".date('d M Y', strtotime($t['tanggal']))."</td>
                                            <td><span class='fw-bold text-dark'>".$t['siswa']."</span><br><small class='text-muted'>".$t['nisn']."</small></td>
                                            <td>".$t['kelas']."</td>
                                            <td><span class='badge bg-info bg-opacity-10 text-info px-2 py-1'>".$t['bulan']."</span></td>
                                            <td class='fw-bold text-success'>Rp ".number_format($t['jumlah'],0,',','.')."</td>
                                            <td class='text-center'>
                                                <a href='cetak_struk.php?id=".$t['id']."' target='_blank' class='btn btn-outline-dark btn-sm px-2 py-1 fw-bold' style='font-size:11px;'>
                                                    <i class='bi bi-printer-fill'></i> Cetak
                                                </a>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Belum ada riwayat transaksi.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTarget" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <form action="index.php" method="POST">
                    <div class="modal-body">
                        <label class="form-label small fw-semibold">Target Baru (Rp)</label>
                        <input type="number" name="target_komite" class="form-control form-control-sm" value="<?php echo $target_dana; ?>" required>
                    </div>
                    <div class="modal-footer border-0"><button type="submit" name="update_target" class="btn btn-primary btn-sm w-100">Simpan</button></div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script>
        const element = document.getElementById('selectNisn');
        const choices = new Choices(element, { searchEnabled: true, itemSelectText: '', noResultsText: 'Siswa tidak ditemukan' });

        element.addEventListener('change', function(event) {
            let selectedValue = event.detail.value;
            // Mencari option asli di dalam select element alternatif pilihan Choices.js
            let selectedOption = element.querySelector(`option[value="${selectedValue}"]`);
            if(selectedValue !== "" && selectedOption) {
                document.getElementById('inputNama').value = selectedOption.getAttribute('data-nama');
                document.getElementById('inputKelas').value = selectedOption.getAttribute('data-kelas');
                document.getElementById('inputTa').value = selectedOption.getAttribute('data-ta');
            } else {
                document.getElementById('inputNama').value = ""; 
                document.getElementById('inputKelas').value = "";
                document.getElementById('inputTa').value = "";
            }
        });
    </script>
</body>
</html>


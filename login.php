<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (isset($_SESSION['login_admin'])) { header("Location: index.php"); exit(); }

if (isset($_POST['login'])) {
    $username_input = trim($_POST['username']);
    $password_input = trim($_POST['password']);
    $daftar_admin = [
        ["username" => "admin1", "password" => "admin123", "nama_petugas" => "Bendahara Utama TU"],
        ["username" => "admin2", "password" => "tu123", "nama_petugas" => "Staf Administrasi TU"]
    ];
    $login_sukses = false;
    foreach ($daftar_admin as $admin) {
        if ($username_input === $admin['username'] && $password_input === $admin['password']) {
            $_SESSION['login_admin'] = $username_input;
            $_SESSION['nama_petugas'] = $admin['nama_petugas'];
            $login_sukses = true;
            break;
        }
    }
    if ($login_sukses) { header("Location: index.php"); exit(); }
    else { echo "<script>alert('Username atau Password salah!'); window.location='login.php';</script>"; exit(); }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SMAN 1 Padang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center; 
            /* Background Gambar Sekolah dengan Overlay Biru */
            background: linear-gradient(rgba(30, 58, 138, 0.7), rgba(30, 58, 138, 0.7)), 
                        url('https://images.unsplash.com/photo-1541829070764-84a7d30dd3f3?q=80&w=2070');
            background-size: cover; background-position: center; background-attachment: fixed;
        }
        .login-box { 
            display: flex; width: 850px; height: 500px; background: white; 
            border-radius: 30px; box-shadow: 0 25px 50px rgba(0,0,0,0.3); overflow: hidden; 
        }
        .left-side { 
            flex: 1; background: #6d28d9; display: flex; flex-direction: column; 
            align-items: center; justify-content: center; color: white; padding: 40px; 
        }
        .right-side { flex: 1; padding: 60px; display: flex; flex-direction: column; justify-content: center; }
        .form-control { border-radius: 12px; padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; }
        .btn-login { 
            background: #6d28d9; color: white; border-radius: 12px; padding: 12px; 
            font-weight: 600; border: none; transition: 0.3s; 
        }
        .btn-login:hover { background: #5b21b6; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="login-box">
    <div class="left-side">
        <img src="logo.png" alt="Logo SMAN 1 Padang" style="width: 150px; height: auto;">
        <h4 class="mt-4 fw-bold">SMAN 1 Padang</h4>
        <p class="opacity-75">Sistem Informasi Komite TU</p>
    </div>

    <div class="right-side">
        <h3 class="mb-4 fw-bold text-dark">Masuk ke Akun</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label text-muted">Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
            </div>
            <div class="mb-4">
                <label class="form-label text-muted">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
            </div>
            <button type="submit" name="login" class="btn btn-login w-100">MASUK</button>
        </form>
    </div>
</div>

</body>
</html>


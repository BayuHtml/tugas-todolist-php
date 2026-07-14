<?php
require 'koneksi.php';

if (isset($_POST['register'])) {
    // Menangkap data dari form dan membersihkannya dari karakter berbahaya
    $username = strtolower(stripslashes($_POST['username']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek apakah username sudah terdaftar di database
    $cek_user = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        $error = "Username sudah terdaftar! Silakan gunakan nama lain.";
    } else {
        // Enkripsi password sebelum disimpan ke database
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Insert data user baru ke tabel users
        mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password_hash')");
        
        // Menampilkan notifikasi berhasil menggunakan JavaScript dan memindahkan user ke halaman login
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location.href = 'login.php';
              </script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Register - To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center vh-100">
    <div class="container text-center">
        <div class="card mx-auto shadow-sm" style="max-width: 400px;">
            <div class="card-body">
                <h3 class="card-title mb-4">Daftar Akun Baru</h3>
                
                <?php if(isset($error)) : ?>
                    <div class="alert alert-danger"><?= $error; ?></div>
                <?php endif; ?>
                
                <form action="" method="post">
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Buat Username" required>
                    </div>
                    <div class="mb-4">
                        <input type="password" name="password" class="form-control" placeholder="Buat Password" required>
                    </div>
                    <button type="submit" name="register" class="btn btn-success w-100 mb-3">Daftar</button>
                    
                    <p class="text-muted">Sudah punya akun? <a href="login.php" class="text-decoration-none">Login di sini</a></p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
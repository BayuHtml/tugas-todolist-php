<?php
session_start();
require 'koneksi.php';


if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center vh-100">
    <div class="container text-center">
        <div class="card mx-auto" style="max-width: 400px;">
            <div class="card-body">
                <h3 class="card-title mb-4">Login</h3>
                <?php if(isset($error)) : ?>
                    <div class="alert alert-danger">Username atau password salah!</div>
                <?php endif; ?>
                <form action="" method="post">
                    <input type="text" name="username" class="form-control mb-3" placeholder="Username (admin)" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password (admin123)" required>
                   
                    <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
                    <div class="mt-3">
    <p class="text-muted">Belum punya akun? <a href="register.php" class="text-decoration-none">Daftar sekarang</a></p>
</div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
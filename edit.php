<?php
session_start();
require 'koneksi.php';

// Cek keamanan: pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Cek apakah ada parameter 'id' di URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Mengambil data tugas yang ingin diedit (hanya jika milik user yang bersangkutan)
$query = mysqli_query($conn, "SELECT * FROM tasks WHERE id = '$id' AND user_id = '$user_id'");
$task = mysqli_fetch_assoc($query);

// Jika tugas tidak ditemukan (mencegah user iseng mengganti angka ID di URL)
if (!$task) {
    header("Location: index.php");
    exit;
}

// Proses ketika tombol "Simpan Perubahan" ditekan (Proses Update)
if (isset($_POST['update'])) {
    $title = htmlspecialchars($_POST['title']);
    $status = $_POST['status'];

    // Update data ke database
    mysqli_query($conn, "UPDATE tasks SET title = '$title', status = '$status' WHERE id = '$id' AND user_id = '$user_id'");
    
    // Kembalikan ke halaman utama setelah berhasil
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Tugas - To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card mx-auto shadow-sm" style="max-width: 500px;">
            <div class="card-body">
                <h3 class="card-title mb-4">Edit Tugas</h3>
                
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="title" class="form-label">Nama Tugas</label>
                        <input type="text" name="title" id="title" class="form-control" value="<?= $task['title']; ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="Belum Selesai" <?= ($task['status'] == 'Belum Selesai') ? 'selected' : ''; ?>>Belum Selesai</option>
                            <option value="Selesai" <?= ($task['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Proses Tambah Data (Create)
if (isset($_POST['tambah'])) {
    $title = htmlspecialchars($_POST['title']);
    mysqli_query($conn, "INSERT INTO tasks (user_id, title) VALUES ('$user_id', '$title')");
    header("Location: index.php");
}

// Menampilkan Data (Read)
$tasks = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id = '$user_id'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">To-Do App</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-danger" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-4">Daftar Tugas Saya</h2>
        
        <form action="" method="post" class="d-flex mb-4">
            <input type="text" name="title" class="form-control me-2" placeholder="Tugas baru..." required>
            <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
        </form>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Tugas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while($row = mysqli_fetch_assoc($tasks)) : ?>
                <tr>
                    <td><?= $i; ?></td>
                    <td><?= $row['title']; ?></td>
                    <td><?= $row['status']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus tugas ini?');">Delete</a>
                    </td>
                </tr>
                <?php $i++; endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
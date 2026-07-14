<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Pastikan hanya bisa menghapus tugas miliknya sendiri
mysqli_query($conn, "DELETE FROM tasks WHERE id = '$id' AND user_id = '$user_id'");

header("Location: index.php");
?>
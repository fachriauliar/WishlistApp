<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('location:login.php');
    exit;
}

require 'function.php';

if (!isset($_GET['id']) || $_GET['id'] == "") {
    echo "<script>
            alert('ID tidak valid!');
            document.location.href = 'index.php';
          </script>";
    exit;
}

$id = $_GET['id'];

if (hapus($id) > 0) {
    echo "<script>
            alert('Item wishlist berhasil dihapus!');
            document.location.href = 'index.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus item wishlist!');
            document.location.href = 'index.php';
          </script>";
}
?>

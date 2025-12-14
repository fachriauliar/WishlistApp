<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('location:login.php');
    exit;
}

require 'function.php';

if (isset($_POST['simpan'])) {
    if (tambah($_POST) > 0) {
        echo "<script>alert('Item berhasil ditambahkan!'); document.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah item!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Wishlist</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&family=Orbitron:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style-addData.css">
</head>

<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">WishlistApp</span>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card-glass w-75 mx-auto">
            <h3 class="fw-bold text-uppercase">Tambah Wishlist</h3>
            <hr>

            <form method="post">

                <label class="mt-2">Nama Item</label>
                <input type="text" name="nama_item" class="form-control mb-2" required>

                <label>Kategori</label>
                <input type="text" name="kategori" class="form-control mb-2" required>

                <label>Tanggal Ditambahkan</label>
                <input type="date" name="tanggal_ditambahkan" class="form-control mb-2" required>

                <label>Harga Estimasi</label>
                <input type="number" name="harga_estimasi" class="form-control mb-2" required>

                <label>Status</label>
                <select name="status" class="form-select mb-2">
                    <option value="Pending">Pending</option>
                    <option value="Dibeli">Dibeli</option>
                    <option value="Ditunda">Ditunda</option>
                </select>

                <label>Catatan</label>
                <textarea name="catatan" rows="4" class="form-control mb-3"></textarea>

                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" name="simpan" class="btn btn-modern">Simpan</button>
            </form>
        </div>
    </div>
</body>
</html>
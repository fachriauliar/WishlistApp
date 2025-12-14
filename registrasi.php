<?php
session_start();
require 'function.php';

if (isset($_POST["register"])) {
    if (registrasi($_POST) > 0) {
        echo "
        <script>
            alert('User baru berhasil ditambahkan!');
            document.location.href='login.php';
        </script>";
    } else {
        echo mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     
     <title>Register</title>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

     <link rel="stylesheet" href="css/style-registrasi.css">
</head>

<body>

<div class="register-card">

     <div class="title">🔐 Register Account</div>

     <form action="" method="post">
          <div class="mb-3">
               <label for="username">Username</label>
               <input type="text" class="form-control" name="username" id="username" required autocomplete="off">
          </div>

          <div class="mb-3">
               <label for="password">Password</label>
               <input type="password" class="form-control" name="password" id="password" required autocomplete="off">
          </div>

          <div class="mb-3">
               <label for="password2">Konfirmasi Password</label>
               <input type="password" class="form-control" name="password2" id="password2" required autocomplete="off">
          </div>

          <button type="submit" class="btn-futuristic" name="register">
               REGISTER
          </button>

          <div class="link-login">
               <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
          </div>
     </form>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
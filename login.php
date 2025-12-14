<?php
session_start();
require 'function.php';

if (isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, 
        "SELECT * FROM user WHERE username = '$username'"
    );

    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Remember me (opsional)
        if (isset($_POST['remember'])) {
            setcookie('id', $user['id'], time() + 60);
            setcookie('key', hash('sha256', $user['username']), time() + 60);
        }

        header('Location: index.php');
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Wishlist App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style-login.css">
</head>

<body>

<div class="login-card">

    <div class="title">🚀 Login</div>

    <?php if (isset($error)) : ?>
        <div class="alert alert-danger text-center py-2">
            Username atau Password Salah!
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <div class="mb-3">
            <input 
                type="text" 
                class="form-control" 
                placeholder="Username"
                name="username"
                required>
        </div>

        <div class="mb-3">
            <input 
                type="password" 
                class="form-control" 
                placeholder="Password"
                name="password"
                required>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">
                Remember Me
            </label>
        </div>

        <button type="submit" name="login" class="btn-login">
            LOGIN
        </button>

        <div class="signup">
            Belum punya akun? 
            <a href="registrasi.php">Sign Up</a>
        </div>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

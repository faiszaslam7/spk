<?php
include 'koneksi.php';
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek jika username sudah ada
    $stmt_check = $koneksi->prepare("SELECT id_user FROM user WHERE username = ?");
    $stmt_check->bind_param("s", $username);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $error = 'Username sudah digunakan, silakan pilih yang lain.';
    } else {
        // Hash password sebelum disimpan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt_insert = $koneksi->prepare("INSERT INTO user (username, password, role) VALUES (?, ?, 'user')");
        $stmt_insert->bind_param("ss", $username, $hashed_password);
        
        if ($stmt_insert->execute()) {
            header("Location: login.php?status=sukses_daftar");
            exit();
        } else {
            $error = "Gagal mendaftar. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - SPK Prodi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container login-container">
        <h1>Daftar Akun Baru</h1>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <div class="form-container">
            <form action="signup.php" method="post">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Daftar</button>
            </form>
        </div>
        <p style="text-align: center; margin-top: 20px;">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>
</body>
</html>
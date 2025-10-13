<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                error_log("Login successful - Username: " . $user['username'] . ", Role: " . $user['role']);
                
                header('Location: index.php');
                exit();
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'Username tidak ditemukan!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HotelKaltim.id</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="brand-logo">
            <h1>🏨 HotelKaltim.id</h1>
            <div class="subtitle">Temukan Hotel Terbaik di Samarinda</div>
        </div>
        
        <?php if ($error): ?>
            <div class="login-error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="login-form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required 
                       value="admin" placeholder="Masukkan username Anda">
            </div>
            
            <div class="login-form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required 
                       value="password" placeholder="Masukkan password Anda">
            </div>
            
            <button type="submit" class="login-btn">
                 Login ke Dashboard
            </button>
        </form>
    </div>
</body>
</html>
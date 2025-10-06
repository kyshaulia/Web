<?php
session_start();

if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        $_SESSION['username'] = $username;
        header('Location: dashboard.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HotelKaltim.id</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {

            font-family: Times, sans-serif;
            background: linear-gradient(135deg, #0077cc, #00aaff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }

        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            padding: 3rem;
            width: 100%;
            max-width: 600px;
            min-height: 500px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .brand-logo h1 {
            font-size: 2.8rem;
            color: #0077cc;
            margin: 0;
            font-weight: 700;
        }

        .brand-logo .subtitle {
            font-size: 1.3rem;
            color: #666;
            margin-top: 0.5rem;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .login-header h2 {
            ont-size: 2.5rem;
            color: #0077cc;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .login-header p {
            font-size: 1.2rem;
            color: #666;
        }

        .login-error-message {
            background: #ffcccc;
            color: #dc3545;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1.1rem;
            border-left: 5px solid #dc3545;
        }

        .login-success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1.1rem;
            border-left: 5px solid #28a745;
        }

        .login-form-group {
            margin-bottom: 1.8rem;
        }

        .login-form-group label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 600;
            color: #333;
            font-size: 1.1rem;
        }

        .login-form-group input {
            width: 100%;
            padding: 18px;
            border: 2px solid #ddd;
            border-radius: 12px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            background-color: #f9f9f9;
        }

        .login-form-group input:focus {
            outline: none;
            border-color: #0077cc;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(0, 119, 204, 0.2);
            transform: translateY(-2px);
        }

        .login-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #0077cc, #00aaff);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.3rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
            box-shadow: 0 5px 15px rgba(0, 119, 204, 0.4);
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 119, 204, 0.6);
            background: linear-gradient(135deg, #005fa3, #0077cc);
        }

        .login-info {
            text-align: center;
            margin-top: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 12px;
            border-left: 5px solid #0077cc;
        }

        .login-info p {
            margin: 0.5rem 0;
            color: #555;
            font-size: 1rem;
        }

        .login-info strong {
            color: #0077cc;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                padding: 2rem;
                margin: 20px;
                min-height: auto;
            }
            
            .login-header h2 {
                font-size: 2rem;
            }
            
            .brand-logo h1 {
                font-size: 2.2rem;
            }
            
            .login-form-group input {
                padding: 15px;
            }
            
            .login-btn {
                padding: 15px;
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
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

        <?php if (isset($_GET['message']) && $_GET['message'] == 'logout'): ?>
            <div class="login-success-message">
                Anda telah berhasil logout!
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="login-form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required 
                       placeholder="Masukkan username Anda">
            </div>
            
            <div class="login-form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required 
                       placeholder="Masukkan password Anda">
            </div>
            
            <button type="submit" class="login-btn">
                 Login ke Dashboard
            </button>
        </form>
    </div>
</body>
</html>
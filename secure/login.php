<?php
session_start();

$validUser = 'admin';
$hashedPass = password_hash('Admin@123', PASSWORD_DEFAULT);

if (!isset($_SESSION['attempt'])) {
    $_SESSION['attempt'] = 0;
}

$message = '';
$messageType = '';

if ($_POST) {
    if ($_SESSION['attempt'] >= 3) {
        $message = "Akun diblokir! Terlalu banyak percobaan login yang gagal.";
        $messageType = 'blocked';
    } else {
        if ($_POST['username'] == $validUser &&
            password_verify($_POST['password'], $hashedPass)) {
            $message = "Login berhasil! Selamat datang, " . htmlspecialchars($_POST['username']) . ".";
            $messageType = 'success';
            $_SESSION['attempt'] = 0;
        } else {
            $_SESSION['attempt']++;
            $remaining = 3 - $_SESSION['attempt'];
            $message = "Login gagal! Username atau password salah. Sisa percobaan: " . $remaining;
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login - Authentication System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', 'Garamond', serif;
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            top: -250px;
            right: -250px;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            bottom: -200px;
            left: -200px;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
        }

        .login-container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 450px;
            padding: 45px 40px;
            position: relative;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #0f2027 0%, #2c5364 100%);
            border-radius: 12px 12px 0 0;
        }

        .login-header {
            text-align: center;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 2px solid #e8e8e8;
        }

        .lock-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            background: linear-gradient(135deg, #0f2027 0%, #2c5364 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
        }

        .login-header h1 {
            color: #2c5364;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .login-header p {
            color: #777;
            font-size: 14px;
            font-style: italic;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-size: 14px;
            text-align: center;
            animation: slideDown 0.3s ease;
            border-left: 4px solid;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .alert-error {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }

        .alert-blocked {
            background-color: #fff3cd;
            border-color: #ffc107;
            color: #856404;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
            letter-spacing: 0.3px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 16px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 15px;
            font-family: 'Georgia', serif;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #2c5364;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(44, 83, 100, 0.1);
        }

        input[type="text"]:disabled,
        input[type="password"]:disabled {
            background: #f0f0f0;
            cursor: not-allowed;
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #0f2027 0%, #2c5364 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-family: 'Georgia', serif;
        }

        .btn-login:hover:not(:disabled) {
            background: linear-gradient(135deg, #0a1518 0%, #203a43 100%);
            box-shadow: 0 6px 20px rgba(44, 83, 100, 0.4);
            transform: translateY(-2px);
        }

        .btn-login:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-login:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .security-info {
            background: #f8f9fa;
            border-left: 4px solid #2c5364;
            padding: 12px 15px;
            border-radius: 4px;
            margin-top: 25px;
            font-size: 13px;
            color: #555;
        }

        .security-info strong {
            color: #2c5364;
        }

        .footer-text {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e8e8e8;
            color: #999;
            font-size: 12px;
            font-style: italic;
        }

        .attempt-counter {
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
            color: #666;
        }

        .attempt-counter span {
            font-weight: 600;
            color: #dc3545;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 35px 25px;
            }

            .login-header h1 {
                font-size: 22px;
            }

            input[type="text"],
            input[type="password"] {
                padding: 12px 12px 12px 40px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-container">
            <div class="login-header">
                <div class="lock-icon">🔒</div>
                <h1>Secure Authentication</h1>
                <p>Sistem keamanan dengan validasi password</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            placeholder="Masukkan username Anda" 
                            required
                            <?php echo ($_SESSION['attempt'] >= 3) ? 'disabled' : ''; ?>
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔑</span>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Masukkan password Anda" 
                            required
                            <?php echo ($_SESSION['attempt'] >= 3) ? 'disabled' : ''; ?>
                        >
                    </div>
                </div>

                <button 
                    type="submit" 
                    class="btn-login"
                    <?php echo ($_SESSION['attempt'] >= 3) ? 'disabled' : ''; ?>
                >
                    <?php echo ($_SESSION['attempt'] >= 3) ? 'Akun Terblokir' : 'Masuk'; ?>
                </button>

                <?php if ($_SESSION['attempt'] > 0 && $_SESSION['attempt'] < 3): ?>
                    <div class="attempt-counter">
                        Percobaan login: <span><?php echo $_SESSION['attempt']; ?>/3</span>
                    </div>
                <?php endif; ?>
            </form>

            <div class="security-info">
                <strong>🛡️ Fitur Keamanan:</strong><br>
                • Password terenkripsi dengan hashing<br>
                • Maksimal 3 percobaan login<br>
                • Session management untuk keamanan
            </div>

            <div class="footer-text">
                © 2024 Secure Authentication System. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>
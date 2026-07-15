<?php
session_start();
require_once '../database/koneksi.php';

if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_admin_id'])) {
    $_SESSION['error_message'] = 'Akses tidak valid. Silakan mulai dari halaman lupa password.';
    header('Location: ../auth/lupaPassword.php');
    exit;
}

$reset_email = $_SESSION['reset_email'];
$reset_admin_id = $_SESSION['reset_admin_id'];
$reset_username = $_SESSION['reset_username'] ?? 'Admin';

$error_message = $_SESSION['error_message'] ?? '';
$success_message = $_SESSION['success_message'] ?? '';
unset($_SESSION['error_message'], $_SESSION['success_message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['newPassword'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    if (empty($newPassword) || empty($confirmPassword)) {
        $error_message = 'Semua field wajib diisi';
    } elseif ($newPassword !== $confirmPassword) {
        $error_message = 'Password tidak cocok';
    } elseif (strlen($newPassword) < 8) {
        $error_message = 'Password harus minimal 8 karakter';
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $sql = "UPDATE admin SET password = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'si', $hashedPassword, $reset_admin_id);

        if (mysqli_stmt_execute($stmt)) {
            unset($_SESSION['reset_email'], $_SESSION['reset_admin_id'], $_SESSION['reset_username']);
            
            $_SESSION['success_message'] = 'Password berhasil direset! Silakan login dengan password baru.';
            header('Location: ../auth/login.php');
            exit;
        } else {
            $error_message = 'Gagal mengupdate password. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <title>Reset Password</title>
    <style>
        :root {
            --dark: #212136;
            --red: #CB1E22;
            --gray-dark: #9D9FA0;
            --gray: #DFE1E3;
            --gray-light: #F3F5F7;
            --light: #FFFFFF;
            --red-light: #FEDBDB;
            --red-dark: #9E171A;
            --green-light: #C6FFC6;
            --green: #09D25D;
            --yellow-light: #FFF4B2;
            --yellow: #FFB700;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Satoshi', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: var(--light);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            display: flex;
            width: 90%;
            max-width: 1100px;
            min-height: 480px;
        }

        .login-section {
            flex: 0 0 60%;
            padding: 50px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .login-form {
            max-width: 450px;
            margin: 0 auto;
            width: 100%;
        }

        .login-title {
            font-size: 34px;
            font-weight: 700;
            color: #1a1a1a;
            text-align: center;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .login-subtitle {
            color: #6b7280;
            text-align: center;
            margin-bottom: 32px;
            font-size: 14px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 500;
            font-size: 14px;
        }

        .password-container {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 13px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 14px;
            background: #ffffff;
            transition: all 0.3s ease;
            color: #1f2937;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .form-input:hover {
            border-color: #d1d5db;
        }

        .form-input:focus {
            outline: none;
            border-color: #CB1E22;
            box-shadow: 0 0 0 4px rgba(203, 30, 34, 0.1);
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            font-size: 17px;
            padding: 8px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: #CB1E22;
            background: rgba(203, 30, 34, 0.08);
        }

        .password-requirements {
            font-size: 12px;
            color: #6b7280;
            margin-top: 6px;
            line-height: 1.4;
        }

        .password-length {
            margin-top: 8px;
            font-size: 13px;
        }

        .length-valid {
            color: #10b981;
        }

        .length-invalid {
            color: #dc2626;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #CB1E22 0%, #9E171A 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
            box-shadow: 0 6px 20px rgba(203, 30, 34, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .login-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .login-button:hover::before {
            width: 300px;
            height: 300px;
        }

        .login-button i {
            font-size: 16px;
            position: relative;
            z-index: 1;
        }

        .login-button span {
            position: relative;
            z-index: 1;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(203, 30, 34, 0.4);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .forgot-password {
            text-align: center;
            margin-top: 16px;
        }

        .forgot-password a {
            color: #CB1E22;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 8px;
        }

        .forgot-password a i {
            font-size: 14px;
            transition: transform 0.3s ease;
        }

        .forgot-password a:hover {
            color: #9E171A;
            background: rgba(203, 30, 34, 0.05);
        }

        .forgot-password a:hover i {
            transform: translateX(-3px);
        }

        .error-message {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #fca5a5;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
        }

        .success-message {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #86efac;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(22, 101, 52, 0.15);
        }

        .illustration-section {
            background: linear-gradient(135deg, #CB1E22 0%, #9E171A 100%);
            flex: 0 0 40%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 40px 30px;
            overflow: hidden;
        }

        .illustration-section::before {
            content: '';
            position: absolute;
            width: 350px;
            height: 350px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            top: -100px;
            right: -80px;
        }

        .illustration-section::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -70px;
            left: -70px;
        }

        .illustration-section img {
            width: 100%;
            max-width: 280px;
            height: auto;
            object-fit: contain;
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 10px 25px rgba(0, 0, 0, 0.2));
        }

        @media (max-width: 992px) {
            .login-container {
                max-width: 900px;
                min-height: 450px;
            }

            .illustration-section {
                flex: 0 0 40%;
                padding: 35px 25px;
            }

            .illustration-section img {
                max-width: 260px;
            }

            .login-section {
                flex: 0 0 60%;
                padding: 45px 45px;
            }

            .login-form {
                max-width: 420px;
            }
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                max-width: 500px;
                min-height: auto;
            }

            .login-section {
                flex: 1;
                padding: 40px 35px;
                order: 2;
            }

            .illustration-section {
                flex: 1;
                min-height: 280px;
                padding: 35px 30px;
                order: 1;
            }

            .illustration-section img {
                max-width: 250px;
            }

            .login-form {
                max-width: 100%;
            }

            .login-title {
                font-size: 30px;
            }

            .login-subtitle {
                margin-bottom: 28px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .login-container {
                max-width: 100%;
            }

            .illustration-section {
                min-height: 240px;
                padding: 30px 25px;
            }

            .illustration-section img {
                max-width: 220px;
            }

            .login-section {
                padding: 35px 28px;
            }

            .login-title {
                font-size: 28px;
            }

            .form-input {
                padding: 12px 16px;
            }

            .login-button {
                padding: 12px;
            }

            .forgot-password a {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-section">
            <form class="login-form" method="POST" action="">
                <h1 class="login-title">Reset Password</h1>
                <p class="login-subtitle">Halo <?= htmlspecialchars($reset_username) ?>, silahkan buat password baru untuk akun Anda.</p>

                <?php if (!empty($error_message)) : ?>
                    <div class="error-message">
                        <?= htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success_message)) : ?>
                    <div class="success-message">
                        <?= htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label" for="newPassword">Password Baru</label>
                    <div class="password-container">
                        <input type="password" id="newPassword" name="newPassword" class="form-input" 
                            placeholder="Password Baru" required minlength="8">
                        <button type="button" class="password-toggle" onclick="togglePassword('newPassword')">
                            <i class="fa-regular fa-eye" id="toggleIcon1"></i>
                        </button>
                    </div>
                    <div class="password-length" id="passwordLength"></div>
                    <div class="password-requirements">
                        • Password harus minimal 8 karakter
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirmPassword">Konfirmasi Password</label>
                    <div class="password-container">
                        <input type="password" id="confirmPassword" name="confirmPassword" class="form-input" 
                            placeholder="Konfirmasi Password" required minlength="8">
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                            <i class="fa-regular fa-eye" id="toggleIcon2"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    <i class="fas fa-save"></i>
                    <span>Simpan</span>
                </button>
                
                <div class="forgot-password">
                    <a href="../auth/lupaPassword.php">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </form>
        </div>

        <div class="illustration-section">
            <img src="../assets/img/reset.svg" alt="Reset Password Illustration">
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggleIcon = fieldId === 'newPassword' ? 
                document.getElementById('toggleIcon1') : 
                document.getElementById('toggleIcon2');

            if (field.type === 'password') {
                field.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function checkPasswordLength(password) {
            const lengthDiv = document.getElementById('passwordLength');

            if (password.length === 0) {
                lengthDiv.textContent = '';
                lengthDiv.className = 'password-length';
            } else if (password.length < 8) {
                lengthDiv.textContent = `${password.length}/8 karakter (kurang ${8 - password.length})`;
                lengthDiv.className = 'password-length length-invalid';
            } else {
                lengthDiv.textContent = `${password.length} karakter ✓`;
                lengthDiv.className = 'password-length length-valid';
            }
        }

        document.getElementById('newPassword').addEventListener('input', function(e) {
            checkPasswordLength(e.target.value);
        });
    </script>
</body>

</html>

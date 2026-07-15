<?php
session_start();
include "../database/koneksi.php";

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Email dan password wajib diisi!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ? LIMIT 1");

        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();

                // Cek status verifikasi
                if ($row['verifikasi'] == '0') {
                    $error = "Akun Anda belum diaktifkan. Silakan hubungi administrator.";
                } elseif ($row['verifikasi'] == '2') {
                    $error = "Akun Anda tidak aktif. Silakan hubungi administrator.";
                } elseif (password_verify($password, $row['password'])) {
                    $_SESSION['admin_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['email'] = $row['email'];

                    // Simpan session ID ke database
                    $session_id = session_id();
                    $update_sql = "UPDATE admin SET last_activity = NOW(), session_id = ? WHERE id = ?";
                    $update_stmt = mysqli_prepare($conn, $update_sql);
                    mysqli_stmt_bind_param($update_stmt, 'si', $session_id, $row['id']);
                    mysqli_stmt_execute($update_stmt);

                    header('Location: ../admin/dashboard.php');
                    exit;
                } else {
                    $error = "Password salah!";
                }
            } else {
                $error = "Email tidak ditemukan!";
            }

            $stmt->close();
        } else {
            $error = "Error: " . $conn->error;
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
    <title>Login</title>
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
            left: -80px;
        }

        .illustration-section::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -70px;
            right: -70px;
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

        .input-icon-right {
            position: absolute;
            right: 18px;
            top: 70%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 16px;
            pointer-events: none;
            z-index: 2;
            transition: color 0.3s ease;
        }

        .form-group:focus-within .input-icon-right {
            color: #CB1E22;
        }

        .form-group input.form-input {
            padding-right: 48px;
        }

        .password-container {
            position: relative;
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

        .forgot-password {
            text-align: right;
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
            transform: rotate(15deg);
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

            .illustration-section {
                flex: 1;
                min-height: 280px;
                padding: 35px 30px;
            }

            .illustration-section img {
                max-width: 250px;
            }

            .login-section {
                flex: 1;
                padding: 40px 35px;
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
        <div class="illustration-section">
            <img src="../assets/img/login.svg" alt="Login Illustration">
        </div>

        <div class="login-section">
            <form class="login-form" method="POST" action="">
                <h1 class="login-title">Login</h1>
                <p class="login-subtitle">Silahkan masukkan email dan password Anda.</p>

                <?php if (!empty($error)) : ?>
                    <div class="error-message">
                        <?= htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <div class="form-group" style="position:relative;">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-input"
                        placeholder="Email" required
                        value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    <i class="fa-regular fa-envelope input-icon-right"></i>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="password-container">
                        <input type="password" id="password" name="password" class="form-input" placeholder="Password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="fa-regular fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" name="login" class="login-button">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login</span>
                </button>
                <div class="forgot-password">
                    <a href="../auth/lupaPassword.php">
                        <i class="fas fa-question-circle"></i>
                        Lupa Password?
                    </a>
                </div>
            </form>
        </div>
    </div>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html> 
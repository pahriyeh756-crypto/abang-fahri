<?php
// admin/register.php - Halaman Registrasi Admin
// Mulai sesi
session_start();

// Fungsi untuk menampilkan pesan dan redirect
function showMessage($msg, $type = 'danger', $redirect = '') {
    $_SESSION['message'] = ['text' => $msg, 'type' => $type];
    if ($redirect) {
        header('Location: ' . $redirect);
        exit();
    }
}

// Cek jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$message = '';
$message_type = '';

// Cek jika ada pesan dari session
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message']['text'];
    $message_type = $_SESSION['message']['type'];
    unset($_SESSION['message']);
}

// --- Koneksi Database ---
include '../koneksi.php';  // Gunakan koneksi.php yang sudah diupdate ke DB serkom_abangfahri

// Proses form registrasi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];

    // Validasi: Semua field wajib diisi
    if (empty($nama)) $errors[] = 'Nama wajib diisi!';
    if (empty($email)) $errors[] = 'Email wajib diisi!';
    if (empty($password)) $errors[] = 'Password wajib diisi!';
    if (empty($confirm_password)) $errors[] = 'Konfirmasi password wajib diisi!';

    // Validasi email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid!';

    // Validasi password minimal 6 karakter
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter!';

    // Validasi password sama dengan konfirmasi
    if ($password !== $confirm_password) $errors[] = 'Password dan konfirmasi tidak cocok!';

    if (empty($errors)) {
        // Cek email unik
        $check_sql = "SELECT id FROM admin WHERE email = ?";
        $check_stmt = $koneksi->prepare($check_sql);
        $check_stmt->bind_param('s', $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $errors[] = 'Email sudah terdaftar! Gunakan email lain.';
        } else {
            // Hash password dengan bcrypt (password_hash default)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert admin baru
            $insert_sql = "INSERT INTO admin (nama, email, password) VALUES (?, ?, ?)";
            $insert_stmt = $koneksi->prepare($insert_sql);
            $insert_stmt->bind_param('sss', $nama, $email, $hashed_password);

            if ($insert_stmt->execute()) {
                showMessage('Registrasi berhasil! Silakan login.', 'success', 'login.php');
            } else {
                $errors[] = 'Gagal menyimpan data: ' . $koneksi->error;
            }
        }
        $check_stmt->close();
    }

    if (!empty($errors)) {
        $message = implode('<br>', $errors);
        $message_type = 'danger';
    }
}

$koneksi->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registrasi - SMK Alfalah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #6c63ff;
            --secondary-color: #f0f2f5;
            --text-color: #333;
        }
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            padding: 20px;
            margin: 0;
        }
        .register-card {
            width: 100%;
            max-width: 420px;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #1a1818;
        }
        .logo-container { text-align: center; margin-bottom: 20px; }
        .logo-container svg { width: 60px; height: 60px; fill: #131212; }
        .register-card h2 { font-weight: 600; text-align: center; margin-bottom: 25px; color: #fff; }
        .form-control, .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #fff;
            border-radius: 8px;
            padding-left: 40px;
            padding-right: 40px;
        }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.7); }
        .form-control:focus { box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.3); }
        .input-group-text {
            position: absolute; z-index: 10; background: transparent; border: none;
            color: #fff; font-size: 1.1rem; left: 12px; top: 50%; transform: translateY(-50%);
        }
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .toggle-password {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            cursor: pointer; z-index: 10; color: rgba(7, 1, 1, 0.8); font-size: 1.2rem;
        }
        .toggle-password:hover { color: #111111; }
        .register-btn {
            background-color: #fff; color: var(--primary-color); border: none;
            padding: 12px; border-radius: 8px; font-weight: 600; transition: all 0.3s ease;
        }
        .register-btn:hover { background-color: #f8f9fa; color: #5a52d1; }
        .alert { border-radius: 8px; }
        .alert-danger { background-color: rgba(220, 53, 69, 0.3); border-color: rgba(220, 53, 69, 0.5); color: #fff; }
        .alert-success { background-color: rgba(40, 167, 69, 0.3); border-color: rgba(40, 167, 69, 0.5); color: #fff; }
        .login-link { text-align: center; margin-top: 20px; }
        .login-link a { color: #fff; text-decoration: none; font-weight: 500; }
        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="logo-container">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M12 3L1 9l4 2.18v6.32L12 21l7-3.5V11.18L23 9zM5 10.18l7 3.5 7-3.5-7-3.5-7 3.5zM6.6 12.54v3.13L11 18.23v-3.13z"/>
            </svg>
        </div>
        
        <h2>Registrasi Admin</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-<?= $message_type ?>"><?= $message ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-4">
                <label for="nama" class="form-label visually-hidden">Nama Lengkap</label>
                <div class="input-wrapper">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                </div>
            </div>
            <div class="mb-4">
                <label for="email" class="form-label visually-hidden">Email</label>
                <div class="input-wrapper">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email Admin" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label visually-hidden">Password</label>
                <div class="input-wrapper">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password (min 6 karakter)" required>
                    <span class="toggle-password" onclick="togglePassword('password')">
                        <i class="bi bi-eye-slash-fill" id="togglePasswordIcon"></i>
                    </span>
                </div>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label visually-hidden">Konfirmasi Password</label>
                <div class="input-wrapper">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Konfirmasi Password" required>
                    <span class="toggle-password" onclick="togglePassword('confirm_password')">
                        <i class="bi bi-eye-slash-fill" id="toggleConfirmIcon"></i>
                    </span>
                </div>
            </div>
            <button type="submit" class="btn register-btn w-100">Daftar Admin</button>
        </form>
        
        <div class="login-link">
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </div>
    </div>

    <script>
        // Toggle visibility password
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById('toggle' + (fieldId === 'password' ? 'Password' : 'Confirm') + 'Icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash-fill');
                icon.classList.add('bi-eye-fill');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-fill');
                icon.classList.add('bi-eye-slash-fill');
            }
        }

        // Validasi client-side tambahan
        document.querySelector('form').addEventListener('submit', function(e) {
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            if (pass.length < 6) {
                alert('Password minimal 6 karakter!');
                e.preventDefault();
            }
            if (pass !== confirm) {
                alert('Password dan konfirmasi tidak cocok!');
                e.preventDefault();
            }
        });
    </script>
</body>
</html>

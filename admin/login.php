<?php
// Mulai sesi
session_start();

// --- Pengaturan Koneksi Database ---
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'serkom_fahrijhon'; // Ganti dengan nama database Anda

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// ------------------------------------

$error = '';
// Cek jika form sudah di-submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil input dari form
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validasi dasar
    if (empty($email) || empty($password)) {
        $error = 'Email dan password tidak boleh kosong!';
    } else {
        // Buat query untuk mencocokkan email DAN password secara langsung
        // !! PERINGATAN: Query ini membandingkan password dalam bentuk teks biasa !!
        $sql = "SELECT id, email FROM users WHERE email = ? AND password = ?";
        
        // Gunakan prepared statement untuk mencegah SQL Injection
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        // Cek apakah query menemukan satu baris yang cocok
        if ($result->num_rows === 1) {
            // Jika cocok, ambil data user
            $user = $result->fetch_assoc();

            // Simpan informasi user ke dalam session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];

            // Arahkan ke halaman dashboard atau halaman utama admin
            header("Location: ./index.php");
            exit();
        } else {
            // Jika tidak ada baris yang cocok, berarti email atau password salah
            $error = 'Email atau password yang Anda masukkan salah!';
        }

        $stmt->close();
    }
}
$koneksi->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
        }

        /* Kartu Login dengan efek Glassmorphism */
        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-container svg {
            width: 60px;
            height: 60px;
            fill: #fff;
        }

        .login-card h2 {
            font-weight: 600;
            text-align: center;
            margin-bottom: 25px;
        }

        .form-control, .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #fff;
            border-radius: 8px;
            padding-left: 40px; /* Ruang untuk ikon */
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.3);
        }

        .input-group-text {
            position: absolute;
            z-index: 10;
            background: transparent;
            border: none;
            color: #fff;
            font-size: 1.1rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .login-btn {
            background-color: #fff;
            color: var(--primary-color);
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .login-btn:hover {
            background-color: #f0f0f0;
            color: #5a52d1;
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.3);
            border-color: rgba(220, 53, 69, 0.5);
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-container">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 3L1 9l4 2.18v6.32L12 21l7-3.5V11.18L23 9zM5 10.18l7 3.5 7-3.5-7-3.5-7 3.5zM6.6 12.54v3.13L11 18.23v-3.13z"/></svg>
        </div>
        
        <h2>Admin Login</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?= $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="login.php">
            <div class="mb-4">
                <label for="email" class="form-label visually-hidden">Email</label>
                <div class="input-wrapper">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                </div>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label visually-hidden">Password</label>
                <div class="input-wrapper">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                </div>
            </div>
            <button type="submit" class="btn login-btn w-100 mt-3">Login</button>
        </form>
    </div>

</body>
</html>


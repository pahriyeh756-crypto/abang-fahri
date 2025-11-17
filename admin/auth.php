<?php
// File ini akan dipanggil di setiap halaman admin yang butuh login
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

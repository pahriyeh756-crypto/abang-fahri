<?php
// Mendapatkan nama file saat ini untuk menandai menu aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h3>CMS Admin</h3>
    </div>
    <ul class="sidebar-menu">
        <li class="<?= ($current_page == 'index.php') ? 'active' : ''; ?>">
            <a href="index.php">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="<?= ($current_page == 'guru.php') ? 'active' : ''; ?>">
            <a href="guru.php">
                <i class="bi bi-people-fill"></i>
                <span>Kelola Guru</span>
            </a>
        </li>
        <li class="<?= ($current_page == 'statistik.php') ? 'active' : ''; ?>">
            <a href="statistik.php">
                <i class="bi bi-bar-chart-line-fill"></i>
                <span>Kelola Statistik</span>
            </a>
        </li>
        <li class="<?= ($current_page == 'berita.php') ? 'active' : ''; ?>">
            <a href="berita.php">
                <i class="bi bi-people-fill"></i>
                <span>Kelola Berita</span>
            </a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

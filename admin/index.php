
<?php require_once 'partials/header.php'; ?>

<div class="page-header">
    <h1>Dashboard</h1>
</div>

<div class="card p-4 border-0 shadow-sm">
    <div class="card-body">
        <h4 class="card-title">Selamat Datang, Admin!</h4>
        <p class="card-text text-muted">
            Anda berada di halaman utama Content Management System (CMS).
            Silakan gunakan menu di sidebar untuk mengelola konten website.
        </p>
        <hr>
        <div class="d-flex gap-2">
            <a href="guru.php" class="btn btn-primary">
                <i class="bi bi-people-fill me-2"></i>Kelola Guru
            </a>
            <a href="statistik.php" class="btn btn-outline-secondary">
                <i class="bi bi-bar-chart-line-fill me-2"></i>Kelola Statistik
            </a>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>

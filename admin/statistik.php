<?php
require_once 'partials/header.php';

// ... (logika PHP Anda dari file statistik.php sebelumnya diletakkan di sini) ...
// Proses update jumlah guru & karyawan
if (isset($_POST['update_guru_karyawan'])) {
    $jumlah = $_POST['jml_guru_karyawan'];
    $stmt = $koneksi->prepare("UPDATE jumlah_guru_karyawan SET jml_guru_karyawan=? WHERE id=1");
    $stmt->bind_param("i", $jumlah); $stmt->execute();
    echo "<script>window.location.href='statistik.php';</script>"; exit();
}
// Proses tambah data siswa
if (isset($_POST['tambah_siswa'])) {
    $angkatan = $_POST['angkatan']; $jumlah = $_POST['jml_siswa'];
    $stmt = $koneksi->prepare("INSERT INTO jumlah_siswa (angkatan, jml_siswa) VALUES (?, ?)");
    $stmt->bind_param("si", $angkatan, $jumlah); $stmt->execute();
    echo "<script>window.location.href='statistik.php';</script>"; exit();
}
// Proses hapus data siswa
if (isset($_GET['hapus_siswa'])) {
    $id = $_GET['hapus_siswa'];
    $stmt = $koneksi->prepare("DELETE FROM jumlah_siswa WHERE id=?");
    $stmt->bind_param("i", $id); $stmt->execute();
    echo "<script>window.location.href='statistik.php';</script>"; exit();
}

$data_guru_karyawan = $koneksi->query("SELECT * FROM jumlah_guru_karyawan WHERE id=1")->fetch_assoc();
$data_siswa = $koneksi->query("SELECT * FROM jumlah_siswa ORDER BY angkatan DESC");
?>

<div class="page-header">
    <h1>Kelola Statistik</h1>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Total Guru & Karyawan</h5></div>
            <div class="card-body">
                <form method="POST" action="statistik.php">
                    <div class="mb-3">
                        <label for="jml_guru_karyawan" class="form-label">Jumlah Saat Ini</label>
                        <input type="number" class="form-control" name="jml_guru_karyawan" value="<?= htmlspecialchars($data_guru_karyawan['jml_guru_karyawan']) ?>" required>
                    </div>
                    <button type="submit" name="update_guru_karyawan" class="btn btn-primary"><i class="bi bi-arrow-repeat me-2"></i>Update</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Jumlah Siswa per Angkatan</h5></div>
            <div class="card-body">
                <form method="POST" action="statistik.php" class="mb-4 pb-3 border-bottom">
                    <div class="row g-2 align-items-end">
                        <div class="col">
                            <label class="form-label">Angkatan</label>
                            <input type="text" class="form-control" name="angkatan" placeholder="e.g., 2024/2025" required>
                        </div>
                        <div class="col">
                            <label class="form-label">Jumlah Siswa</label>
                            <input type="number" class="form-control" name="jml_siswa" placeholder="e.g., 150" required>
                        </div>
                        <div class="col-auto">
                            <button type="submit" name="tambah_siswa" class="btn btn-success"><i class="bi bi-plus-circle me-2"></i>Tambah</button>
                        </div>
                    </div>
                </form>
                
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead><tr><th>Angkatan</th><th>Jumlah</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php while ($row = $data_siswa->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['angkatan']) ?></td>
                                <td><?= htmlspecialchars($row['jml_siswa']) ?></td>
                                <td>
                                    <a href="statistik.php?hapus_siswa=<?= $row['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>

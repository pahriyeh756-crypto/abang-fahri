<?php
require_once 'partials/header.php';

// Semua logika PHP untuk proses data (tambah, edit, hapus) tetap sama.
// ... (logika PHP Anda dari file guru.php sebelumnya diletakkan di sini) ...
// Proses Tambah & Edit Data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $id = $_POST['id'];
    $foto_lama = $_POST['foto_lama'];
    
    $foto = $foto_lama;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "../uploads/";
        $nama_file = time() . '_' . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $nama_file;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if(!empty($foto_lama) && file_exists($target_dir . $foto_lama)){ unlink($target_dir . $foto_lama); }
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) { $foto = $nama_file; }
    }

    if (empty($id)) {
        $stmt = $koneksi->prepare("INSERT INTO guru (nama, jabatan, foto) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $jabatan, $foto);
    } else {
        $stmt = $koneksi->prepare("UPDATE guru SET nama=?, jabatan=?, foto=? WHERE id=?");
        $stmt->bind_param("sssi", $nama, $jabatan, $foto, $id);
    }
    $stmt->execute();
    echo "<script>window.location.href='guru.php';</script>"; exit();
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $koneksi->prepare("SELECT foto FROM guru WHERE id=?");
    $stmt->bind_param("i", $id); $stmt->execute(); $result = $stmt->get_result(); $row = $result->fetch_assoc();
    if($row && !empty($row['foto']) && file_exists("../uploads/" . $row['foto'])){ unlink("../uploads/" . $row['foto']); }
    $stmt = $koneksi->prepare("DELETE FROM guru WHERE id=?");
    $stmt->bind_param("i", $id); $stmt->execute();
    echo "<script>window.location.href='guru.php';</script>"; exit();
}
$hasil = $koneksi->query("SELECT * FROM guru ORDER BY id DESC");
$edit_data = ['id' => '', 'nama' => '', 'jabatan' => '', 'foto' => ''];
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $koneksi->prepare("SELECT * FROM guru WHERE id=?");
    $stmt->bind_param("i", $id); $stmt->execute(); $result = $stmt->get_result();
    $edit_data = $result->fetch_assoc();
}
?>

<div class="page-header">
    <h1>Kelola Data Guru</h1>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><?= empty($edit_data['id']) ? 'Tambah Guru Baru' : 'Edit Data Guru' ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="guru.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($edit_data['id']) ?>">
                    <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($edit_data['foto']) ?>">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($edit_data['nama']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="jabatan" class="form-label">Jabatan</label>
                        <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?= htmlspecialchars($edit_data['jabatan']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        <?php if (!empty($edit_data['foto'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($edit_data['foto']) ?>" width="100" class="img-thumbnail mt-2">
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Simpan</button>
                    <?php if (!empty($edit_data['id'])): ?>
                        <a href="guru.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $hasil->fetch_assoc()): ?>
                            <tr>
                                <td><img src="../uploads/<?= htmlspecialchars($row['foto']) ?>" width="60" class="rounded"></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['jabatan']) ?></td>
                                <td>
                                    <a href="guru.php?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <a href="guru.php?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')" title="Hapus"><i class="bi bi-trash-fill"></i></a>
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

<?php
require_once 'partials/header.php';

// Proses Tambah & Edit Berita
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $isi = $_POST['isi'];
    $gambar_lama = $_POST['gambar_lama'];

    $gambar = $gambar_lama;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../uploads/";
        $nama_file = time() . '_' . basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $nama_file;

        if (!empty($gambar_lama) && file_exists($target_dir . $gambar_lama)) {
            unlink($target_dir . $gambar_lama);
        }

        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $gambar = $nama_file;
        }
    }

    if (empty($id)) {
        $stmt = $koneksi->prepare("INSERT INTO berita (gambar, judul, kategori, isi, tanggal) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $gambar, $judul, $kategori, $isi);
    } else {
        $stmt = $koneksi->prepare("UPDATE berita SET gambar=?, judul=?, kategori=?, isi=? WHERE id=?");
        $stmt->bind_param("ssssi", $gambar, $judul, $kategori, $isi, $id);
    }
    $stmt->execute();
    echo "<script>window.location.href='berita.php';</script>"; exit();
}

// Proses Hapus Berita
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $koneksi->prepare("SELECT gambar FROM berita WHERE id=?");
    $stmt->bind_param("i", $id); $stmt->execute(); $result = $stmt->get_result(); $row = $result->fetch_assoc();
    if ($row && !empty($row['gambar']) && file_exists("../uploads/" . $row['gambar'])) {
        unlink("../uploads/" . $row['gambar']);
    }

    $stmt = $koneksi->prepare("DELETE FROM berita WHERE id=?");
    $stmt->bind_param("i", $id); $stmt->execute();
    echo "<script>window.location.href='berita.php';</script>"; exit();
}

// Ambil semua data berita
$hasil = $koneksi->query("SELECT * FROM berita ORDER BY id DESC");

// Ambil data untuk form edit jika ada
$edit_data = ['id' => '', 'gambar' => '', 'judul' => '', 'kategori' => '', 'isi' => ''];
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $koneksi->prepare("SELECT * FROM berita WHERE id=?");
    $stmt->bind_param("i", $id); $stmt->execute(); $result = $stmt->get_result();
    $edit_data = $result->fetch_assoc();
}
?>

<div class="page-header">
    <h1>Kelola Berita</h1>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><?= empty($edit_data['id']) ? 'Tambah Berita Baru' : 'Edit Berita' ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="berita.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($edit_data['id']) ?>">
                    <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($edit_data['gambar']) ?>">
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="judul" name="judul" value="<?= htmlspecialchars($edit_data['judul']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="kategori" name="kategori" value="<?= htmlspecialchars($edit_data['kategori']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="isi" class="form-label">Isi</label>
                        <textarea class="form-control" id="isi" name="isi" rows="5" required><?= htmlspecialchars($edit_data['isi']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                        <?php if (!empty($edit_data['gambar'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($edit_data['gambar']) ?>" width="100" class="img-thumbnail mt-2">
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Simpan</button>
                    <?php if (!empty($edit_data['id'])): ?>
                        <a href="berita.php" class="btn btn-secondary">Batal</a>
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
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $hasil->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($row['gambar'])): ?>
                                        <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" width="60" class="rounded">
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['judul']) ?></td>
                                <td><?= htmlspecialchars($row['kategori']) ?></td>
                                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                                <td>
                                    <a href="berita.php?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <a href="berita.php?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')" title="Hapus"><i class="bi bi-trash-fill"></i></a>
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

<?php
include '../config.php';
requireAdmin(); // Hanya admin yang bisa akses

$id = cleanInput($_GET['id']);

// Get gudang data
$query = "SELECT * FROM gudang WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$gudang = mysqli_fetch_assoc($result);

if (!$gudang) {
    setMessage('error', 'Gudang tidak ditemukan!');
    header("Location: ../gudang");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = cleanInput($_POST['kode']);
    $nama = cleanInput($_POST['nama']);
    $golongan = cleanInput($_POST['golongan']);
    $lokasi = cleanInput($_POST['lokasi']);
    $kapasitas = cleanInput($_POST['kapasitas']);
    $keterangan = cleanInput($_POST['keterangan']);

    // Validasi kode unik (kecuali untuk dirinya sendiri)
    $cek_kode = mysqli_query($conn, "SELECT id FROM gudang WHERE kode = '$kode' AND id != '$id'");
    if (mysqli_num_rows($cek_kode) > 0) {
        $error = "Kode gudang sudah digunakan oleh gudang lain, silakan gunakan kode lain.";
    }

    if (!isset($error)) {
        $query = "UPDATE gudang SET kode='$kode', nama='$nama', golongan='$golongan', lokasi='$lokasi', kapasitas='$kapasitas', keterangan='$keterangan' WHERE id='$id'";

        if (mysqli_query($conn, $query)) {
            setMessage('success', 'Gudang berhasil diupdate!');
            header("Location: ../gudang");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Farm - Edit Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .required::after {
            content: " *";
            color: red;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Edit Gudang</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="kode" class="form-label required">Kode Gudang</label>
                                <input type="text" class="form-control" id="kode" name="kode" value="<?php echo $gudang['kode']; ?>" required readonly>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label required">Nama Gudang</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $gudang['nama']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="golongan" class="form-label required">Golongan</label>
                                <input type="text" class="form-control" id="golongan" name="golongan" value="<?php echo $gudang['golongan']; ?>" required>
                                <div class="form-text">Golongan gudang (misal: A, B, C)</div>
                            </div>
                            <div class="mb-3">
                                <label for="lokasi" class="form-label required">Lokasi</label>
                                <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo $gudang['lokasi']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="kapasitas" class="form-label required">Kapasitas</label>
                                <input type="number" class="form-control" id="kapasitas" name="kapasitas" value="<?php echo $gudang['kapasitas']; ?>" required min="1">
                            </div>
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Keterangan tambahan tentang gudang" maxlength="150"><?php echo htmlspecialchars($gudang['keterangan']); ?></textarea>
                                <div class="form-text">Maksimal 150 karakter</div>
                            </div>
                            <div class="mt-4 border-top pt-3">
                                <div class="d-flex justify-content-between">
                                    <a href="../gudang" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-warning">Update Gudang</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
// Validasi form edit
document.querySelector('form').addEventListener('submit', function(e) {
    const keterangan = document.getElementById('keterangan').value;
    if (keterangan.length > 150) {
        e.preventDefault();
        alert('Keterangan maksimal 150 karakter!');
        return false;
    }
});
</html>
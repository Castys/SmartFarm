<?php
include '../config.php';
requireAdmin(); // Hanya admin yang bisa akses

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = cleanInput($_POST['kode']);
    $nama = cleanInput($_POST['nama']);
    $golongan = cleanInput($_POST['golongan']);
    $lokasi = cleanInput($_POST['lokasi']);
    $kapasitas = cleanInput($_POST['kapasitas']);
    $keterangan = cleanInput($_POST['keterangan']);

    // Validasi kode unik
    $cek_kode = mysqli_query($conn, "SELECT id FROM gudang WHERE kode = '$kode'");
    if (mysqli_num_rows($cek_kode) > 0) {
        $error = "Kode gudang sudah digunakan, silakan gunakan kode lain.";
    }

    if (!isset($error)) {
        $query = "INSERT INTO gudang (kode, nama, golongan, lokasi, kapasitas, keterangan) VALUES ('$kode', '$nama', '$golongan', '$lokasi', '$kapasitas', '$keterangan')";

        if (mysqli_query($conn, $query)) {
            setMessage('success', 'Gudang berhasil ditambahkan!');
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
    <title>Smart Farm - Tambah Gudang</title>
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
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Tambah Gudang</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" id="formTambahGudang">
                            <div class="mb-3">
                                <label for="kode" class="form-label required">Kode Gudang</label>
                                <input type="text" class="form-control" id="kode" name="kode" required
                                       placeholder="Contoh: G001">
                                <div class="form-text">Kode unik untuk gudang</div>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label required">Nama Gudang</label>
                                <input type="text" class="form-control" id="nama" name="nama" required
                                       placeholder="Contoh: Gudang Utama">
                            </div>
                            <div class="mb-3">
                                <label for="golongan" class="form-label required">Golongan</label>
                                <input type="text" class="form-control" id="golongan" name="golongan" required
                                       placeholder="Contoh: A, B, C">
                                <div class="form-text">Golongan gudang (misal: A, B, C)</div>
                            </div>
                            <div class="mb-3">
                                <label for="lokasi" class="form-label required">Lokasi</label>
                                <input type="text" class="form-control" id="lokasi" name="lokasi" required
                                       placeholder="Contoh: Jakarta Pusat">
                            </div>
                            <div class="mb-3">
                                <label for="kapasitas" class="form-label required">Kapasitas</label>
                                <input type="number" class="form-control" id="kapasitas" name="kapasitas" required
                                       min="1" placeholder="Contoh: 1000">
                                <div class="form-text">Kapasitas maksimal gudang dalam unit</div>
                            </div>
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Keterangan tambahan tentang gudang" maxlength="150"></textarea>
                                <div class="form-text">Maksimal 150 karakter</div>
                            </div>
                            <div class="mt-4 border-top pt-3">
                                <div class="d-flex justify-content-between">
                                    <a href="../gudang" class="btn btn-secondary">Kembali</a>
                                    <button type="submit" class="btn btn-success">Simpan Gudang</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validasi form
        document.getElementById('formTambahGudang').addEventListener('submit', function(e) {
            const kapasitas = document.getElementById('kapasitas').value;
            const keterangan = document.getElementById('keterangan').value;
            if (kapasitas < 1) {
                e.preventDefault();
                alert('Kapasitas harus lebih dari 0!');
                return false;
            }
            if (keterangan.length > 150) {
                e.preventDefault();
                alert('Keterangan maksimal 150 karakter!');
                return false;
            }
        });
    </script>
</body>
</html>
<?php
include '../config.php';
requireAdmin(); // Hanya admin yang bisa akses

$id = cleanInput($_GET['id']);

// Query untuk mendapatkan data gudang
$query_gudang = "SELECT * FROM gudang ORDER BY nama";
$result_gudang = mysqli_query($conn, $query_gudang);

// Get product data
$query = "SELECT * FROM produk WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    setMessage('error', 'Produk tidak ditemukan!');
    header("Location: produk.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = cleanInput($_POST['kode']);
    $nama = cleanInput($_POST['nama']);
    $satuan = cleanInput($_POST['satuan']);
    $harga = cleanInput($_POST['harga']);
    $stok = cleanInput($_POST['stok']);
    $gudang_id = cleanInput($_POST['gudang_id']);

    // Validasi kode unik (kecuali untuk dirinya sendiri)
    $cek_kode = mysqli_query($conn, "SELECT id FROM produk WHERE kode = '$kode' AND id != '$id'");
    if (mysqli_num_rows($cek_kode) > 0) {
        $error = "Kode produk sudah digunakan oleh produk lain, silakan gunakan kode lain.";
    }

    $gambar = $produk['gambar']; // keep existing image

    // Handle upload gambar baru
    if (!isset($error) && isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB
        $file_type = $_FILES['gambar']['type'];
        $file_size = $_FILES['gambar']['size'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $target_dir = __DIR__ . '/assetc/images/produk/';
        if (!in_array($file_type, $allowed_types)) {
            $error = 'Format gambar harus JPG, PNG, atau GIF.';
        } elseif ($file_size > $max_size) {
            $error = 'Ukuran gambar maksimal 2MB.';
        } else {
            $new_name = uniqid('produk_', true) . '.' . $file_ext;
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            if (move_uploaded_file($file_tmp, $target_dir . $new_name)) {
                // Hapus gambar lama jika bukan default
                if ($gambar != 'default.jpg') {
                    $old_path = $target_dir . $gambar;
                    if (file_exists($old_path)) {
                        unlink($old_path);
                    }
                }
                $gambar = $new_name;
            } else {
                $error = 'Gagal mengupload gambar.';
            }
        }
    }

    if (!isset($error)) {
        $query = "UPDATE produk SET 
                    kode='$kode', 
                    nama='$nama', 
                    satuan='$satuan', 
                    harga='$harga', 
                    stok='$stok', 
                    gudang_id='$gudang_id', 
                    gambar='$gambar' 
                  WHERE id='$id'";

        if (mysqli_query($conn, $query)) {
            setMessage('success', 'Produk berhasil diupdate!');
            header("Location: ../produk");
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
    <title>Smart Farm - Edit Produk</title>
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
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Edit Produk</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data" id="formEditProduk">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kode" class="form-label required">Kode Produk</label>
                                        <input type="text" class="form-control" id="kode" name="kode" 
                                               value="<?php echo $produk['kode']; ?>" required readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama" class="form-label required">Nama Produk</label>
                                        <input type="text" class="form-control" id="nama" name="nama" 
                                               value="<?php echo $produk['nama']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="satuan" class="form-label required">Satuan</label>
                                        <select class="form-select" id="satuan" name="satuan" required>
                                            <option value="">Pilih Satuan</option>
                                            <option value="Unit" <?php echo $produk['satuan'] == 'Unit' ? 'selected' : ''; ?>>Unit</option>
                                            <option value="Pcs" <?php echo $produk['satuan'] == 'Pcs' ? 'selected' : ''; ?>>Pcs</option>
                                            <option value="Set" <?php echo $produk['satuan'] == 'Set' ? 'selected' : ''; ?>>Set</option>
                                            <option value="Pack" <?php echo $produk['satuan'] == 'Pack' ? 'selected' : ''; ?>>Pack</option>
                                            <option value="Box" <?php echo $produk['satuan'] == 'Box' ? 'selected' : ''; ?>>Box</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="harga" class="form-label required">Harga (Rp)</label>
                                        <input type="number" class="form-control" id="harga" name="harga" 
                                               value="<?php echo $produk['harga']; ?>" required min="0">
                                    </div>
                                    <div class="mb-3">
                                        <label for="stok" class="form-label required">Stok</label>
                                        <input type="number" class="form-control" id="stok" name="stok" 
                                               value="<?php echo $produk['stok']; ?>" required min="0">
                                    </div>
                                    <div class="mb-3">
                                        <label for="gudang_id" class="form-label required">Gudang</label>
                                        <select class="form-select" id="gudang_id" name="gudang_id" required>
                                            <option value="">Pilih Gudang</option>
                                            <?php 
                                            // Reset pointer result gudang
                                            mysqli_data_seek($result_gudang, 0);
                                            while($gudang = mysqli_fetch_assoc($result_gudang)): 
                                            ?>
                                            <option value="<?php echo $gudang['id']; ?>" 
                                                <?php echo $produk['gudang_id'] == $gudang['id'] ? 'selected' : ''; ?>>
                                                <?php echo $gudang['nama']; ?> - <?php echo $gudang['lokasi']; ?>
                                            </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="gambar" class="form-label">Gambar Produk</label>
                                        <?php if ($produk['gambar'] && $produk['gambar'] != 'default.jpg'): ?>
                                        <div class="mb-2">
                                            <img src="assetc/images/produk/<?php echo $produk['gambar']; ?>" 
                                                 alt="Gambar Produk" style="max-width: 150px; max-height: 150px;" 
                                                 class="img-thumbnail" id="currentImage">
                                            <div class="form-text">Gambar saat ini</div>
                                        </div>
                                        <?php endif; ?>
                                        <input type="file" class="form-control" id="gambar" name="gambar" 
                                               accept="image/*" onchange="previewImage(this)">
                                        <div class="form-text">Biarkan kosong jika tidak ingin mengubah gambar</div>
                                        <div id="imagePreview" class="mt-2" style="display:none;">
                                            <img id="preview" src="#" alt="Preview Gambar Baru" 
                                                 style="max-width: 150px; max-height: 150px;" class="img-thumbnail">
                                            <div class="form-text text-warning">Preview gambar baru</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 border-top pt-3">
                                <div class="d-flex justify-content-between">
                                    <a href="../produk" class="btn btn-secondary">
                                        Kembali
                                    </a>
                                    <button type="submit" class="btn btn-warning">
                                        Update Produk
                                    </button>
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
        // Preview image sebelum upload
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const imagePreview = document.getElementById('imagePreview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                imagePreview.style.display = 'none';
            }
        }

        // Validasi form
        document.getElementById('formEditProduk').addEventListener('submit', function(e) {
            const harga = document.getElementById('harga').value;
            const stok = document.getElementById('stok').value;
            
            if (harga < 0 || stok < 0) {
                e.preventDefault();
                alert('Harga dan stok tidak boleh negatif!');
                return false;
            }
        });
    </script>
</body>
</html>
<?php
include '../config.php';
requireAdmin(); // Hanya admin yang bisa akses

// Query untuk mendapatkan data gudang
$query_gudang = "SELECT * FROM gudang ORDER BY nama";
$result_gudang = mysqli_query($conn, $query_gudang);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = cleanInput($_POST['kode']);
    $nama = cleanInput($_POST['nama']);
    $satuan = cleanInput($_POST['satuan']);
    $harga = cleanInput($_POST['harga']);
    $stok = cleanInput($_POST['stok']);
    $gudang_id = cleanInput($_POST['gudang_id']);

    // Validasi kode unik
    $cek_kode = mysqli_query($conn, "SELECT id FROM produk WHERE kode = '$kode'");
    if (mysqli_num_rows($cek_kode) > 0) {
        $error = "Kode produk sudah digunakan, silakan gunakan kode lain.";
    }

    // Handle upload gambar
    $gambar = 'default.jpg'; // default image
    if (!isset($error) && isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_result = uploadGambar($_FILES['gambar']);
        if (isset($upload_result['success'])) {
            $gambar = $upload_result['success'];
        } else {
            $error = $upload_result['error'];
        }
    }

    if (!isset($error)) {
        $query = "INSERT INTO produk (kode, nama, satuan, harga, stok, gudang_id, gambar) 
                  VALUES ('$kode', '$nama', '$satuan', '$harga', '$stok', '$gudang_id', '$gambar')";

        if (mysqli_query($conn, $query)) {
            setMessage('success', 'Produk berhasil ditambahkan!');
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
    <title>Smart Farm - Tambah Produk</title>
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
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Tambah Produk Baru</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data" id="formTambahProduk">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kode" class="form-label required">Kode Produk</label>
                                        <input type="text" class="form-control" id="kode" name="kode" required 
                                               placeholder="Contoh: SF001">
                                        <div class="form-text">Kode unik untuk produk</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama" class="form-label required">Nama Produk</label>
                                        <input type="text" class="form-control" id="nama" name="nama" required
                                               placeholder="Contoh: Smart Irrigation System">
                                    </div>
                                    <div class="mb-3">
                                        <label for="satuan" class="form-label required">Satuan</label>
                                        <select class="form-select" id="satuan" name="satuan" required>
                                            <option value="">Pilih Satuan</option>
                                            <option value="Unit">Unit</option>
                                            <option value="Pcs">Pcs</option>
                                            <option value="Set">Set</option>
                                            <option value="Pack">Pack</option>
                                            <option value="Box">Box</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="harga" class="form-label required">Harga (Rp)</label>
                                        <input type="number" class="form-control" id="harga" name="harga" required
                                               min="0" placeholder="Contoh: 1250000">
                                        <div class="form-text">Harga dalam Rupiah</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="stok" class="form-label required">Stok Awal</label>
                                        <input type="number" class="form-control" id="stok" name="stok" required
                                               min="0" value="0" placeholder="Jumlah stok awal">
                                    </div>
                                    <div class="mb-3">
                                        <label for="gudang_id" class="form-label required">Gudang</label>
                                        <select class="form-select" id="gudang_id" name="gudang_id" required>
                                            <option value="">Pilih Gudang</option>
                                            <?php while($gudang = mysqli_fetch_assoc($result_gudang)): ?>
                                            <option value="<?php echo $gudang['id']; ?>">
                                                <?php echo $gudang['nama']; ?> - <?php echo $gudang['lokasi']; ?>
                                            </option>
                                            <?php endwhile; ?>
                                        </select>
                                        <div class="form-text">Pilih gudang tempat produk disimpan</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="gambar" class="form-label">Gambar Produk</label>
                                        <input type="file" class="form-control" id="gambar" name="gambar" 
                                               accept="image/*" onchange="previewImage(this)">
                                        <div class="form-text">Format: JPG, PNG, GIF (Max 2MB)</div>
                                        <div id="imagePreview" class="mt-2" style="display:none;">
                                            <img id="preview" src="#" alt="Preview Gambar" style="max-width: 200px; max-height: 200px;" class="img-thumbnail">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 border-top pt-3">
                                <div class="d-flex justify-content-between">
                                    <a href="../produk" class="btn btn-secondary">
                                        Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        Simpan Produk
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
        document.getElementById('formTambahProduk').addEventListener('submit', function(e) {
            const kode = document.getElementById('kode').value;
            const nama = document.getElementById('nama').value;
            const harga = document.getElementById('harga').value;
            const stok = document.getElementById('stok').value;
            
            if (!kode || !nama || !harga || !stok) {
                e.preventDefault();
                alert('Harap lengkapi semua field yang wajib diisi!');
                return false;
            }
            
            if (harga < 0 || stok < 0) {
                e.preventDefault();
                alert('Harga dan stok tidak boleh negatif!');
                return false;
            }
        });
    </script>
</body>
</html>
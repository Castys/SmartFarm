<?php
include '../config.php';

requireLogin();
$title = 'Produk';

// Handle delete produk (hanya admin)
if (isset($_GET['delete']) && isAdmin()) {
    $id = cleanInput($_GET['delete']);
    
    // Get gambar produk sebelum delete
    $query_select = "SELECT gambar FROM produk WHERE id = '$id'";
    $result_select = mysqli_query($conn, $query_select);
    $produk = mysqli_fetch_assoc($result_select);
    
    $query = "DELETE FROM produk WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        // Hapus file gambar jika ada
        if ($produk['gambar'] && $produk['gambar'] != 'default.jpg') {
            hapusGambar($produk['gambar']);
        }
        setMessage('success', 'Produk berhasil dihapus!');
    } else {
        setMessage('error', 'Gagal menghapus produk!');
    }
    header("Location: index.php");
    exit();
}


// Pagination setup
$per_page = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// Total data
$total_query = "SELECT COUNT(*) as total FROM produk";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $per_page);

// Query untuk mendapatkan data produk dengan join gudang (pagination)
$query = "SELECT p.*, g.nama as nama_gudang, g.lokasi as lokasi_gudang 
          FROM produk p 
          LEFT JOIN gudang g ON p.gudang_id = g.id 
          ORDER BY p.nama
          LIMIT $per_page OFFSET $offset";
$result = mysqli_query($conn, $query);

$message = getMessage();
?>
<?php
include '../components/header.php';
include '../components/sidebar.php';
?>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex pb-4 px-4 justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2>Management Produk</h2>
                    <?php if (isAdmin()): ?>
                    <a href="tambah.php" class="btn btn-primary">+ Tambah Produk</a>
                    <?php endif; ?>
                </div>

                <!-- Pesan -->
                <?php if ($message): ?>
                <div class="alert alert-<?php echo $message['type'] == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <?php echo $message['text']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Info Hak Akses -->
                <?php if (!isAdmin()): ?>
                <div class="alert alert-info">
                    <strong>Info:</strong> Anda login sebagai Farmer. Anda hanya dapat melihat data produk.
                </div>
                <?php endif; ?>

                <!-- Tabel Produk -->
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text">Show</span>
                                    <select class="form-select" id="entries">
                                        <option>10</option>
                                        <option>25</option>
                                        <option>50</option>
                                        <option>100</option>
                                    </select>
                                    <span class="input-group-text">entries</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Search..." id="searchInput">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Satuan</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Gudang</th>
                                        <th>Gambar</th>
                                        <?php if (isAdmin()): ?>
                                        <th>Aksi</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $row['kode']; ?></td>
                                        <td><?php echo $row['nama']; ?></td>
                                        <td><?php echo $row['satuan']; ?></td>
                                        <td><?php echo formatRupiah($row['harga']); ?></td>
                                        <td><?php echo $row['stok']; ?></td>
                                        <td>
                                            <?php if ($row['nama_gudang']): ?>
                                                <span class="badge bg-info" title="<?php echo $row['lokasi_gudang']; ?>">
                                                    <?php echo $row['nama_gudang']; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['gambar'] && $row['gambar'] != 'default.jpg'): ?>
                                                <img src="assetc/images/produk/<?php echo $row['gambar']; ?>" alt="Gambar Produk" style="width: 50px; height: 50px; object-fit: cover;" class="img-thumbnail">
                                            <?php else: ?>
                                                <span class="text-muted">No Image</span>
                                            <?php endif; ?>
                                        </td>
                                        <?php if (isAdmin()): ?>
                                        <td>
                                            <div class="action-vertical-btns">
                                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning btn-action-table mb-2">Edit</a>
                                                    <a href="javascript:void(0)" data-href="index.php?delete=<?php echo $row['id']; ?>" data-nama="<?php echo htmlspecialchars($row['nama'], ENT_QUOTES); ?>" class="btn btn-sm btn-danger btn-action-table js-hapus-produk">Hapus</a>
                                            </div>
                                        </td>
                                        <?php endif; ?>
                                    </tr>
                                    <?php endwhile; ?>
                                                                </tbody>
                                                        </table>
                                                </div>
                                                <!-- Pagination -->
                                                <nav aria-label="Page navigation">
                                                    <ul class="pagination justify-content-center">
                                                        <?php if ($page > 1): ?>
                                                            <li class="page-item"><a class="page-link" href="?page=<?php echo $page-1; ?>">&laquo; Prev</a></li>
                                                        <?php endif; ?>
                                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                                            <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                                                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                                            </li>
                                                        <?php endfor; ?>
                                                        <?php if ($page < $total_pages): ?>
                                                            <li class="page-item"><a class="page-link" href="?page=<?php echo $page+1; ?>">Next &raquo;</a></li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </nav>
                                        </div>
                                </div>
                        </main>
<?php
include '../components/footer.php';
?>
<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/script.js"></script>
<script>
// SweetAlert for flash message only
<?php if ($message): ?>
Swal.fire({
    icon: '<?php echo $message['type'] == 'success' ? 'success' : 'error'; ?>',
    title: '<?php echo $message['type'] == 'success' ? 'Berhasil!' : 'Gagal!'; ?>',
    text: '<?php echo addslashes($message['text']); ?>',
    timer: 2000,
    showConfirmButton: false
});
<?php endif; ?>
</script>
<?php
// Halaman manajemen gudang
// Menampilkan daftar gudang beserta jumlah produk, fitur tambah/edit/hapus
// Kolom golongan sudah terintegrasi sesuai perubahan database
include '../config.php';
requireAdmin(); // Hanya admin yang bisa akses
$title = 'Gudang';

// Handle delete gudang
if (isset($_GET['delete'])) {
    $id = cleanInput($_GET['delete']);
    
    // Cek apakah gudang digunakan oleh produk
    $check_query = "SELECT COUNT(*) as jumlah FROM produk WHERE gudang_id = '$id'";
    $check_result = mysqli_query($conn, $check_query);
    $check_data = mysqli_fetch_assoc($check_result);
    
    if ($check_data['jumlah'] > 0) {
        setMessage('error', 'Gudang tidak dapat dihapus karena masih digunakan oleh produk!');
    } else {
        $query = "DELETE FROM gudang WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            setMessage('success', 'Gudang berhasil dihapus!');
        } else {
            setMessage('error', 'Gagal menghapus gudang!');
        }
    }
    header("Location: ../gudang");
    exit();
}


// Pagination setup
$per_page = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// Total data
$total_query = "SELECT COUNT(*) as total FROM gudang";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $per_page);

// Query untuk mendapatkan data gudang dengan jumlah produk (pagination)
$query = "SELECT g.*, COUNT(p.id) as jumlah_produk 
          FROM gudang g 
          LEFT JOIN produk p ON g.id = p.gudang_id 
          GROUP BY g.id 
          ORDER BY g.nama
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
                    <h2>Management Gudang</h2>
                    <a href="tambah.php" class="btn btn-primary">+ Tambah Gudang</a>
                </div>

                <!-- Pesan -->
                <?php if ($message): ?>
                <div class="alert alert-<?php echo $message['type'] == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <?php echo $message['text']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Tabel Gudang -->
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
                                        <th>Golongan</th>
                                        <th>Lokasi</th>
                                        <th>Kapasitas</th>
                                        <th>Keterangan</th>
                                        <th>Jumlah Produk</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $row['kode']; ?></td>
                                        <td><?php echo $row['nama']; ?></td>
                                        <td><?php echo $row['golongan']; ?></td>
                                        <td><?php echo $row['lokasi']; ?></td>
                                        <td><?php echo $row['kapasitas']; ?></td>
                                        <td><span class="fs-6"><?php echo strlen($row['keterangan']) > 150 ? htmlspecialchars(substr($row['keterangan'],0,150)).'...' : htmlspecialchars($row['keterangan']); ?></span></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['jumlah_produk'] > 0 ? 'success' : 'secondary'; ?>">
                                                <?php echo $row['jumlah_produk']; ?> Produk
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-vertical-btns">
                                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning btn-action-table">Edit</a>
                                                <a href="index.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger btn-action-table js-hapus-produk" data-nama="<?php echo htmlspecialchars($row['nama']); ?>">Hapus</a>
                                            </div>
                                        </td>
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
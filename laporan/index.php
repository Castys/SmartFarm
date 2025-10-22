<?php
include '../config.php';
requireLogin();
$title = 'Laporan';

// Handle filter laporan
$jenis_laporan = $_POST['jenis_laporan'] ?? 'produk';
$tanggal_awal = $_POST['tanggal_awal'] ?? '';
$tanggal_akhir = $_POST['tanggal_akhir'] ?? '';

// Query berdasarkan jenis laporan
if ($jenis_laporan == 'gudang') {
    // Laporan Gudang
    $query = "SELECT 
                g.kode,
                g.nama,
                g.lokasi,
                g.kapasitas,
                COUNT(p.id) as jumlah_produk,
                COALESCE(SUM(p.stok), 0) as total_stok
            FROM gudang g
            LEFT JOIN produk p ON g.id = p.gudang_id
            GROUP BY g.id
            ORDER BY g.nama";
    
} else {
    // Laporan Produk (default)
    $query = "SELECT 
                p.kode,
                p.nama,
                p.satuan,
                p.harga,
                p.stok as total_stok,
                (p.harga * p.stok) as total_nilai,
                g.nama as nama_gudang
            FROM produk p
            LEFT JOIN gudang g ON p.gudang_id = g.id
            ORDER BY p.nama";
}


// Pagination setup
$per_page = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// Hitung total data
$total_query = ($jenis_laporan == 'gudang') ?
    "SELECT COUNT(*) as total FROM gudang" :
    "SELECT COUNT(*) as total FROM produk";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $per_page);

// Tambahkan LIMIT dan OFFSET pada query utama
if ($jenis_laporan == 'gudang') {
    $query .= " LIMIT $per_page OFFSET $offset";
} else {
    $query .= " LIMIT $per_page OFFSET $offset";
}

$result = mysqli_query($conn, $query);
$data_laporan = [];
if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $data_laporan[] = $row;
    }
}

$message = getMessage();
?>
<?php
include '../components/header.php';
include '../components/sidebar.php';
?>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex pb-4 px-4 justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2>Laporan</h2>
                </div>

                <!-- Pesan -->
                <?php if ($message): ?>
                <div class="alert alert-<?php echo $message['type'] == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <?php echo $message['text']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Filter Laporan -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Filter Laporan</h5>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                                    <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" value="<?php echo $tanggal_awal; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                                    <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" value="<?php echo $tanggal_akhir; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="jenis_laporan" class="form-label">Jenis Laporan</label>
                                    <select class="form-select" id="jenis_laporan" name="jenis_laporan">
                                        <option value="produk" <?php echo $jenis_laporan == 'produk' ? 'selected' : ''; ?>>Laporan Produk</option>
                                        <?php if (isAdmin()): ?>
                                        <option value="gudang" <?php echo $jenis_laporan == 'gudang' ? 'selected' : ''; ?>>Laporan Gudang</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">Generate Laporan</button>
                                <button type="button" class="btn btn-success" onclick="exportPDF()">Export PDF</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Laporan -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?php 
                            $judul_laporan = [
                                'produk' => 'Laporan Data Produk',
                                'gudang' => 'Laporan Data Gudang'
                            ];
                            echo $judul_laporan[$jenis_laporan] ?? 'Laporan';
                            ?>
                        </h5>
                        
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <?php if ($jenis_laporan == 'gudang'): ?>
                                            <th>Kode Gudang</th>
                                            <th>Nama Gudang</th>
                                            <th>Lokasi</th>
                                            <th>Kapasitas</th>
                                            <th>Jumlah Produk</th>
                                            <th>Total Stok</th>
                                        <?php else: ?>
                                            <th>Kode Produk</th>
                                            <th>Nama Produk</th>
                                            <th>Satuan</th>
                                            <th>Harga</th>
                                            <th>Stok</th>
                                            <th>Gudang</th>
                                            <th>Total Nilai</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($data_laporan)): ?>
                                        <?php foreach($data_laporan as $data): ?>
                                        <tr>
                                            <?php if ($jenis_laporan == 'gudang'): ?>
                                                <td><?php echo $data['kode']; ?></td>
                                                <td><?php echo $data['nama']; ?></td>
                                                <td><?php echo $data['lokasi']; ?></td>
                                                <td><?php echo $data['kapasitas']; ?></td>
                                                <td><?php echo $data['jumlah_produk']; ?></td>
                                                <td><?php echo $data['total_stok']; ?></td>
                                            <?php else: ?>
                                                <td><?php echo $data['kode']; ?></td>
                                                <td><?php echo $data['nama']; ?></td>
                                                <td><?php echo $data['satuan']; ?></td>
                                                <td><?php echo formatRupiah($data['harga']); ?></td>
                                                <td><?php echo $data['total_stok']; ?></td>
                                                <td><?php echo $data['nama_gudang'] ?? '-'; ?></td>
                                                <td><?php echo formatRupiah($data['total_nilai']); ?></td>
                                            <?php endif; ?>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="<?php echo $jenis_laporan == 'gudang' ? 6 : 7; ?>" class="text-center">
                                                Tidak ada data yang ditemukan
                                            </td>
                                        </tr>
                                    <?php endif; ?>                                                
                                </tbody>
                            </table>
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
                </div>
            </main>
    

    <script>
        function exportPDF() {
            alert('Fitur export PDF akan segera tersedia!');
            // Bisa diintegrasikan dengan library seperti TCPDF atau Dompdf
        }
        </script>
<?php
include '../components/footer.php';
?>
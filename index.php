<?php
include 'config.php';
requireLogin();
$title = 'Dashboard';

// Query untuk mendapatkan data dashboard
$query_produk = "SELECT COUNT(*) as jumlah FROM produk";
$result_produk = mysqli_query($conn, $query_produk);
$data_produk = mysqli_fetch_assoc($result_produk);

$query_gudang = "SELECT COUNT(*) as jumlah FROM gudang";
$result_gudang = mysqli_query($conn, $query_gudang);
$data_gudang = mysqli_fetch_assoc($result_gudang);

$query_nilai = "SELECT SUM(harga * stok) as total FROM produk";
$result_nilai = mysqli_query($conn, $query_nilai);
$data_nilai = mysqli_fetch_assoc($result_nilai);

$message = getMessage();
?>
<?php
include 'components/header.php';
include 'components/sidebar.php';
?>
            
            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom pb-4 px-4 ">
                    <h2>Dashboard</h2>
                    <div class="text-light">
                        Selamat datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong>
                    </div>
                </div>

                <!-- Pesan -->
                <?php if ($message): ?>
                <div class="alert alert-<?php echo $message['type'] == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <?php echo $message['text']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Cards -->
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Jumlah Produk</h5>
                                <h2 class="card-text"><?php echo $data_produk['jumlah']; ?></h2>
                            </div>
                        </div>
                    </div>
                    <?php if (isAdmin()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Jumlah Gudang</h5>
                                <h2 class="card-text"><?php echo $data_gudang['jumlah']; ?></h2>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Total Nilai Barang</h5>
                                <h2 class="card-text"><?php echo formatRupiah($data_nilai['total'] ?? 0); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                                <div class="row mt-4">
                                        <div class="col-12">
                                                <h4>Quick Actions</h4>
                                                <div class="d-flex gap-2 flex-wrap">
                            <?php if (isAdmin()): ?>
                                <a href="<?= base_url(); ?>/produk/tambah.php" class="btn btn-primary">+ Tambah Produk</a>
                                <a href="<?= base_url(); ?>/gudang/tambah.php" class="btn btn-success">+ Tambah Gudang</a>
                                <a href="<?= base_url(); ?>/laporan/manajemen_user.php" class="btn btn-warning">+ Tambah User</a>
                                                        <?php else: ?>
                                                                <a href="<?= base_url(); ?>/produk" class="btn btn-primary">Lihat Produk</a>
                                                                <a href="<?= base_url(); ?>/laporan" class="btn btn-info">Lihat Laporan</a>
                                                        <?php endif; ?>
                                                        <a href="<?= base_url(); ?>/laporan" class="btn btn-info">+ Lihat Laporan</a>
                                                </div>
                                        </div>
                                </div>

                                <!-- Modals removed: replaced with direct links to add pages -->

                <!-- Hak Akses Info -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Hak Akses Anda</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Akses yang Dimiliki:</h6>
                                        <ul>
                                            <li>Lihat Dashboard</li>
                                            <li>Lihat Produk</li>
                                            <li>Lihat Laporan</li>
                                            <?php if (isAdmin()): ?>
                                            <li>Kelola Produk (Tambah, Edit, Hapus)</li>
                                            <li>Kelola Gudang</li>
                                            <li>Kelola User</li>
                                            <?php else: ?>
                                            <li>Hanya dapat melihat data</li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Role: <?php echo strtoupper($_SESSION['user_role']); ?></h6>
                                        <p class="text-muted">
                                            <?php if (isAdmin()): ?>
                                                Anda memiliki akses penuh untuk mengelola semua data sistem.
                                            <?php else: ?>
                                                Anda dapat melihat data produk dan laporan.
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
<?php
include 'components/footer.php';
?>            
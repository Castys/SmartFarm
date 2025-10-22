
<!-- Sidebar -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <h1 class="h4 text-center mb-4">Smart Farm</h1>
                    
                    <!-- User Info -->
                    <div class="text-center mb-4 p-3 bg-white rounded">
                        <div class="fw-bold"><?php echo $_SESSION['nama_lengkap']; ?></div>
                        <small class="text-muted text-uppercase badge bg-<?php echo $_SESSION['user_role'] == 'admin' ? 'danger' : 'success'; ?>">
                            <?php echo $_SESSION['user_role']; ?>
                        </small>
                    </div>
                
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= isActiveMenu('/smkantartika1SDJ/') && !isActiveMenu('/produk') && !isActiveMenu('/gudang') && !isActiveMenu('/laporan') ? 'active' : '' ?>" href="<?= base_url();?>">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= isActiveMenu('/produk') ? 'active' : '' ?>" href="<?= base_url();?>/produk">
                                Product
                            </a>
                        </li>
                        <?php if (isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= isActiveMenu('/gudang') ? 'active' : '' ?>" href="<?= base_url();?>/gudang">
                                Gudang
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link <?= isActiveMenu('/laporan') && !isActiveMenu('/manajemen_user') ? 'active' : '' ?>" href="<?= base_url();?>/laporan">
                                Laporan
                            </a>
                        </li>
                        <?php if (isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= isActiveMenu('/manajemen_user') ? 'active' : '' ?>" href="<?= base_url();?>/laporan/manajemen_user.php">
                                Manajemen User
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <!-- Logout -->
                    <div class="mt-4 p-3">
                        <a href="<?= base_url();?>/auth/logout.php" class="btn btn-outline-danger btn-sm w-100">Logout</a>
                    </div>
                </div>
            </nav>

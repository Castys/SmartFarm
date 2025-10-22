<?php
include '../config.php';
requireAdmin();
$title = 'Manajemen User';

// Handle tambah user
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_user'])) {
    $username = cleanInput($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama_lengkap = cleanInput($_POST['nama_lengkap']);
    $role = cleanInput($_POST['role']);
    
    $query = "INSERT INTO users (username, password, nama_lengkap, role) 
              VALUES ('$username', '$password', '$nama_lengkap', '$role')";
    
    if (mysqli_query($conn, $query)) {
        setMessage('success', 'User berhasil ditambahkan!');
        header("Location: manajemen_user.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle delete user
if (isset($_GET['delete'])) {
    $id = cleanInput($_GET['delete']);
    
    // Cegah delete diri sendiri
    if ($id == $_SESSION['user_id']) {
        setMessage('error', 'Tidak dapat menghapus akun sendiri!');
    } else {
        $query = "DELETE FROM users WHERE id = '$id'";
        if (mysqli_query($conn, $query)) {
            setMessage('success', 'User berhasil dihapus!');
        } else {
            setMessage('error', 'Gagal menghapus user!');
        }
    }
    header("Location: manajemen_user.php");
    exit();
}


// Pagination setup
$per_page = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// Total data
$total_query = "SELECT COUNT(*) as total FROM users";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $per_page);

// Query untuk mendapatkan data users (pagination)
$query = "SELECT * FROM users ORDER BY created_at DESC LIMIT $per_page OFFSET $offset";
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
                    <h2>Manajemen User</h2>
                </div>

                <!-- Pesan -->
                <?php if ($message): ?>
                <div class="alert alert-<?php echo $message['type'] == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <?php echo $message['text']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Form Tambah User -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Tambah User Baru</h5>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="username" name="username" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <select class="form-select" id="role" name="role" required>
                                            <option value="admin">Admin</option>
                                            <option value="farmer">Farmer</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="mb-3">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="submit" name="tambah_user" class="btn btn-primary px-3">Tambah</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Users -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Username</th>
                                        <th>Nama Lengkap</th>
                                        <th>Role</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1 + $offset;
                                    while($row = mysqli_fetch_assoc($result)): 
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['username']; ?></td>
                                        <td><?php echo $row['nama_lengkap']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['role'] == 'admin' ? 'danger' : 'success'; ?>">
                                                <?php echo strtoupper($row['role']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                            <a href="manajemen_user.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus user <?php echo $row['nama_lengkap']; ?>?')">Hapus</a>
                                            <?php else: ?>
                                            <span class="text-muted">Akun Aktif</span>
                                            <?php endif; ?>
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
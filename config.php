<?php
session_start();

// Konfigurasi database
$host = "localhost";
$username = "root";
$password = "";
$database = "smartfarm";

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi untuk format rupiah
function formatRupiah($angka) {
    if ($angka == 0 || $angka == null) {
        return "Rp 0";
    }
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi untuk mencegah SQL injection
function cleanInput($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($data))));
}

// Fungsi untuk upload gambar
function uploadGambar($file) {
    $target_dir = "assetc/images/produk/";
    
    // Buat folder jika belum ada
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = pathinfo($file["name"], PATHINFO_EXTENSION);
    $file_name = "produk_" . time() . "_" . uniqid() . "." . $file_extension;
    $target_file = $target_dir . $file_name;
    
    // Validasi tipe file
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    $image_file_type = strtolower($file_extension);
    
    if (!in_array($image_file_type, $allowed_types)) {
        return ["error" => "Hanya file JPG, JPEG, PNG & GIF yang diizinkan."];
    }
    
    // Validasi ukuran file (max 2MB)
    if ($file["size"] > 2000000) {
        return ["error" => "Ukuran file maksimal 2MB."];
    }
    
    // Coba upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ["success" => $file_name];
    } else {
        return ["error" => "Terjadi kesalahan saat upload gambar."];
    }
}

// Fungsi untuk menghapus gambar
function hapusGambar($file_name) {
    $file_path = "assetc/images/produk/" . $file_name;
    if (file_exists($file_path) && $file_name != 'default.jpg') {
        unlink($file_path);
    }
}

// Fungsi untuk mendapatkan nama gudang
function getNamaGudang($gudang_id) {
    global $conn;
    if (!$gudang_id) return '-';
    
    $query = "SELECT nama FROM gudang WHERE id = '$gudang_id'";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $gudang = mysqli_fetch_assoc($result);
        return $gudang['nama'];
    }
    return '-';
}

// Fungsi untuk menampilkan pesan
function setMessage($type, $message) {
    $_SESSION['message'] = [
        'type' => $type,
        'text' => $message
    ];
}

function getMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        unset($_SESSION['message']);
        return $message;
    }
    return null;
}

// Fungsi untuk cek login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function isFarmer() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'farmer';
}

// Redirect jika belum login
function requireLogin() {
    if (!isLoggedIn()) {
        $url = base_url('auth/login.php');
        header("Location: $url");
        exit();
    }
}

// Redirect jika bukan admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        setMessage('error', 'Akses ditolak! Hanya administrator yang dapat mengakses halaman ini.');
        header("Location: index.php");
        exit();
    }
}
// Helper function untuk mendapatkan base URL aplikasi
function base_url($path = '') {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];

    // Ambil folder root aplikasi (misal: /folder)
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    $scriptDir = dirname($scriptName);
    $base = $protocol . $host . ($scriptDir !== '/' ? $scriptDir : '');

    $base = rtrim($base, '/'); // pastikan tidak ada trailing slash

    if ($path) {
        $path = ltrim($path, '/');
        return $base . '/' . $path;
    }
    $deleteMenu = explode('/', $base);
    $deleteMenu = array_slice($deleteMenu, 0, 4);
    $base = implode('/', $deleteMenu);
    
    return $base;
}

    
                    
                    // Deteksi halaman aktif berdasarkan path
$current_path = $_SERVER['REQUEST_URI'];
function isActiveMenu($keyword) {
    global $current_path;
    return strpos($current_path, $keyword) !== false ? 'active' : '';
}


?>
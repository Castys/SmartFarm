<?php
include '../config.php';

// Hapus semua session
session_destroy();

// Redirect ke halaman login
$url = base_url();
header("Location: $url");
exit();
?>
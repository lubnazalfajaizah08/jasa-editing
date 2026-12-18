<?php
// Mengambil nama halaman dari alamat URL
$p = isset($_GET['page']) ? $_GET['page'] : '';

switch ($p) {

    case 'layanan':
        require_once 'layanan.php';
        break;

    case 'portofolio':
        require_once 'portofolio.php';
        break;

    case 'pesan':
        require_once 'pesan.php';
        break;

    case 'riwayat':
        require_once 'riwayat.php';
        break;

    case 'bayar':
        require_once 'bayar.php';
        break;

    case 'detail':
        require_once 'detail.php';
        break;

    // Jika halaman tidak ditemukan, tampilkan dashboard
    default:
        require_once 'dashboard.php';
        break;
}

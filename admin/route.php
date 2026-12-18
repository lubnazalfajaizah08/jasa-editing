<?php
$p = isset($_GET['page']) ? $_GET['page'] : '';

switch ($p) {
    case 'layanan':
        require_once 'layanan.php';
        break;
    case 'tambah_layanan':
        require_once 'tambah_layanan.php';
        break;
    case 'edit_layanan':
        require_once 'edit_layanan.php';
        break;
    case 'hapus_layanan':
        require_once 'hapus_layanan.php';
        break;

    case 'portofolio':
        require_once 'portofolio.php';
        break;
    case 'tambah_portofolio':
        require_once 'tambah_portofolio.php';
        break;
    case 'edit_portofolio':
        require_once 'edit_portofolio.php';
        break;
    case 'hapus_portofolio':
        require_once 'hapus_portofolio.php';
        break;

    case 'pelanggan':
        require_once 'pelanggan.php';
        break;
    case 'edit_pelanggan':
        require_once 'edit_pelanggan.php';
        break;
    case 'hapus_pelanggan':
        require_once 'hapus_pelanggan.php';
        break;
    

    case 'pesanan':
        require_once 'pesanan.php';
        break;
    case 'edit_pesanan':
        require_once 'edit_pesanan.php';
        break;

    case 'pembayaran':
        require_once 'pembayaran.php';
        break;
    case 'verifikasi_pembayaran':
        require_once 'verifikasi_pembayaran.php';
        break;

    case 'kirim_hasil':
        require_once 'kirim_hasil.php';
        break;

    case 'revisi':
        require_once 'revisi.php';
        break;


    default:
        require_once 'dashboard.php';
        break;
}

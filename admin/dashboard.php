<?php
$jml_layanan = count($db->show("layanan"));
$jml_pelanggan = $db->countWhere("users", ['role' => 'pelanggan']);
$jml_pesanan_baru = $db->countWhere("pesanan", ['status_pesanan' => 'menunggu']);
$jml_bayar = $db->countWhere("pembayaran", ['status' => 'menunggu']);
?>

<main class="app-main">

  <!-- Judul Halaman -->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Dashboard Admin</h1>
        </div>

        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item">
                <a href="./">Home</a>
              </li>
              <li class="breadcrumb-item active">
                Dashboard
              </li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <!-- Isi Dashboard -->
  <div class="app-content">
    <div class="container-fluid">

      <!-- Statistik -->
      <div class="row">

        <div class="col-lg-3 col-6">
          <div class="small-box text-bg-primary">
            <div class="inner">
              <h3><?=$jml_layanan;?></h3>
              <p>Total Layanan</p>
            </div>
            <i class="bi bi-camera-video small-box-icon"></i>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box text-bg-success">
            <div class="inner">
              <h3><?=$jml_pelanggan;?></h3>
              <p>Total Pelanggan</p>
            </div>
            <i class="bi bi-people small-box-icon"></i>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box text-bg-warning">
            <div class="inner">
              <h3><?=$jml_pesanan_baru;?></h3>
              <p>Pesanan Menunggu</p>
            </div>
            <i class="bi bi-cart-check small-box-icon"></i>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box text-bg-danger">
            <div class="inner">
              <h3><?=$jml_bayar;?></h3>
              <p>Pembayaran Menunggu</p>
            </div>
            <i class="bi bi-wallet2 small-box-icon"></i>
          </div>
        </div>

      </div>

      <!-- Sambutan Admin -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="bi bi-house-door me-2"></i>
            Selamat Datang, <?=htmlspecialchars($_SESSION['nama']);?>
          </h3>
        </div>

        <div class="card-body">
          <p>
            Selamat datang di halaman Admin Jasa Editing Ell.
            Melalui dashboard ini, admin dapat mengelola layanan,
            portofolio, pelanggan, pesanan, dan pembayaran jasa editing.
          </p>

          <p class="mb-0">
            Pastikan setiap pesanan dan pembayaran pelanggan
            diperiksa agar proses pelayanan berjalan dengan baik.
          </p>
        </div>
      </div>

    </div>
  </div>

</main>

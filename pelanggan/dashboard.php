<?php
$jml_pesanan=$db->countWhere("pesanan",['id_pelanggan'=>$_SESSION['id_user']]);
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Dashboard Pelanggan</h1></div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box text-bg-primary"><div class="inner"><h3><?=$jml_pesanan;?></h3><p>Pesanan Saya</p></div></div>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><h3 class="card-title">Selamat Datang, <?=htmlspecialchars($_SESSION['nama']);?></h3></div>
        <div class="card-body">
          <b>Alur pemesanan:</b>
          <ol class="mb-0">
            <li>Pilih layanan CapCut atau Alight Motion.</li>
            <li>Isi form pemesanan dan bayar DP.</li>
            <li>Admin memverifikasi DP lalu mengerjakan pesanan.</li>
            <li>Terima hasil editing. Revisi maksimal 3 kali.</li>
            <li>Lakukan pelunasan, pesanan selesai.</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
</main>

<?php
// Mengambil seluruh data layanan dan portofolio
$data = $db->show("layanan");
$portofolio = $db->show("portofolio");
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Katalog Layanan</h3>
            <p>Pilih layanan editing yang kamu butuhkan.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row">

                <?php foreach ($data as $row) { ?>

                    <div class="col-md-4 mb-3">
                        <div class="card h-100">

                            <div class="card-body">

                                <h5 class="card-title">
                                    <?= htmlspecialchars($row['nama_layanan']); ?>
                                </h5>

                                <?php
                                // Menampilkan satu contoh portofolio untuk setiap layanan
                                $ada_portofolio = false;

                                foreach ($portofolio as $item) {

                                    if ((int)$item['id_layanan'] == (int)$row['id']) {

                                        $ada_portofolio = true;

                                        $nama_file = $item['link_video'];
                                        $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

                                        $lokasi_file = "../uploads/portofolio/" . rawurlencode($nama_file);
                                ?>

                                        <div class="mb-3 mt-3">

                                            <?php if (in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'])) { ?>

                                                <img
                                                    src="<?= htmlspecialchars($lokasi_file); ?>"
                                                    alt="<?= htmlspecialchars($item['judul']); ?>"
                                                    class="img-fluid rounded"
                                                    style="width:100%; height:200px; object-fit:cover;"
                                                >

                                            <?php } elseif (in_array($ekstensi, ['mp4', 'webm'])) { ?>

                                                <video
                                                    controls
                                                    preload="metadata"
                                                    class="rounded"
                                                    style="width:100%; height:200px; object-fit:cover;"
                                                >
                                                    <source src="<?= htmlspecialchars($lokasi_file); ?>">
                                                    Browser tidak mendukung video.
                                                </video>

                                            <?php } ?>

                                            <p class="mt-2 mb-1">
                                                <strong>
                                                    <?= htmlspecialchars($item['judul']); ?>
                                                </strong>
                                            </p>

                                            <?php if (!empty($item['keterangan'])) { ?>
                                                <small class="text-muted">
                                                    <?= htmlspecialchars($item['keterangan']); ?>
                                                </small>
                                            <?php } ?>

                                        </div>

                                <?php
                                        // Berhenti setelah satu portofolio ditemukan
                                        break;
                                    }
                                }

                                if (!$ada_portofolio) {
                                ?>
                                    <div class="alert alert-light mt-3">
                                        Belum ada contoh portofolio.
                                    </div>
                                <?php } ?>

                                <p class="card-text mt-3">
                                    <?= htmlspecialchars($row['deskripsi'] ?? '-'); ?>
                                </p>

                                <hr>

                                <p>
                                    <strong>Harga:</strong><br>
                                    Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                                </p>

                                <p>
                                    <strong>Estimasi pengerjaan:</strong>
                                    <?= $row['durasi_hari']; ?> hari
                                </p>

                                <a href="?page=pesan&id=<?= $row['id']; ?>"
                                   class="btn btn-primary">
                                    Pesan Layanan
                                </a>

                            </div>

                        </div>
                    </div>

                <?php } ?>

                <?php if (count($data) == 0) { ?>
                    <div class="col-12">
                        <div class="alert alert-info">
                            Belum ada layanan yang tersedia.
                        </div>
                    </div>
                <?php } ?>

            </div>

        </div>
    </div>

</main>
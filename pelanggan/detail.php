<?php
// Mengambil ID pesanan dari URL
$id_pesanan = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil ID pelanggan yang sedang login
$id_pelanggan = (int) $_SESSION['id_user'];

// Mengambil detail pesanan milik pelanggan
$data = $db->sql("
    SELECT pesanan.*, layanan.nama_layanan, layanan.deskripsi
    FROM pesanan
    INNER JOIN layanan ON pesanan.id_layanan = layanan.id
    WHERE pesanan.id = $id_pesanan
    AND pesanan.id_pelanggan = $id_pelanggan
");

if (!$data || count($data) == 0) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan.</div>";
    return;
}

$pesanan = $data[0];

// Menentukan jenis layanan Design
$is_design = ((int) $pesanan['id_layanan'] == 6);

// Mengambil riwayat revisi
$riwayat_revisi = $db->sql("
    SELECT * FROM revisi
    WHERE id_pesanan = $id_pesanan
    ORDER BY revisi_ke ASC
");

// Menghitung revisi
$revisi_terpakai = (int) $pesanan['revisi_terpakai'];
$batas_revisi = (int) $pesanan['batas_revisi'];
$sisa_revisi = $batas_revisi - $revisi_terpakai;

// Menghitung sisa pelunasan
$sisa_pelunasan = (int) $pesanan['total_harga'] - (int) $pesanan['nominal_dp'];

$pesan_error = "";

// Memproses pengajuan revisi khusus layanan selain Design
if (isset($_POST['ajukan_revisi']) && !$is_design) {

    $catatan = trim($_POST['catatan_revisi']);

    if ($pesanan['status_pesanan'] != 'dikirim') {
        $pesan_error = "Revisi hanya dapat diajukan setelah hasil editing dikirim.";

    } elseif ($sisa_revisi <= 0) {
        $pesan_error = "Batas revisi untuk pesanan ini sudah habis.";

    } elseif ($catatan == "") {
        $pesan_error = "Catatan revisi wajib diisi.";

    } else {

        $nomor_revisi = $revisi_terpakai + 1;

        $simpan = $db->insert("revisi", [
            'id_pesanan' => $id_pesanan,
            'revisi_ke' => $nomor_revisi,
            'catatan_revisi' => $catatan,
            'waktu_revisi' => date('Y-m-d H:i:s')
        ]);

        if ($simpan) {

            $db->sql("
                UPDATE pesanan
                SET revisi_terpakai = $nomor_revisi,
                    status_pesanan = 'diproses'
                WHERE id = $id_pesanan
                AND id_pelanggan = $id_pelanggan
            ");

            echo "<script>
                alert('Pengajuan revisi berhasil dikirim.');
                window.location='?page=detail&id=$id_pesanan';
            </script>";
            exit;

        } else {
            $pesan_error = "Pengajuan revisi gagal disimpan.";
        }
    }
}

// Menyiapkan video hasil editing
$nama_video = !empty($pesanan['hasil_editing'])
    ? basename($pesanan['hasil_editing'])
    : '';

$lokasi_video = '../uploads/hasil_editing/' . $nama_video;

// Mengambil link preset
$link_preset = trim($pesanan['link_preset'] ?? '');
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Detail Pesanan</h3>
            <p>Informasi pesanan dan hasil layananmu.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <?php if ($pesan_error != "") { ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan_error); ?>
                </div>
            <?php } ?>

            <!-- Informasi layanan -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Layanan</h5>
                </div>

                <div class="card-body">
                    <h5><?= htmlspecialchars($pesanan['nama_layanan']); ?></h5>

                    <p><?= htmlspecialchars($pesanan['deskripsi'] ?? '-'); ?></p>

                    <hr>

                    <p>Total harga:
                        <strong>Rp <?= number_format($pesanan['total_harga'], 0, ',', '.'); ?></strong>
                    </p>

                    <p>DP:
                        <strong>Rp <?= number_format($pesanan['nominal_dp'], 0, ',', '.'); ?></strong>
                    </p>

                    <p>Sisa pelunasan:
                        <strong>Rp <?= number_format($sisa_pelunasan, 0, ',', '.'); ?></strong>
                    </p>

                    <p>Status DP:
                        <strong><?= htmlspecialchars($pesanan['status_dp']); ?></strong>
                    </p>

                    <p>Status pelunasan:
                        <strong><?= htmlspecialchars($pesanan['status_pelunasan']); ?></strong>
                    </p>

                    <p>Status pesanan:
                        <strong><?= htmlspecialchars($pesanan['status_pesanan']); ?></strong>
                    </p>
                </div>
            </div>

            <?php if ($is_design) { ?>

                <!-- Pengiriman link preset Design -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Preset Design</h5>
                    </div>

                    <div class="card-body">

                        <?php if ($pesanan['status_pelunasan'] != 'lunas') { ?>

                            <div class="alert alert-warning mb-0">
                                Link preset akan tersedia setelah pelunasan pembayaran berhasil diverifikasi admin.
                            </div>

                        <?php } elseif ($link_preset != '' && filter_var($link_preset, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($link_preset, PHP_URL_SCHEME) ?? ''), ['http', 'https'])) { ?>

                            <div class="alert alert-success">
                                Preset Design kamu sudah tersedia!
                            </div>

                            <a href="<?= htmlspecialchars($link_preset); ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-success">
                                <i class="bi bi-download"></i>
                                Buka / Download Preset Design
                            </a>

                        <?php } else { ?>

                            <div class="alert alert-info mb-0">
                                Pembayaran sudah lunas. Admin sedang menyiapkan link preset Design kamu.
                            </div>

                        <?php } ?>

                    </div>
                </div>

            <?php } else { ?>

                <!-- Hasil editing pertama -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Hasil Editing Awal</h5>
                    </div>

                    <div class="card-body">

                        <?php if (
                            $nama_video != '' &&
                            file_exists(__DIR__ . '/../uploads/hasil_editing/' . $nama_video)
                        ) { ?>

                            <p>Berikut hasil editing pertama dari admin.</p>

                            <video controls class="w-100 mb-3" style="max-height: 450px;">
                                <source src="<?= htmlspecialchars($lokasi_video); ?>" type="video/mp4">
                                Browser kamu tidak mendukung pemutaran video.
                            </video>

                            <a href="<?= htmlspecialchars($lokasi_video); ?>"
                               download class="btn btn-success">
                                <i class="bi bi-download"></i>
                                Unduh Hasil Editing Awal
                            </a>

                        <?php } else { ?>

                            <div class="alert alert-info mb-0">
                                Hasil editing awal belum tersedia.
                            </div>

                        <?php } ?>

                    </div>
                </div>

                <!-- Riwayat revisi -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Riwayat Revisi</h5>
                    </div>

                    <div class="card-body">

                        <p>
                            Revisi digunakan:
                            <strong><?= $revisi_terpakai; ?> dari <?= $batas_revisi; ?> kali</strong>
                        </p>

                        <p>
                            Sisa revisi:
                            <strong><?= max(0, $sisa_revisi); ?> kali</strong>
                        </p>

                        <?php if ($riwayat_revisi && count($riwayat_revisi) > 0) { ?>

                            <?php foreach ($riwayat_revisi as $revisi) { ?>

                                <div class="border rounded p-3 mb-3">

                                    <h6>Revisi ke-<?= (int) $revisi['revisi_ke']; ?></h6>

                                    <p class="mb-1">
                                        <strong>Catatan:</strong><br>
                                        <?= nl2br(htmlspecialchars($revisi['catatan_revisi'])); ?>
                                    </p>

                                    <small class="text-muted">
                                        <?= htmlspecialchars($revisi['waktu_revisi']); ?>
                                    </small>

                                    <hr>

                                    <?php
                                    $nama_hasil_revisi = !empty($revisi['hasil_revisi'])
                                        ? basename($revisi['hasil_revisi'])
                                        : '';

                                    $lokasi_hasil_revisi = '../uploads/hasil_editing/' . $nama_hasil_revisi;
                                    ?>

                                    <?php if (
                                        $nama_hasil_revisi != '' &&
                                        file_exists(__DIR__ . '/../uploads/hasil_editing/' . $nama_hasil_revisi)
                                    ) { ?>

                                        <p class="text-success">
                                            <strong>Hasil revisi sudah tersedia.</strong>
                                        </p>

                                        <video controls class="w-100 mb-3" style="max-height: 450px;">
                                            <source src="<?= htmlspecialchars($lokasi_hasil_revisi); ?>" type="video/mp4">
                                            Browser kamu tidak mendukung pemutaran video.
                                        </video>

                                        <a href="<?= htmlspecialchars($lokasi_hasil_revisi); ?>"
                                           download class="btn btn-success btn-sm">
                                            <i class="bi bi-download"></i>
                                            Unduh Hasil Revisi
                                        </a>

                                    <?php } else { ?>

                                        <div class="alert alert-info mb-0">
                                            Hasil revisi sedang dikerjakan admin.
                                        </div>

                                    <?php } ?>

                                </div>

                            <?php } ?>

                        <?php } else { ?>

                            <div class="alert alert-info">
                                Belum ada pengajuan revisi.
                            </div>

                        <?php } ?>

                        <hr>

                        <?php if ($pesanan['status_pesanan'] == 'dikirim' && $sisa_revisi > 0) { ?>

                            <h5>Ajukan Revisi</h5>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Catatan Revisi</label>

                                    <textarea
                                        name="catatan_revisi"
                                        class="form-control"
                                        rows="4"
                                        maxlength="255"
                                        placeholder="Jelaskan bagian video yang ingin diperbaiki..."
                                        required
                                    ></textarea>
                                </div>

                                <button type="submit" name="ajukan_revisi" class="btn btn-primary">
                                    Kirim Pengajuan Revisi
                                </button>
                            </form>

                        <?php } elseif ($sisa_revisi <= 0) { ?>

                            <div class="alert alert-warning">
                                Batas revisi sudah mencapai <?= $batas_revisi; ?> kali.
                            </div>

                        <?php } else { ?>

                            <div class="alert alert-info">
                                Pengajuan revisi tersedia setelah hasil editing dikirim oleh admin.
                            </div>

                        <?php } ?>

                    </div>
                </div>

            <?php } ?>

            <a href="?page=riwayat" class="btn btn-secondary mt-2">
                Kembali ke Riwayat Pesanan
            </a>

        </div>
    </div>
</main>

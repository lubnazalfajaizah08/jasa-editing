<?php
// Mengambil ID pembayaran dari alamat URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data pembayaran
$pembayaran = $db->get("pembayaran", ['id' => $id]);

$pesan = "";

// Memeriksa apakah data pembayaran ditemukan
if (!$pembayaran) {
    echo "<div class='alert alert-danger'>Data pembayaran tidak ditemukan.</div>";
    return;
}

// Mengambil data pesanan terkait
$id_pesanan = (int) $pembayaran['id_pesanan'];
$pesanan = $db->get("pesanan", ['id' => $id_pesanan]);

if (!$pesanan) {
    echo "<div class='alert alert-danger'>Data pesanan tidak ditemukan.</div>";
    return;
}

// Memeriksa apakah layanan merupakan Design
$is_design = ((int) $pesanan['id_layanan'] == 6);

// Memproses verifikasi pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $status = $_POST['status'] ?? '';
    $daftar_status = ['diterima', 'ditolak'];

    if (!in_array($status, $daftar_status, true)) {
        $pesan = "Status pembayaran tidak valid.";

    } elseif ($pembayaran['status'] != 'menunggu') {
        $pesan = "Pembayaran ini sudah diverifikasi sebelumnya.";

    } else {

        // Memperbarui status pembayaran
        $ubah = $db->save(
            "pembayaran",
            ['status' => $status],
            ['id' => $id]
        );

        if ($ubah) {

            // Jika pembayaran diterima
            if ($status == 'diterima') {

                if ($is_design) {

                    // Design langsung lunas tanpa DP tambahan
                    $db->save(
                        "pesanan",
                        [
                            'status_dp' => 'lunas',
                            'status_pelunasan' => 'lunas'
                        ],
                        ['id' => $id_pesanan]
                    );

                } elseif ($pembayaran['jenis'] == 'dp') {

                    // Mengubah status DP menjadi lunas
                    $db->save(
                        "pesanan",
                        ['status_dp' => 'lunas'],
                        ['id' => $id_pesanan]
                    );

                } elseif ($pembayaran['jenis'] == 'pelunasan') {

                    // Mengubah status pelunasan menjadi lunas
                    $db->save(
                        "pesanan",
                        ['status_pelunasan' => 'lunas'],
                        ['id' => $id_pesanan]
                    );
                }

            } else {

                // Jika pembayaran ditolak
                if ($is_design) {

                    $db->save(
                        "pesanan",
                        [
                            'status_dp' => 'belum dibayar',
                            'status_pelunasan' => 'belum dibayar'
                        ],
                        ['id' => $id_pesanan]
                    );

                } elseif ($pembayaran['jenis'] == 'dp') {

                    $db->save(
                        "pesanan",
                        ['status_dp' => 'belum dibayar'],
                        ['id' => $id_pesanan]
                    );

                } elseif ($pembayaran['jenis'] == 'pelunasan') {

                    $db->save(
                        "pesanan",
                        ['status_pelunasan' => 'belum dibayar'],
                        ['id' => $id_pesanan]
                    );
                }
            }

            // Kembali ke halaman daftar pembayaran
            echo "<script>
                alert('Verifikasi pembayaran berhasil.');
                window.location.href = 'index.php?page=pembayaran';
            </script>";
            exit;

        } else {
            $pesan = "Status pembayaran gagal diperbarui.";
        }
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Verifikasi Pembayaran</h3>
            <p>Periksa bukti transfer sebelum menerima pembayaran.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Pembayaran</h3>
                </div>

                <div class="card-body">

                    <?php if ($pesan != '') { ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($pesan); ?>
                        </div>
                    <?php } ?>

                    <p>
                        <strong>ID Pesanan:</strong>
                        <?= (int) $pembayaran['id_pesanan']; ?>
                    </p>

                    <p>
                        <strong>Jenis Pembayaran:</strong>
                        <?= strtoupper(htmlspecialchars($pembayaran['jenis'])); ?>
                    </p>

                    <p>
                        <strong>Nominal:</strong>
                        Rp <?= number_format($pembayaran['nominal'], 0, ',', '.'); ?>
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <?= htmlspecialchars($pembayaran['status']); ?>
                    </p>

                    <?php if ($is_design) { ?>
                        <div class="alert alert-info">
                            Layanan Design menggunakan pembayaran penuh.
                            Jika pembayaran diterima, status DP dan pelunasan
                            akan otomatis menjadi lunas.
                        </div>
                    <?php } ?>

                    <hr>

                    <h5>Bukti Transfer</h5>

                    <?php if (!empty($pembayaran['bukti_transfer'])) { ?>

                        <?php
                        $file_bukti = '../uploads/bukti_pembayaran/' .
                                      basename($pembayaran['bukti_transfer']);
                        ?>

                        <div class="mb-3">
                            <a href="<?= htmlspecialchars($file_bukti); ?>"
                               target="_blank"
                               class="btn btn-info btn-sm mb-2">
                                Buka Bukti Transfer
                            </a>
                        </div>

                        <img src="<?= htmlspecialchars($file_bukti); ?>"
                             alt="Bukti Transfer"
                             class="img-fluid img-thumbnail"
                             style="max-width: 450px;">

                    <?php } else { ?>

                        <div class="alert alert-warning">
                            Belum ada bukti transfer.
                        </div>

                    <?php } ?>

                    <hr>

                    <?php if ($pembayaran['status'] == 'menunggu') { ?>

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">
                                    Verifikasi Pembayaran
                                </label>

                                <select name="status"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        -- Pilih Status --
                                    </option>

                                    <option value="diterima">
                                        Terima Pembayaran
                                    </option>

                                    <option value="ditolak">
                                        Tolak Pembayaran
                                    </option>

                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Simpan Verifikasi
                            </button>

                            <a href="index.php?page=pembayaran"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                        </form>

                    <?php } else { ?>

                        <div class="alert alert-info">
                            Pembayaran ini sudah diverifikasi dengan status
                            <strong>
                                <?= htmlspecialchars($pembayaran['status']); ?>
                            </strong>.
                        </div>

                        <a href="index.php?page=pembayaran"
                           class="btn btn-secondary">
                            Kembali
                        </a>

                    <?php } ?>

                </div>
            </div>

        </div>
    </div>
</main>
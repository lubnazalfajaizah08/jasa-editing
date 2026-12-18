<?php
// Mengambil ID pesanan dari alamat URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data pesanan
$pesanan = $db->get("pesanan", ['id' => $id]);

$pesan = "";

// Daftar status pesanan yang tersedia
$daftar_status = [
    'menunggu',
    'diproses',
    'dikirim',
    'selesai',
    'dibatalkan'
];

// Memeriksa apakah pesanan ditemukan
if (!$pesanan) {
    echo "<div class='alert alert-danger'>Data pesanan tidak ditemukan.</div>";
    return;
}

// Memproses perubahan status
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $status = $_POST['status_pesanan'] ?? '';

    // Memastikan status yang dipilih tersedia
    if (in_array($status, $daftar_status, true)) {

        // Memeriksa apakah DP sudah diterima
        $dp_lunas = $pesanan['status_dp'] == 'lunas';

        // Menghitung sisa pembayaran
        $sisa_pembayaran = (int) $pesanan['total_harga']
                         - (int) $pesanan['nominal_dp'];

        // Memeriksa apakah seluruh pembayaran sudah lunas
        $semua_lunas = $dp_lunas &&
            (
                $sisa_pembayaran <= 0 ||
                $pesanan['status_pelunasan'] == 'lunas'
            );

        // Memeriksa syarat perubahan status
        if (
            in_array($status, ['diproses', 'dikirim'], true) &&
            !$dp_lunas
        ) {
            $pesan = "Pesanan belum bisa diproses karena pembayaran DP belum diterima.";

        } elseif (
            $status == 'selesai' &&
            !$semua_lunas
        ) {
            $pesan = "Pesanan belum bisa diselesaikan karena pembayaran belum lunas.";

        } else {

            // Menyimpan perubahan status pesanan
            $ubah = $db->save(
                "pesanan",
                ['status_pesanan' => $status],
                ['id' => $id]
            );

            if ($ubah) {
                header("Location: index.php?page=pesanan");
                exit;
            } else {
                $pesan = "Status pesanan gagal diperbarui.";
            }
        }

    } else {
        $pesan = "Status pesanan tidak valid.";
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Edit Status Pesanan</h3>
            <p>Atur perkembangan pengerjaan pesanan pelanggan.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Pesanan</h3>
                </div>

                <form method="POST">
                    <div class="card-body">

                        <?php if ($pesan != '') { ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($pesan); ?>
                            </div>
                        <?php } ?>

                        <div class="mb-3">
                            <label class="form-label">Total Harga</label>
                            <input type="text"
                                   class="form-control"
                                   value="Rp <?= number_format($pesanan['total_harga'], 0, ',', '.'); ?>"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nominal DP</label>
                            <input type="text"
                                   class="form-control"
                                   value="Rp <?= number_format($pesanan['nominal_dp'], 0, ',', '.'); ?>"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status DP</label>
                            <input type="text"
                                   class="form-control"
                                   value="<?= htmlspecialchars($pesanan['status_dp']); ?>"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status Pelunasan</label>
                            <input type="text"
                                   class="form-control"
                                   value="<?= htmlspecialchars($pesanan['status_pelunasan']); ?>"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status Pesanan</label>

                            <select name="status_pesanan"
                                    class="form-control"
                                    required>

                                <?php foreach ($daftar_status as $status) { ?>
                                    <option value="<?= $status; ?>"
                                        <?= $pesanan['status_pesanan'] == $status ? 'selected' : ''; ?>>
                                        <?= ucfirst($status); ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="alert alert-info">
                            <strong>Informasi:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Pesanan hanya dapat diproses setelah DP diterima.</li>
                                <li>Pesanan dapat dikirim setelah DP diterima.</li>
                                <li>Pesanan hanya dapat diselesaikan setelah pembayaran lunas.</li>
                            </ul>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="index.php?page=pesanan"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</main>

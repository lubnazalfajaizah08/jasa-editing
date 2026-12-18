<?php
// Mengambil ID layanan dari alamat URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data layanan dari database
$layanan = $db->get("layanan", ['id' => $id]);

// Jika layanan tidak ditemukan
if (!$layanan) {
    echo "<div class='alert alert-danger'>Layanan tidak ditemukan.</div>";
    return;
}

// Menyiapkan variabel pesan
$pesan_error = "";

// Memeriksa apakah layanan merupakan JJ AM
$nama_layanan = $layanan['nama_layanan'];
$deskripsi_layanan = $layanan['deskripsi'] ?? '';

$pakai_link_referensi = (
    stripos($nama_layanan, 'jedag-jedug') !== false ||
    stripos($nama_layanan, 'jj am') !== false ||
    stripos($deskripsi_layanan, 'jj am') !== false
);

// Memproses formulir pemesanan
if (isset($_POST['pesan'])) {

    // Mengambil data pelanggan dari session
    $id_pelanggan = (int) $_SESSION['id_user'];

    // Mengambil data dari formulir
    $catatan = trim($_POST['catatan_pesanan'] ?? '');
    $link_referensi = trim($_POST['link_referensi'] ?? '');
    $nominal_dp = (int) ($_POST['nominal_dp'] ?? 0);

    // Mengambil harga dari database
    $total_harga = (int) $layanan['harga'];

    // Memeriksa link referensi khusus JJ AM
    if ($pakai_link_referensi) {

        if ($link_referensi == '') {
            $pesan_error = "Link referensi TikTok wajib diisi.";
        } elseif (!filter_var($link_referensi, FILTER_VALIDATE_URL)) {
            $pesan_error = "Link referensi harus berupa URL yang valid.";
        } else {
            $catatan = "Link referensi TikTok: " . $link_referensi .
                ($catatan != '' ? " | Catatan: " . $catatan : "");
        }
    }

    // Memeriksa panjang catatan
    if ($pesan_error == '' && strlen($catatan) > 255) {
        $pesan_error = "Catatan dan link referensi terlalu panjang. Silakan persingkat.";
    }

    // Memeriksa nominal DP
    if (
        $pesan_error == '' &&
        ($nominal_dp < 10000 || $nominal_dp > $total_harga)
    ) {
        $pesan_error = "Nominal DP minimal Rp10.000 dan tidak boleh melebihi total harga.";
    }

    // Menyimpan pesanan jika tidak ada kesalahan
    if ($pesan_error == '') {

        $simpan = $db->insert("pesanan", [
            'id_pelanggan' => $id_pelanggan,
            'id_layanan' => $id,
            'catatan_pesanan' => $catatan,
            'total_harga' => $total_harga,
            'nominal_dp' => $nominal_dp,
            'status_dp' => 'belum dibayar',
            'status_pelunasan' => 'belum dibayar',
            'revisi_terpakai' => 0,
            'batas_revisi' => 3,
            'status_pesanan' => 'menunggu',
            'waktu_pesan' => date('Y-m-d H:i:s')
        ]);

        // Memeriksa hasil penyimpanan
        if ($simpan) {
            echo "<script>
                alert('Pesanan berhasil dibuat! Silakan lanjutkan pembayaran DP.');
                window.location='?page=riwayat';
            </script>";
            exit;
        } else {
            $pesan_error = "Pesanan gagal disimpan. Silakan coba lagi.";
        }
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Formulir Pemesanan</h3>
            <p>Lengkapi detail layanan yang ingin kamu pesan.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <?php if ($pesan_error != '') { ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan_error); ?>
                </div>
            <?php } ?>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Detail Layanan</h5>
                </div>

                <div class="card-body">

                    <h4><?= htmlspecialchars($layanan['nama_layanan']); ?></h4>

                    <p>
                        <?= htmlspecialchars($layanan['deskripsi'] ?? '-'); ?>
                    </p>

                    <h5 class="text-primary">
                        Rp <?= number_format($layanan['harga'], 0, ',', '.'); ?>
                    </h5>

                    <p>
                        Estimasi pengerjaan:
                        <?= (int) $layanan['durasi_hari']; ?> hari
                    </p>

                    <hr>

                    <form method="POST">

                        <?php if ($pakai_link_referensi) { ?>
                            <div class="mb-3">
                                <label class="form-label">
                                    Link Referensi TikTok
                                </label>

                                <input
                                    type="url"
                                    name="link_referensi"
                                    class="form-control"
                                    placeholder="Masukkan link referensi TikTok"
                                    maxlength="255"
                                    required
                                >

                                <small class="text-muted">
                                    Masukkan link video TikTok sebagai referensi editing.
                                </small>
                            </div>
                        <?php } ?>

                        <div class="mb-3">
                            <label class="form-label">Nominal DP</label>

                            <input
                                type="number"
                                name="nominal_dp"
                                class="form-control"
                                min="10000"
                                max="<?= (int) $layanan['harga']; ?>"
                                required
                            >

                            <small class="text-muted">
                                DP minimal Rp10.000 dan maksimal sesuai total harga.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan Pesanan</label>

                            <textarea
                                name="catatan_pesanan"
                                class="form-control"
                                rows="4"
                                maxlength="255"
                                placeholder="Jelaskan kebutuhan editing yang kamu inginkan..."
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            name="pesan"
                            class="btn btn-primary"
                        >
                            Buat Pesanan
                        </button>

                        <a href="?page=layanan" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</main>

<?php
// Mengambil ID pesanan dari URL
$id_pesanan = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data pesanan milik pelanggan yang sedang login
$id_pelanggan = (int) $_SESSION['id_user'];

$data_pesanan = $db->sql("
    SELECT pesanan.*, layanan.nama_layanan
    FROM pesanan
    INNER JOIN layanan ON pesanan.id_layanan = layanan.id
    WHERE pesanan.id = $id_pesanan
    AND pesanan.id_pelanggan = $id_pelanggan
");

// Memeriksa apakah pesanan ditemukan
if (!$data_pesanan || count($data_pesanan) == 0) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan.</div>";
    return;
}

$pesanan = $data_pesanan[0];

// Menghitung sisa pembayaran
$sisa_pelunasan = $pesanan['total_harga'] - $pesanan['nominal_dp'];

// Menyiapkan pesan error
$pesan_error = "";

// Memeriksa apakah pembayaran masih bisa dilakukan
if (isset($_POST['bayar'])) {

    // Mengambil jenis pembayaran
    $jenis = isset($_POST['jenis']) ? $_POST['jenis'] : '';

    // Menentukan nominal pembayaran
    if ($jenis == 'dp') {
        $nominal = (int) $pesanan['nominal_dp'];
        $status_pembayaran = $pesanan['status_dp'];
    } elseif ($jenis == 'pelunasan') {
        $nominal = (int) $sisa_pelunasan;
        $status_pembayaran = $pesanan['status_pelunasan'];
    } else {
        $nominal = 0;
        $status_pembayaran = '';
    }

    // Memeriksa pembayaran sebelumnya
    $cek_pembayaran = $db->sql("
        SELECT id FROM pembayaran
        WHERE id_pesanan = $id_pesanan
        AND jenis = '$jenis'
        AND status IN ('menunggu', 'diterima')
    ");

    // Memeriksa syarat pembayaran
    if (!in_array($jenis, ['dp', 'pelunasan'], true)) {
        $pesan_error = "Silakan pilih jenis pembayaran.";

    } elseif ($nominal <= 0) {
        $pesan_error = "Tidak ada tagihan untuk pembayaran ini.";

    } elseif ($status_pembayaran == 'lunas') {
        $pesan_error = "Pembayaran ini sudah lunas.";

    } elseif ($jenis == 'dp' && $pesanan['status_dp'] != 'belum dibayar') {
        $pesan_error = "DP sudah dibayar atau sedang menunggu verifikasi.";

    } elseif ($jenis == 'pelunasan' && $pesanan['status_dp'] != 'lunas') {
        $pesan_error = "Pelunasan hanya dapat dilakukan setelah DP diterima.";

    } elseif ($jenis == 'pelunasan' && $pesanan['status_pesanan'] != 'dikirim') {
        $pesan_error = "Pelunasan dapat dilakukan setelah hasil editing dikirim.";

    } elseif ($jenis == 'pelunasan' && $pesanan['status_pelunasan'] != 'belum dibayar') {
        $pesan_error = "Pelunasan sudah dibayar atau sedang menunggu verifikasi.";

    } elseif ($cek_pembayaran && count($cek_pembayaran) > 0) {
        $pesan_error = "Pembayaran sebelumnya masih menunggu verifikasi atau sudah diterima.";

    } elseif (!isset($_FILES['bukti_transfer']) || $_FILES['bukti_transfer']['error'] != 0) {
        $pesan_error = "Silakan pilih bukti transfer terlebih dahulu.";

    } else {

        // Memeriksa ukuran dan jenis file
        $file = $_FILES['bukti_transfer'];
        $ukuran_maksimal = 2 * 1024 * 1024;
        $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $daftar_ekstensi = ['jpg', 'jpeg', 'png'];

        if ($file['size'] > $ukuran_maksimal) {
            $pesan_error = "Ukuran file maksimal 2 MB.";

        } elseif (!in_array($ekstensi, $daftar_ekstensi)) {
            $pesan_error = "Bukti pembayaran harus berupa JPG, JPEG, atau PNG.";

        } else {

            // Memeriksa isi file untuk memastikan file berupa gambar
            $gambar = getimagesize($file['tmp_name']);

            if ($gambar === false) {
                $pesan_error = "File yang diunggah bukan gambar yang valid.";

            } else {

                // Membuat nama file baru agar tidak bertabrakan
                $nama_file = uniqid('bukti_', true) . '.' . $ekstensi;

                // Menentukan lokasi penyimpanan file
                $folder = __DIR__ . '/../uploads/bukti_pembayaran/';

                if (!is_dir($folder)) {
                    mkdir($folder, 0755, true);
                }

                // Memindahkan file ke folder upload
                if (move_uploaded_file($file['tmp_name'], $folder . $nama_file)) {

                    // Menyimpan data pembayaran ke database
                    $simpan = $db->insert("pembayaran", [
                        'id_pesanan' => $id_pesanan,
                        'jenis' => $jenis,
                        'nominal' => $nominal,
                        'bukti_transfer' => $nama_file,
                        'status' => 'menunggu',
                        'waktu_bayar' => date('Y-m-d H:i:s')
                    ]);

                    if ($simpan) {
                        echo "<script>
                            alert('Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
                            window.location='?page=riwayat';
                        </script>";
                        exit;

                    } else {
                        // Menghapus file jika penyimpanan database gagal
                        unlink($folder . $nama_file);
                        $pesan_error = "Data pembayaran gagal disimpan.";
                    }

                } else {
                    $pesan_error = "File gagal diunggah. Periksa folder penyimpanan.";
                }
            }
        }
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Pembayaran Pesanan</h3>
            <p>Unggah bukti transfer untuk pesananmu.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <?php if ($pesan_error != "") { ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan_error); ?>
                </div>
            <?php } ?>

            <div class="card">
                <div class="card-body">

                    <h5><?= htmlspecialchars($pesanan['nama_layanan']); ?></h5>

                    <p>
                        Total harga:
                        <strong>
                            Rp <?= number_format($pesanan['total_harga'], 0, ',', '.'); ?>
                        </strong>
                    </p>

                    <p>
                        Nominal DP:
                        <strong>
                            Rp <?= number_format($pesanan['nominal_dp'], 0, ',', '.'); ?>
                        </strong>
                    </p>

                    <p>
                        Sisa pelunasan:
                        <strong>
                            Rp <?= number_format($sisa_pelunasan, 0, ',', '.'); ?>
                        </strong>
                    </p>

                    <hr>
                    <!-- Menampilkan informasi pembayaran QRIS -->
                    <div class="card border mb-3">
                        <div class="card-body text-center">

                            <h5 class="mb-3">Pembayaran melalui QRIS</h5>

                            <div class="alert alert-warning">
                                QRIS resmi Jasa Editing Ell sedang dalam proses pendaftaran.
                                Silakan kembali setelah QRIS tersedia.
                            </div>

                            <img
                                src="../assets/img/qris.png"
                                alt="QRIS Jasa Editing Ell"
                                class="img-fluid"
                                style="max-width: 250px;"
                                onerror="this.style.display='none';"
                            >

                            <p class="text-muted mt-2 mb-0">
                                Scan QRIS menggunakan GoPay, DANA, atau aplikasi pembayaran lainnya.
                            </p>

                        </div>
                    </div>
                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Jenis Pembayaran</label>

                            <select name="jenis" class="form-select" required>
                                <option value="">-- Pilih Pembayaran --</option>

                                <?php if ($pesanan['status_dp'] == 'belum dibayar') { ?>
                                    <option value="dp">
                                        DP - Rp <?= number_format($pesanan['nominal_dp'], 0, ',', '.'); ?>
                                    </option>
                                <?php } elseif ($pesanan['status_dp'] == 'menunggu verifikasi') { ?>
                                    <option value="" disabled>
                                        DP sedang menunggu verifikasi
                                    </option>
                                <?php } ?>

                                <?php if (
                                    $pesanan['status_dp'] == 'lunas' &&
                                    $pesanan['status_pesanan'] == 'dikirim' &&
                                    $pesanan['status_pelunasan'] == 'belum dibayar'
                                ) { ?>
                                    <option value="pelunasan">
                                        Pelunasan - Rp <?= number_format($sisa_pelunasan, 0, ',', '.'); ?>
                                    </option>
                                <?php } elseif ($pesanan['status_pelunasan'] == 'menunggu verifikasi') { ?>
                                    <option value="" disabled>
                                        Pelunasan sedang menunggu verifikasi
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bukti Transfer</label>

                            <input
                                type="file"
                                name="bukti_transfer"
                                class="form-control"
                                accept=".jpg,.jpeg,.png"
                                required
                            >

                            <small class="text-muted">
                                Format JPG, JPEG, PNG. Maksimal 2 MB.
                            </small>
                        </div>

                        <button type="submit" name="bayar" class="btn btn-primary">
                            Unggah Bukti Pembayaran
                        </button>

                        <a href="?page=riwayat" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</main>

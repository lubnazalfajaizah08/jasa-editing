<?php
// Mengambil ID pesanan dari alamat URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data pesanan
$pesanan = $db->get("pesanan", ['id' => $id]);

$pesan = "";

// Memeriksa apakah pesanan ditemukan
if (!$pesanan) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan.</div>";
    return;
}

// Memeriksa apakah layanan merupakan Design
$is_design = ((int) $pesanan['id_layanan'] == 6);

// Mengambil pengajuan revisi yang belum memiliki hasil
$data_revisi = $db->sql("
    SELECT id, revisi_ke
    FROM revisi
    WHERE id_pesanan = $id
    AND (hasil_revisi IS NULL OR hasil_revisi = '')
    ORDER BY revisi_ke DESC
    LIMIT 1
");

// Mengambil ID revisi jika tersedia
$id_revisi = 0;
$nomor_revisi = 0;

if (!$is_design && $data_revisi && count($data_revisi) > 0) {
    $id_revisi = (int) $data_revisi[0]['id'];
    $nomor_revisi = (int) $data_revisi[0]['revisi_ke'];
}

// Menentukan apakah upload merupakan hasil revisi
$upload_revisi = ($id_revisi > 0);

// Memproses pengiriman hasil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // KHUSUS LAYANAN DESIGN
    if ($is_design) {

        $link_preset = trim($_POST['link_preset'] ?? '');

        if ($pesanan['status_pelunasan'] != 'lunas') {
            $pesan = "Pelunasan harus lunas sebelum link preset dikirim.";

        } elseif ($pesanan['status_pesanan'] != 'diproses') {
            $pesan = "Pesanan harus berstatus diproses.";

        } elseif (
            !filter_var($link_preset, FILTER_VALIDATE_URL) ||
            !in_array(
                strtolower(parse_url($link_preset, PHP_URL_SCHEME) ?? ''),
                ['http', 'https']
            )
        ) {
            $pesan = "Link preset tidak valid. Masukkan URL yang benar.";

        } else {

            // Menyimpan link preset dan mengubah status pesanan
            $ubah = $db->save(
                "pesanan",
                [
                    'link_preset' => $link_preset,
                    'status_pesanan' => 'dikirim'
                ],
                ['id' => $id]
            );

            if ($ubah) {
                echo "<script>
                    alert('Link preset berhasil dikirim kepada pelanggan.');
                    window.location='index.php?page=pesanan';
                </script>";
                exit;
            } else {
                $pesan = "Link preset gagal disimpan ke database.";
            }
        }

    // LAYANAN VIDEO SELAIN DESIGN
    } else {

        if ($pesanan['status_dp'] != 'lunas') {
            $pesan = "DP harus lunas sebelum hasil dikirim.";

        } elseif ($pesanan['status_pesanan'] != 'diproses') {
            $pesan = "Pesanan harus berstatus diproses.";

        } elseif (
            !isset($_FILES['video_hasil']) ||
            $_FILES['video_hasil']['error'] != UPLOAD_ERR_OK
        ) {
            $pesan = "Video gagal diunggah. Silakan pilih kembali.";

        } else {

            $file = $_FILES['video_hasil'];
            $ukuran_maksimal = 100 * 1024 * 1024;

            if ($file['size'] > $ukuran_maksimal) {
                $pesan = "Ukuran video maksimal 100 MB.";

            } else {

                // Memeriksa format video
                $ekstensi = strtolower(
                    pathinfo($file['name'], PATHINFO_EXTENSION)
                );

                $info_file = finfo_open(FILEINFO_MIME_TYPE);
                $tipe_file = finfo_file($info_file, $file['tmp_name']);
                finfo_close($info_file);

                if ($ekstensi != 'mp4' || $tipe_file != 'video/mp4') {
                    $pesan = "Format video harus MP4.";

                } else {

                    // Menyiapkan folder penyimpanan
                    $folder = dirname(__DIR__) . '/uploads/hasil_editing/';

                    if (!is_dir($folder)) {
                        mkdir($folder, 0755, true);
                    }

                    // Membuat nama file baru
                    $nama_baru = 'hasil_' . $id . '_' .
                        date('YmdHis') . '_' .
                        bin2hex(random_bytes(4)) . '.mp4';

                    $tujuan = $folder . $nama_baru;

                    if (move_uploaded_file($file['tmp_name'], $tujuan)) {

                        if ($upload_revisi) {

                            // Menyimpan video ke pengajuan revisi
                            $ubah = $db->save(
                                "revisi",
                                ['hasil_revisi' => $nama_baru],
                                ['id' => $id_revisi]
                            );

                        } else {

                            // Menyimpan hasil editing pertama
                            $ubah = $db->save(
                                "pesanan",
                                ['hasil_editing' => $nama_baru],
                                ['id' => $id]
                            );
                        }

                        if ($ubah) {

                            // Mengubah status pesanan menjadi dikirim
                            $db->save(
                                "pesanan",
                                ['status_pesanan' => 'dikirim'],
                                ['id' => $id]
                            );

                            echo "<script>
                                alert('Video berhasil dikirim kepada pelanggan.');
                                window.location='index.php?page=pesanan';
                            </script>";
                            exit;

                        } else {

                            // Menghapus file jika penyimpanan gagal
                            if (is_file($tujuan)) {
                                unlink($tujuan);
                            }

                            $pesan = "Video gagal disimpan ke database.";
                        }

                    } else {
                        $pesan = "Video gagal dipindahkan ke folder.";
                    }
                }
            }
        }
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">
                <?= $is_design ? 'Kirim Link Preset Design' : 'Kirim Hasil Editing'; ?>
            </h3>

            <p>
                <?= $is_design
                    ? 'Masukkan link preset Design untuk pelanggan.'
                    : 'Unggah video hasil pengerjaan untuk pelanggan.'; ?>
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Pesanan #<?= (int) $pesanan['id']; ?>
                    </h3>
                </div>

                <div class="card-body">

                    <?php if ($pesan != '') { ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($pesan); ?>
                        </div>
                    <?php } ?>

                    <p>
                        <strong>Status DP:</strong>
                        <?= htmlspecialchars($pesanan['status_dp']); ?>
                    </p>

                    <p>
                        <strong>Status Pelunasan:</strong>
                        <?= htmlspecialchars($pesanan['status_pelunasan']); ?>
                    </p>

                    <p>
                        <strong>Status Pesanan:</strong>
                        <?= htmlspecialchars($pesanan['status_pesanan']); ?>
                    </p>

                    <?php if ($is_design) { ?>

                        <?php if (!empty($pesanan['link_preset'])) { ?>
                            <div class="alert alert-info">
                                Link preset sudah pernah dikirim:
                                <br>
                                <a href="<?= htmlspecialchars($pesanan['link_preset']); ?>"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    Buka Link Preset
                                </a>
                            </div>
                        <?php } ?>

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">
                                    Link Preset Design
                                </label>

                                <input
                                    type="url"
                                    name="link_preset"
                                    class="form-control"
                                    placeholder="https://drive.google.com/..."
                                    value="<?= htmlspecialchars($pesanan['link_preset'] ?? ''); ?>"
                                    required
                                >

                                <small class="text-muted">
                                    Masukkan link Google Drive atau tautan
                                    tempat preset Design disimpan.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-success">
                                Kirim Link Preset
                            </button>

                            <a href="index.php?page=pesanan"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                        </form>

                    <?php } else { ?>

                        <?php if ($upload_revisi) { ?>

                            <div class="alert alert-info">
                                Upload hasil revisi ke-<?= $nomor_revisi; ?>.
                                Video hasil awal tetap tersimpan.
                            </div>

                        <?php } elseif (!empty($pesanan['hasil_editing'])) { ?>

                            <div class="alert alert-info">
                                Pesanan ini sudah memiliki hasil editing.
                            </div>

                        <?php } ?>

                        <form method="POST" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">
                                    Pilih Video Hasil Editing
                                </label>

                                <input
                                    type="file"
                                    name="video_hasil"
                                    class="form-control"
                                    accept=".mp4,video/mp4"
                                    required
                                >

                                <small class="text-muted">
                                    Format MP4, maksimal 100 MB.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-success">
                                Upload dan Kirim Hasil
                            </button>

                            <a href="index.php?page=pesanan"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                        </form>

                    <?php } ?>

                </div>
            </div>

        </div>
    </div>
</main>
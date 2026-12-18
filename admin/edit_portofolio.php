<?php
// Mengambil ID portofolio
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data portofolio dari database
$portofolio = $db->get("portofolio", ['id' => $id]);

$pesan = "";

// Menentukan lokasi folder portofolio
$folder = dirname(__DIR__) . DIRECTORY_SEPARATOR .
          'uploads' . DIRECTORY_SEPARATOR .
          'portofolio' . DIRECTORY_SEPARATOR;

// Jika data tidak ditemukan
if (!$portofolio) {
    echo "<div class='alert alert-danger'>Data portofolio tidak ditemukan.</div>";
    return;
}

// Memproses perubahan data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $judul = trim($_POST['judul'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($judul == '') {
        $pesan = "Judul portofolio wajib diisi.";
    } else {

        // Menyiapkan data yang akan diperbarui
        $data = [
            'judul' => $judul,
            'keterangan' => $keterangan
        ];

        $file_baru = null;
        $lokasi_file_baru = null;

        // Memeriksa apakah admin memilih file baru
        if (
            isset($_FILES['media']) &&
            $_FILES['media']['error'] != UPLOAD_ERR_NO_FILE
        ) {

            $file = $_FILES['media'];

            if ($file['error'] != UPLOAD_ERR_OK) {
                $pesan = "File gagal diunggah.";
            } else {

                $ekstensi = strtolower(
                    pathinfo($file['name'], PATHINFO_EXTENSION)
                );

                $ukuran = $file['size'];

                $ekstensi_foto = ['jpg', 'jpeg', 'png', 'webp'];
                $ekstensi_video = ['mp4', 'webm'];

                // Menentukan batas ukuran file
                if (in_array($ekstensi, $ekstensi_foto)) {
                    $batas_ukuran = 10 * 1024 * 1024;
                } elseif (in_array($ekstensi, $ekstensi_video)) {
                    $batas_ukuran = 100 * 1024 * 1024;
                } else {
                    $batas_ukuran = 0;
                }

                if ($batas_ukuran == 0) {
                    $pesan = "Format file tidak diizinkan.";
                } elseif ($ukuran > $batas_ukuran) {
                    $pesan = "Ukuran file terlalu besar.";
                } else {

                    // Memeriksa jenis file sebenarnya
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime = finfo_file($finfo, $file['tmp_name']);
                    finfo_close($finfo);

                    $mime_foto = [
                        'image/jpeg',
                        'image/png',
                        'image/webp'
                    ];

                    $mime_video = [
                        'video/mp4',
                        'video/webm'
                    ];

                    $file_valid = false;

                    if (
                        in_array($ekstensi, $ekstensi_foto) &&
                        in_array($mime, $mime_foto)
                    ) {
                        $file_valid = true;
                    }

                    if (
                        in_array($ekstensi, $ekstensi_video) &&
                        in_array($mime, $mime_video)
                    ) {
                        $file_valid = true;
                    }

                    if (!$file_valid) {
                        $pesan = "Jenis file tidak sesuai dengan format yang diizinkan.";
                    } else {

                        // Membuat folder jika belum tersedia
                        if (!is_dir($folder)) {
                            mkdir($folder, 0777, true);
                        }

                        if (!is_dir($folder) || !is_writable($folder)) {
                            $pesan = "Folder portofolio tidak dapat digunakan.";
                        } else {

                            // Membuat nama file baru
                            $file_baru = 'portofolio_' .
                                date('YmdHis') . '_' .
                                bin2hex(random_bytes(4)) . '.' .
                                $ekstensi;

                            $lokasi_file_baru = $folder . $file_baru;

                            // Memindahkan file baru
                            if (!move_uploaded_file(
                                $file['tmp_name'],
                                $lokasi_file_baru
                            )) {
                                $pesan = "File baru gagal disimpan.";
                            } else {
                                $data['link_video'] = $file_baru;
                            }
                        }
                    }
                }
            }
        }

        // Menyimpan perubahan jika tidak ada kesalahan
        if ($pesan == '') {

            $ubah = $db->save(
                "portofolio",
                $data,
                ['id' => $id]
            );

            if ($ubah) {

                // Menghapus file lama jika media berhasil diganti
                if ($file_baru != null) {

                    $file_lama = basename($portofolio['link_video']);

                    if ($file_lama != '') {
                        $lokasi_lama = $folder . $file_lama;

                        if (is_file($lokasi_lama)) {
                            unlink($lokasi_lama);
                        }
                    }
                }

                // Kembali ke halaman portofolio
                echo "<script>
                    window.location.href = 'index.php?page=portofolio';
                </script>";
                exit;

            } else {

                // Menghapus file baru jika perubahan database gagal
                if (
                    $lokasi_file_baru != null &&
                    is_file($lokasi_file_baru)
                ) {
                    unlink($lokasi_file_baru);
                }

                $pesan = "Portofolio gagal diperbarui.";
            }
        }
    }

    // Memuat ulang data setelah proses edit
    $portofolio = $db->get("portofolio", ['id' => $id]);
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Edit Portofolio</h3>
            <p>Ubah informasi atau ganti media portofolio.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Portofolio</h3>
                </div>

                <form method="POST" enctype="multipart/form-data">

                    <div class="card-body">

                        <?php if ($pesan != '') { ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($pesan); ?>
                            </div>
                        <?php } ?>

                        <div class="mb-3">
                            <label class="form-label">Judul Portofolio</label>

                            <input
                                type="text"
                                name="judul"
                                class="form-control"
                                maxlength="100"
                                value="<?= htmlspecialchars($portofolio['judul']); ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Media Saat Ini</label>

                            <?php
                            $media_lama = $portofolio['link_video'] ?? '';
                            $ekstensi_lama = strtolower(
                                pathinfo($media_lama, PATHINFO_EXTENSION)
                            );

                            $lokasi_media_lama = $folder . basename($media_lama);
                            $url_media_lama = '../uploads/portofolio/' . basename($media_lama);
                            ?>

                            <?php if ($media_lama != '' && is_file($lokasi_media_lama)) { ?>

                                <?php if (in_array($ekstensi_lama, ['jpg', 'jpeg', 'png', 'webp'])) { ?>

                                    <img
                                        src="<?= htmlspecialchars($url_media_lama); ?>"
                                        alt="Media portofolio"
                                        style="max-width:300px; max-height:250px; object-fit:contain;"
                                        class="img-thumbnail d-block"
                                    >

                                <?php } elseif (in_array($ekstensi_lama, ['mp4', 'webm'])) { ?>

                                    <video
                                        controls
                                        style="max-width:400px; width:100%;"
                                    >
                                        <source src="<?= htmlspecialchars($url_media_lama); ?>">
                                        Browser tidak mendukung pemutaran video.
                                    </video>

                                <?php } ?>

                            <?php } else { ?>

                                <p class="text-muted">Belum ada media.</p>

                            <?php } ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ganti Foto atau Video</label>

                            <input
                                type="file"
                                name="media"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp,.mp4,.webm"
                            >

                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengganti media.
                                Foto maksimal 10 MB dan video maksimal 100 MB.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>

                            <textarea
                                name="keterangan"
                                class="form-control"
                                rows="4"
                                maxlength="255"
                            ><?= htmlspecialchars($portofolio['keterangan'] ?? ''); ?></textarea>
                        </div>

                    </div>

                    <div class="card-footer">

                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="index.php?page=portofolio"
                           class="btn btn-secondary">
                            Kembali
                        </a>

                    </div>

                </form>
            </div>

        </div>
    </div>
</main>

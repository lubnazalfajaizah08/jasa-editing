<?php
$pesan = "";

// Mengambil daftar layanan
$layanan = $db->show("layanan");

// Memproses formulir tambah portofolio
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $judul = trim($_POST['judul'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $id_layanan = (int) ($_POST['id_layanan'] ?? 0);

    if ($judul == '') {
        $pesan = "Judul portofolio wajib diisi.";

    } elseif ($id_layanan <= 0 || !$db->get("layanan", ['id' => $id_layanan])) {
        $pesan = "Silakan pilih layanan.";

    } elseif (!isset($_FILES['media'])) {
        $pesan = "Foto atau video wajib dipilih.";

    } elseif ($_FILES['media']['error'] != UPLOAD_ERR_OK) {

        switch ($_FILES['media']['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $pesan = "Ukuran file melebihi batas upload PHP.";
                break;

            case UPLOAD_ERR_PARTIAL:
                $pesan = "File hanya berhasil diunggah sebagian.";
                break;

            case UPLOAD_ERR_NO_FILE:
                $pesan = "Foto atau video wajib dipilih.";
                break;

            default:
                $pesan = "Terjadi kesalahan saat mengunggah file.";
                break;
        }

    } else {

        $file = $_FILES['media'];
        $nama_asli = $file['name'];
        $ukuran = $file['size'];

        $ekstensi = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));

        $ekstensi_foto = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensi_video = ['mp4', 'webm'];

        if (in_array($ekstensi, $ekstensi_foto)) {
            $batas_ukuran = 10 * 1024 * 1024;
        } elseif (in_array($ekstensi, $ekstensi_video)) {
            $batas_ukuran = 100 * 1024 * 1024;
        } else {
            $batas_ukuran = 0;
        }

        if ($batas_ukuran == 0) {
            $pesan = "Format file harus JPG, JPEG, PNG, WEBP, MP4, atau WEBM.";

        } elseif ($ukuran > $batas_ukuran) {
            $pesan = "Ukuran file terlalu besar.";

        } else {

            // Memeriksa jenis file sebenarnya
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            $mime_foto = ['image/jpeg', 'image/png', 'image/webp'];
            $mime_video = ['video/mp4', 'video/webm'];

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
                $pesan = "File tidak sesuai dengan format yang diizinkan.";

            } else {

                // Menentukan lokasi folder portofolio
                $folder = dirname(__DIR__) . DIRECTORY_SEPARATOR .
                          'uploads' . DIRECTORY_SEPARATOR .
                          'portofolio' . DIRECTORY_SEPARATOR;

                // Membuat folder jika belum tersedia
                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }

                if (!is_dir($folder)) {
                    $pesan = "Folder portofolio tidak berhasil dibuat.";

                } elseif (!is_writable($folder)) {
                    $pesan = "Folder portofolio tidak bisa digunakan untuk menyimpan file.";

                } else {

                    // Membuat nama file baru
                    $nama_baru = 'portofolio_' .
                        date('YmdHis') . '_' .
                        bin2hex(random_bytes(4)) . '.' .
                        $ekstensi;

                    $tujuan = $folder . $nama_baru;

                    // Memindahkan file ke folder portofolio
                    if (move_uploaded_file($file['tmp_name'], $tujuan)) {

                        // Menyimpan data ke database
                        $simpan = $db->insert("portofolio", [
                            'id_layanan' => $id_layanan,
                            'judul' => $judul,
                            'link_video' => $nama_baru,
                            'keterangan' => $keterangan
                        ]);

                        if ($simpan) {
                            echo "<script>
                                window.location.href = 'index.php?page=portofolio';
                            </script>";
                            exit;
                        } else {
                            unlink($tujuan);
                            $pesan = "Portofolio gagal disimpan ke database.";
                        }

                    } else {
                        $pesan = "File gagal dipindahkan ke folder portofolio.";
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
            <h3>Tambah Portofolio</h3>
            <p>Tambahkan contoh hasil editing sesuai layanan.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Form Portofolio</h3>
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
                                placeholder="Contoh: Edit Video TikTok"
                                maxlength="100"
                                value="<?= htmlspecialchars($_POST['judul'] ?? ''); ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori Layanan</label>
                            <select name="id_layanan" class="form-control" required>
                                <option value="">-- Pilih Layanan --</option>

                                <?php foreach ($layanan as $item) { ?>
                                    <option
                                        value="<?= $item['id']; ?>"
                                        <?= (($_POST['id_layanan'] ?? '') == $item['id']) ? 'selected' : ''; ?>
                                    >
                                        <?= htmlspecialchars($item['nama_layanan']); ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto atau Video</label>
                            <input
                                type="file"
                                name="media"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp,.mp4,.webm"
                                required
                            >
                            <small class="text-muted">
                                Format foto: JPG, JPEG, PNG, WEBP.
                                Format video: MP4, WEBM.
                                Maksimal foto 10 MB dan video 100 MB.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea
                                name="keterangan"
                                class="form-control"
                                rows="4"
                                maxlength="255"
                                placeholder="Tuliskan keterangan karya..."
                            ><?= htmlspecialchars($_POST['keterangan'] ?? ''); ?></textarea>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan
                        </button>

                        <a href="index.php?page=portofolio" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>

</main>

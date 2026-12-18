<?php
// Mengambil semua data portofolio
$data = $db->show("portofolio");

// Fungsi untuk mengamankan teks
function amanAdmin($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Data Portofolio</h3>
            <p class="text-secondary mb-0">
                Kelola contoh hasil editing yang ditampilkan kepada pelanggan.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Galeri Portofolio</h3>

                    <div class="card-tools">
                        <a href="?page=tambah_portofolio" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i>
                            Tambah Portofolio
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <?php if (!empty($data)) { ?>

                        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">

                            <?php foreach ($data as $row) {

                                $nama_file = basename($row['link_video'] ?? '');
                                $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

                                $file = "../uploads/portofolio/" . $nama_file;
                                $file_asli = __DIR__ . '/../uploads/portofolio/' . $nama_file;

                                $format_foto = ['jpg', 'jpeg', 'png', 'webp'];
                                $format_video = ['mp4', 'webm'];
                            ?>

                                <div class="col">

                                    <div class="card h-100 shadow-sm">

                                        <!-- Bagian preview media -->
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                             style="height: 230px; padding: 10px;">

                                            <?php if (
                                                in_array($ekstensi, $format_foto) &&
                                                file_exists($file_asli)
                                            ) { ?>

                                                <img
                                                    src="<?= amanAdmin($file); ?>"
                                                    alt="<?= amanAdmin($row['judul']); ?>"
                                                    onclick="lihatFotoAdmin(this.src, this.alt)"
                                                    style="max-width: 100%; max-height: 100%; object-fit: contain; cursor: zoom-in;"
                                                >

                                            <?php } elseif (
                                                in_array($ekstensi, $format_video) &&
                                                file_exists($file_asli)
                                            ) { ?>

                                                <video
                                                    controls
                                                    preload="metadata"
                                                    style="width: 100%; height: 100%; object-fit: contain; background: #000;"
                                                >
                                                    <source
                                                        src="<?= amanAdmin($file); ?>"
                                                        type="<?= $ekstensi == 'webm' ? 'video/webm' : 'video/mp4'; ?>"
                                                    >
                                                    Browser tidak mendukung video.
                                                </video>

                                            <?php } else { ?>

                                                <div class="text-center text-secondary">
                                                    <i class="bi bi-image fs-1"></i>
                                                    <p class="mb-0">Media tidak tersedia</p>
                                                </div>

                                            <?php } ?>

                                        </div>

                                        <!-- Informasi portofolio -->
                                        <div class="card-body">

                                            <h5 class="card-title fw-bold">
                                                <?= amanAdmin($row['judul']); ?>
                                            </h5>

                                            <p class="card-text text-secondary">
                                                <?= amanAdmin($row['keterangan']); ?>
                                            </p>

                                        </div>

                                        <!-- Tombol pengelolaan -->
                                        <div class="card-footer bg-white">

                                            <a href="?page=edit_portofolio&id=<?= (int) $row['id']; ?>"
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                                Edit
                                            </a>

                                            <a href="?page=hapus_portofolio&id=<?= (int) $row['id']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Yakin ingin menghapus portofolio ini?')">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </a>

                                        </div>

                                    </div>

                                </div>

                            <?php } ?>

                        </div>

                    <?php } else { ?>

                        <div class="text-center py-5">

                            <i class="bi bi-images fs-1 text-secondary"></i>

                            <h5 class="mt-3">Belum Ada Portofolio</h5>

                            <p class="text-secondary">
                                Silakan tambahkan contoh hasil editing terlebih dahulu.
                            </p>

                            <a href="?page=tambah_portofolio" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i>
                                Tambah Portofolio
                            </a>

                        </div>

                    <?php } ?>

                </div>
            </div>

        </div>
    </div>

</main>

<!-- Tampilan foto ukuran besar -->
<div
    id="modalFotoAdmin"
    onclick="tutupFotoAdmin()"
    style="display: none; position: fixed; z-index: 9999; inset: 0; background: rgba(0,0,0,0.9); align-items: center; justify-content: center; padding: 20px;"
>

    <button
        type="button"
        onclick="tutupFotoAdmin()"
        style="position: absolute; top: 20px; right: 25px; border: none; background: transparent; color: white; font-size: 35px; cursor: pointer;"
    >
        &times;
    </button>

    <img
        id="fotoBesarAdmin"
        src=""
        alt=""
        style="max-width: 95%; max-height: 90vh; object-fit: contain;"
        onclick="event.stopPropagation()"
    >

</div>

<script>
function lihatFotoAdmin(src, judul) {
    document.getElementById('fotoBesarAdmin').src = src;
    document.getElementById('fotoBesarAdmin').alt = judul;
    document.getElementById('modalFotoAdmin').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function tutupFotoAdmin() {
    document.getElementById('modalFotoAdmin').style.display = 'none';
    document.getElementById('fotoBesarAdmin').src = '';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        tutupFotoAdmin();
    }
});
</script>

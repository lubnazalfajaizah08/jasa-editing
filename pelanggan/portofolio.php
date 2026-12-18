<?php
// Mengambil semua data portofolio
$data = $db->show("portofolio");

// Fungsi untuk mengamankan teks
function aman($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Portofolio</h3>
            <p class="text-secondary mb-0">
                Lihat berbagai contoh hasil editing dari Jasa Editing Ell.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <?php if (!empty($data)) { ?>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

                    <?php foreach ($data as $row) {

                        $nama_file = basename($row['link_video'] ?? '');
                        $file = "../uploads/portofolio/" . $nama_file;

                        $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

                        $format_gambar = ['jpg', 'jpeg', 'png', 'webp'];
                        $format_video = ['mp4', 'webm'];

                        $file_asli = __DIR__ . '/../uploads/portofolio/' . $nama_file;
                    ?>

                        <div class="col">

                            <div class="card h-100 shadow-sm">

                                <?php if (
                                    in_array($ekstensi, $format_gambar) &&
                                    file_exists($file_asli)
                                ) { ?>

                                    <!-- Foto bisa diklik untuk diperbesar -->
                                    <div
                                        class="d-flex align-items-center justify-content-center bg-light"
                                        style="height: 250px; padding: 10px;"
                                    >
                                        <img
                                            src="<?= aman($file); ?>"
                                            alt="<?= aman($row['judul']); ?>"
                                            onclick="lihatFoto(this.src, this.alt)"
                                            style="max-width: 100%; max-height: 100%; object-fit: contain; cursor: zoom-in;"
                                        >
                                    </div>

                                <?php } elseif (
                                    in_array($ekstensi, $format_video) &&
                                    file_exists($file_asli)
                                ) { ?>

                                    <!-- Video dapat diputar langsung -->
                                    <div class="bg-dark d-flex align-items-center justify-content-center"
                                         style="height: 250px;">

                                        <video
                                            controls
                                            preload="metadata"
                                            style="width: 100%; height: 100%; object-fit: contain;"
                                        >
                                            <source
                                                src="<?= aman($file); ?>"
                                                type="<?= $ekstensi == 'webm' ? 'video/webm' : 'video/mp4'; ?>"
                                            >
                                            Browser tidak mendukung pemutar video.
                                        </video>

                                    </div>

                                <?php } else { ?>

                                    <div
                                        class="d-flex align-items-center justify-content-center bg-light text-secondary"
                                        style="height: 250px;"
                                    >
                                        <div class="text-center">
                                            <i class="bi bi-image fs-1"></i>
                                            <p class="mb-0">Media tidak tersedia</p>
                                        </div>
                                    </div>

                                <?php } ?>

                                <div class="card-body">

                                    <h5 class="card-title">
                                        <?= aman($row['judul']); ?>
                                    </h5>

                                    <p class="card-text text-secondary">
                                        <?= aman($row['keterangan']); ?>
                                    </p>

                                    <?php if (
                                        in_array($ekstensi, $format_gambar) &&
                                        file_exists($file_asli)
                                    ) { ?>
                                        <small class="text-primary">
                                            <i class="bi bi-zoom-in"></i>
                                            Klik foto untuk melihat lebih detail.
                                        </small>
                                    <?php } ?>

                                </div>

                            </div>

                        </div>

                    <?php } ?>

                </div>

            <?php } else { ?>

                <div class="card shadow-sm">
                    <div class="card-body text-center py-5">

                        <i class="bi bi-images fs-1 text-secondary"></i>

                        <h5 class="mt-3">
                            Belum Ada Portofolio
                        </h5>

                        <p class="text-secondary mb-0">
                            Contoh hasil editing akan ditampilkan di sini.
                        </p>

                    </div>
                </div>

            <?php } ?>

        </div>
    </div>

</main>

<!-- Tampilan foto ukuran besar -->
<div
    id="modalFoto"
    onclick="tutupFoto()"
    style="display: none; position: fixed; z-index: 9999; inset: 0; background: rgba(0,0,0,0.9); align-items: center; justify-content: center; padding: 20px;"
>

    <button
        type="button"
        onclick="tutupFoto()"
        style="position: absolute; top: 20px; right: 25px; border: none; background: transparent; color: white; font-size: 35px; cursor: pointer;"
    >
        &times;
    </button>

    <img
        id="fotoBesar"
        src=""
        alt=""
        style="max-width: 95%; max-height: 90vh; object-fit: contain;"
        onclick="event.stopPropagation()"
    >

</div>

<script>
// Membuka foto dalam ukuran besar
function lihatFoto(src, judul) {
    document.getElementById('fotoBesar').src = src;
    document.getElementById('fotoBesar').alt = judul;
    document.getElementById('modalFoto').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

// Menutup tampilan foto
function tutupFoto() {
    document.getElementById('modalFoto').style.display = 'none';
    document.getElementById('fotoBesar').src = '';
    document.body.style.overflow = '';
}

// Menutup foto menggunakan tombol Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        tutupFoto();
    }
});
</script>

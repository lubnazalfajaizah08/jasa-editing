<?php
// Mengambil data kategori dari database
$kategori = $db->show("kategori");

$pesan = "";

// Memeriksa apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $data = [
        'id_kategori' => $_POST['id_kategori'],
        'nama_layanan' => trim($_POST['nama_layanan']),
        'deskripsi' => trim($_POST['deskripsi']),
        'harga' => $_POST['harga'],
        'durasi_hari' => $_POST['durasi_hari']
    ];

    // Validasi data sebelum disimpan
    if (
        $data['id_kategori'] != '' &&
        $data['nama_layanan'] != '' &&
        is_numeric($data['harga']) &&
        $data['harga'] > 0 &&
        is_numeric($data['durasi_hari']) &&
        $data['durasi_hari'] > 0
    ) {
        // Menyimpan data ke tabel layanan
        $simpan = $db->insert("layanan", $data);

        if ($simpan) {
            header("Location: index.php?page=layanan");
            exit;
        } else {
            $pesan = "Data layanan gagal disimpan.";
        }

    } else {
        $pesan = "Periksa kembali data yang kamu masukkan.";
    }
}
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Tambah Layanan</h3>
            <p>Tambahkan layanan editing baru.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Layanan</h3>
                </div>

                <form method="POST">
                    <div class="card-body">

                        <?php if ($pesan != '') { ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($pesan); ?>
                            </div>
                        <?php } ?>

                        <div class="mb-3">
                            <label class="form-label">Nama Layanan</label>
                            <input type="text"
                                   name="nama_layanan"
                                   class="form-control"
                                   placeholder="Masukkan nama layanan"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori"
                                    class="form-select"
                                    required>
                                <option value="">-- Pilih Kategori --</option>

                                <?php foreach ($kategori as $row) { ?>
                                    <option value="<?= $row['id']; ?>">
                                        <?= htmlspecialchars($row['nama_kategori']); ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Masukkan deskripsi layanan"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number"
                                   name="harga"
                                   class="form-control"
                                   min="1"
                                   placeholder="Contoh: 25000"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Durasi (Hari)</label>
                            <input type="number"
                                   name="durasi_hari"
                                   class="form-control"
                                   min="1"
                                   value="3"
                                   required>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>

                        <a href="index.php?page=layanan"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>

        </div>
    </div>

</main>

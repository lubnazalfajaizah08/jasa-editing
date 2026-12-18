<?php
$id = $_GET['id'];

$pelanggan = $db->get("users", [
    'id' => $id,
    'role' => 'pelanggan'
]);

$pesan = "";

if (!$pelanggan) {
    echo "Data pelanggan tidak ditemukan.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $data = [
        'nama_lengkap' => trim($_POST['nama_lengkap']),
        'user' => trim($_POST['user']),
        'no_whatsapp' => trim($_POST['no_whatsapp'])
    ];

    if (
        $data['nama_lengkap'] != '' &&
        $data['user'] != ''
    ) {

        $ubah = $db->save("users", $data, [
            'id' => $id,
            'role' => 'pelanggan'
        ]);

        if ($ubah) {
            header("Location: index.php?page=pelanggan");
            exit;
        } else {
            $pesan = "Data pelanggan gagal diperbarui.";
        }

    } else {
        $pesan = "Nama lengkap dan username wajib diisi.";
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Edit Data Pelanggan</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Pelanggan</h3>
                </div>

                <form method="POST">
                    <div class="card-body">

                        <?php if ($pesan != '') { ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($pesan); ?>
                            </div>
                        <?php } ?>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                   name="nama_lengkap"
                                   class="form-control"
                                   value="<?= htmlspecialchars($pelanggan['nama_lengkap']); ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text"
                                   name="user"
                                   class="form-control"
                                   value="<?= htmlspecialchars($pelanggan['user']); ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text"
                                   name="no_whatsapp"
                                   class="form-control"
                                   value="<?= htmlspecialchars($pelanggan['no_whatsapp'] ?? ''); ?>">
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="index.php?page=pelanggan"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</main>

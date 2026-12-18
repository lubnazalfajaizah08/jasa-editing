<?php
$data = $db->getWhere("users", ['role' => 'pelanggan']);
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Data Pelanggan</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pelanggan</h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>No. WhatsApp</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>

                            <?php foreach ($data as $row) { ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td><?= htmlspecialchars($row['user']); ?></td>
                                    <td><?= htmlspecialchars($row['no_whatsapp'] ?? '-'); ?></td>
                                    <td><a href="?page=edit_pelanggan&id=<?= $row['id']; ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>
                                        <a href="?page=hapus_pelanggan&id=<?= $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>

                            <?php if (count($data) == 0) { ?>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Belum ada pelanggan terdaftar.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</main>

<?php
try {
    $data = $db->sql("
        SELECT
            revisi.*,
            pesanan.status_pesanan,
            pesanan.revisi_terpakai,
            pesanan.batas_revisi,
            pesanan.id AS id_pesanan,
            users.nama_lengkap,
            layanan.nama_layanan
        FROM revisi
        INNER JOIN pesanan ON revisi.id_pesanan = pesanan.id
        INNER JOIN users ON pesanan.id_pelanggan = users.id
        INNER JOIN layanan ON pesanan.id_layanan = layanan.id
        ORDER BY revisi.waktu_revisi DESC
    ");
} catch (Throwable $e) {
    $data = [];
    $error_revisi = $e->getMessage();
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Pengajuan Revisi</h3>
            <p>Daftar pengajuan revisi dari pelanggan.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <?php if (!empty($error_revisi)) { ?>
                <div class="alert alert-danger">
                    Gagal mengambil data revisi:
                    <?= htmlspecialchars($error_revisi); ?>
                </div>
            <?php } ?>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Pengajuan Revisi</h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Layanan</th>
                                <th>Revisi Ke</th>
                                <th>Catatan Revisi</th>
                                <th>Tanggal</th>
                                <th>Status Pesanan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($data)) { ?>
                                <?php $no = 1; ?>
                                <?php foreach ($data as $row) { ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($row['nama_lengkap']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['nama_layanan']); ?>
                                        </td>

                                        <td>
                                            <?= (int) $row['revisi_ke']; ?>
                                            dari
                                            <?= (int) $row['batas_revisi']; ?>
                                        </td>

                                        <td>
                                            <?= nl2br(htmlspecialchars($row['catatan_revisi'])); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['waktu_revisi']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['status_pesanan']); ?>
                                        </td>

                                        <td>
                                            <?php if (!empty($row['hasil_revisi'])) { ?>

                                                <span class="badge bg-success">
                                                    Revisi Selesai
                                                </span>

                                            <?php } elseif ($row['status_pesanan'] == 'diproses') { ?>

                                                <a
                                                    href="index.php?page=kirim_hasil&id=<?= (int) $row['id_pesanan']; ?>"
                                                    class="btn btn-primary btn-sm"
                                                >
                                                    Proses Revisi
                                                </a>

                                            <?php } else { ?>

                                                <span class="badge bg-secondary">
                                                    Menunggu Proses
                                                </span>

                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="8" class="text-center">
                                        Belum ada pengajuan revisi.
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
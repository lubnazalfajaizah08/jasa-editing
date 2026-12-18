<?php
$data = [];
$error_pesanan = '';

try {
    $data = $db->sql("
        SELECT
            pesanan.*,
            users.nama_lengkap,
            layanan.nama_layanan
        FROM pesanan
        INNER JOIN users
            ON pesanan.id_pelanggan = users.id
        INNER JOIN layanan
            ON pesanan.id_layanan = layanan.id
        ORDER BY pesanan.waktu_pesan DESC
    ");
} catch (Throwable $e) {
    $error_pesanan = $e->getMessage();
}
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Data Pesanan</h3>
            <p>Kelola pesanan dan pantau proses pengerjaan pelanggan.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <?php if ($error_pesanan !== '') { ?>

                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan saat mengambil data pesanan.</strong>
                    <br>
                    <?= htmlspecialchars($error_pesanan); ?>
                </div>

            <?php } else { ?>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Pesanan Pelanggan</h3>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Pelanggan</th>
                                    <th>Layanan</th>
                                    <th>Total Harga</th>
                                    <th>DP</th>
                                    <th>Sisa Pelunasan</th>
                                    <th>Status DP</th>
                                    <th>Status Pelunasan</th>
                                    <th>Status Pesanan</th>
                                    <th>Revisi</th>
                                    <th>Waktu Pesan</th>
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
                                                <?= htmlspecialchars($row['nama_lengkap'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['nama_layanan'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format((float)($row['total_harga'] ?? 0), 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format((float)($row['nominal_dp'] ?? 0), 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format(
                                                    (float)($row['total_harga'] ?? 0) -
                                                    (float)($row['nominal_dp'] ?? 0),
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['status_dp'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['status_pelunasan'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <?php
                                                $status = $row['status_pesanan'] ?? '';
                                                $warna = 'secondary';

                                                if ($status == 'menunggu') {
                                                    $warna = 'warning';
                                                } elseif ($status == 'diproses') {
                                                    $warna = 'info';
                                                } elseif ($status == 'dikirim') {
                                                    $warna = 'primary';
                                                } elseif ($status == 'selesai') {
                                                    $warna = 'success';
                                                } elseif ($status == 'dibatalkan') {
                                                    $warna = 'danger';
                                                }
                                                ?>

                                                <span class="badge bg-<?= $warna; ?>">
                                                    <?= htmlspecialchars($status ?: '-'); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= (int)($row['revisi_terpakai'] ?? 0); ?>
                                                /
                                                <?= (int)($row['batas_revisi'] ?? 0); ?>
                                                kali
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['waktu_pesan'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <a href="?page=edit_pesanan&id=<?= (int)$row['id']; ?>"
                                                   class="btn btn-warning btn-sm mb-1">
                                                    Edit Status
                                                </a>

                                                <?php if (
                                                    ($row['status_dp'] ?? '') == 'lunas' &&
                                                    ($row['status_pesanan'] ?? '') == 'diproses'
                                                ) { ?>

                                                    <a href="?page=kirim_hasil&id=<?= (int)$row['id']; ?>"
                                                       class="btn btn-success btn-sm mb-1">
                                                        Kirim Hasil
                                                    </a>

                                                <?php } ?>
                                            </td>
                                        </tr>

                                    <?php } ?>

                                <?php } else { ?>

                                    <tr>
                                        <td colspan="12" class="text-center">
                                            Belum ada pesanan.
                                        </td>
                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>
                    </div>
                </div>

            <?php } ?>

        </div>
    </div>

</main>
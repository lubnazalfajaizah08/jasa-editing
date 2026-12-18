<?php
// Mengambil data pembayaran beserta pelanggan dan pesanan
$data = $db->sql("
    SELECT
        pembayaran.*,
        pesanan.id AS nomor_pesanan,
        users.nama_lengkap
    FROM pembayaran
    INNER JOIN pesanan
        ON pembayaran.id_pesanan = pesanan.id
    INNER JOIN users
        ON pesanan.id_pelanggan = users.id
    ORDER BY pembayaran.waktu_bayar DESC
");
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Data Pembayaran</h3>
            <p>Periksa dan verifikasi pembayaran pelanggan.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pembayaran Pelanggan</h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Pelanggan</th>
                                <th>ID Pesanan</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Bukti Transfer</th>
                                <th>Status</th>
                                <th>Waktu Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if ($data && count($data) > 0) { ?>

                                <?php $no = 1; ?>

                                <?php foreach ($data as $row) { ?>

                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($row['nama_lengkap']); ?>
                                        </td>

                                        <td>
                                            #<?= (int) $row['nomor_pesanan']; ?>
                                        </td>

                                        <td>
                                            <?php if ($row['jenis'] == 'dp') { ?>
                                                <span class="badge bg-info">DP</span>
                                            <?php } else { ?>
                                                <span class="badge bg-primary">Pelunasan</span>
                                            <?php } ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <?php if (!empty($row['bukti_transfer'])) { ?>

                                                <?php
                                                // Menyiapkan alamat file bukti transfer
                                                $file_bukti = '../uploads/bukti_pembayaran/' .
                                                    basename($row['bukti_transfer']);
                                                ?>

                                                <a href="<?= htmlspecialchars($file_bukti); ?>"
                                                   target="_blank"
                                                   class="btn btn-sm btn-info">
                                                    Lihat Bukti
                                                </a>

                                            <?php } else { ?>

                                                <span class="text-danger">
                                                    Tidak ada bukti
                                                </span>

                                            <?php } ?>
                                        </td>

                                        <td>
                                            <?php
                                            // Menentukan warna berdasarkan status pembayaran
                                            $warna = 'warning';

                                            if ($row['status'] == 'diterima') {
                                                $warna = 'success';
                                            } elseif ($row['status'] == 'ditolak') {
                                                $warna = 'danger';
                                            }
                                            ?>

                                            <span class="badge bg-<?= $warna; ?>">
                                                <?= htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['waktu_bayar']); ?>
                                        </td>

                                        <td>
                                            <?php if ($row['status'] == 'menunggu') { ?>

                                                <a href="?page=verifikasi_pembayaran&id=<?= (int) $row['id']; ?>"
                                                   class="btn btn-sm btn-primary">
                                                    Verifikasi
                                                </a>

                                            <?php } else { ?>

                                                <span class="text-muted">
                                                    Sudah diverifikasi
                                                </span>

                                            <?php } ?>
                                        </td>
                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="9" class="text-center">
                                        Belum ada pembayaran.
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

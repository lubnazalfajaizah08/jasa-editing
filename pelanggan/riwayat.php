<?php
// Mengambil ID pelanggan yang sedang login
$id_pelanggan = (int) $_SESSION['id_user'];

// Mengambil riwayat pesanan beserta nama layanan
$data = $db->sql("
    SELECT pesanan.*, layanan.nama_layanan
    FROM pesanan
    INNER JOIN layanan ON pesanan.id_layanan = layanan.id
    WHERE pesanan.id_pelanggan = $id_pelanggan
    ORDER BY pesanan.waktu_pesan DESC
");
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Riwayat Pesanan</h3>
            <p>Lihat daftar pesanan dan perkembangan pengerjaan layananmu.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Layanan</th>
                                    <th>Total Harga</th>
                                    <th>DP</th>
                                    <th>Sisa Pelunasan</th>
                                    <th>Status DP</th>
                                    <th>Status Pelunasan</th>
                                    <th>Status Pesanan</th>
                                    <th>Tanggal Pesan</th>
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
                                                <?= htmlspecialchars($row['nama_layanan']); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format($row['nominal_dp'], 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format(
                                                    $row['total_harga'] - $row['nominal_dp'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['status_dp']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['status_pelunasan']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['status_pesanan']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['waktu_pesan']); ?>
                                            </td>

                                            <td>
                                                <!-- Tombol detail pesanan -->
                                                <a href="?page=detail&id=<?= (int) $row['id']; ?>"
                                                   class="btn btn-sm btn-info mb-1">
                                                    Detail
                                                </a>

                                                <?php if ($row['status_dp'] == 'belum dibayar') { ?>

                                                    <a href="?page=bayar&id=<?= (int) $row['id']; ?>"
                                                       class="btn btn-sm btn-primary mb-1">
                                                        Bayar DP
                                                    </a>

                                                <?php } elseif ($row['status_dp'] == 'menunggu verifikasi') { ?>

                                                    <span class="badge bg-warning text-dark">
                                                        Menunggu Verifikasi DP
                                                    </span>

                                                <?php } elseif (
                                                    $row['status_dp'] == 'lunas' &&
                                                    $row['status_pesanan'] == 'dikirim' &&
                                                    $row['status_pelunasan'] == 'belum dibayar'
                                                ) { ?>

                                                    <a href="?page=bayar&id=<?= (int) $row['id']; ?>"
                                                       class="btn btn-sm btn-success mb-1">
                                                        Bayar Pelunasan
                                                    </a>

                                                <?php } elseif ($row['status_pelunasan'] == 'menunggu verifikasi') { ?>

                                                    <span class="badge bg-warning text-dark">
                                                        Menunggu Verifikasi Pelunasan
                                                    </span>

                                                <?php } elseif ($row['status_pelunasan'] == 'lunas') { ?>

                                                    <span class="badge bg-success">
                                                        Pembayaran Lunas
                                                    </span>

                                                <?php } else { ?>

                                                    <span class="badge bg-secondary">
                                                        Belum Tersedia
                                                    </span>

                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                <?php } else { ?>

                                    <tr>
                                        <td colspan="10" class="text-center">
                                            Belum ada pesanan.
                                        </td>
                                    </tr>

                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <a href="?page=layanan" class="btn btn-primary">
                        Pesan Layanan
                    </a>

                </div>
            </div>

        </div>
    </div>
</main>

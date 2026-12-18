<?php
$data = $db->show("layanan");
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Data Layanan</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="./">Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                Data Layanan
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Daftar Layanan Editing</h3>

                    <div class="card-tools">
                        <a href="?page=tambah_layanan"
                           class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i>
                            Tambah Layanan
                        </a>
                    </div>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Layanan</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Durasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>

                            <?php foreach ($data as $row) { ?>

                            <tr>
                                <td><?=$no++;?></td>

                                <td>
                                    <?=htmlspecialchars($row['nama_layanan']);?>
                                </td>

                                <td>
                                    <?=htmlspecialchars($row['deskripsi'] ?? '-');?>
                                </td>

                                <td>
                                    Rp <?=number_format($row['harga'], 0, ',', '.');?>
                                </td>

                                <td>
                                    <?=$row['durasi_hari'];?> hari
                                </td>

                                <td>
                                    <a href="?page=edit_layanan&id=<?=$row['id'];?>"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>

                                    <a href="?page=hapus_layanan&id=<?=$row['id'];?>"
                                       class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                        Hapus
                                    </a>
                                </td>
                            </tr>

                            <?php } ?>

                            <?php if (empty($data)) { ?>
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data layanan.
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

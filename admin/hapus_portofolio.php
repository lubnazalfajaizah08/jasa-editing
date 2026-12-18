<?php
// Mengambil ID portofolio
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data portofolio sebelum dihapus
$portofolio = $db->get("portofolio", ['id' => $id]);

if ($portofolio) {

    // Menghapus data dari database
    $hapus = $db->del("portofolio", ['id' => $id]);

    if ($hapus) {

        // Menghapus file foto atau video
        $nama_file = $portofolio['link_video'] ?? '';

        if ($nama_file != '') {

            $lokasi_file = '../uploads/portofolio/' . basename($nama_file);

            if (is_file($lokasi_file)) {
                unlink($lokasi_file);
            }
        }

        echo "<script>
            alert('Portofolio berhasil dihapus!');
            window.location='index.php?page=portofolio';
        </script>";

    } else {

        echo "<script>
            alert('Portofolio gagal dihapus!');
            window.location='index.php?page=portofolio';
        </script>";
    }

} else {

    echo "<script>
        alert('Data portofolio tidak ditemukan!');
        window.location='index.php?page=portofolio';
    </script>";
}
?>

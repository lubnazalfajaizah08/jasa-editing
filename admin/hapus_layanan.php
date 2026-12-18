<?php
// Mengambil ID layanan dari URL
$id = $_GET['id'];

// Menghapus data berdasarkan ID
$hapus = $db->del("layanan", ['id' => $id]);

if ($hapus) {
    echo "<script>
        alert('Layanan berhasil dihapus!');
        window.location='index.php?page=layanan';
    </script>";
} else {
    echo "<script>
        alert('Layanan gagal dihapus!');
        window.location='index.php?page=layanan';
    </script>";
}
?>

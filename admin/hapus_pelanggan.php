
<?php
$id = $_GET['id'];

// Memastikan data yang dihapus adalah pelanggan
$pelanggan = $db->get("users", [
    'id' => $id,
    'role' => 'pelanggan'
]);

if (!$pelanggan) {
    echo "<script>
        alert('Data pelanggan tidak ditemukan!');
        window.location='index.php?page=pelanggan';
    </script>";
    exit;
}

// Menghapus data pelanggan
$hapus = $db->del("users", [
    'id' => $id,
    'role' => 'pelanggan'
]);

if ($hapus) {
    echo "<script>
        alert('Data pelanggan berhasil dihapus!');
        window.location='index.php?page=pelanggan';
    </script>";
} else {
    echo "<script>
        alert('Data pelanggan gagal dihapus!');
        window.location='index.php?page=pelanggan';
    </script>";
}
?>

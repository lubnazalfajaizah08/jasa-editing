
<?php

$folder_proyek = dirname(__DIR__);
$folder_uploads = $folder_proyek . '/uploads';
$folder_portofolio = $folder_uploads . '/portofolio';

echo "<h3>Pengecekan Folder Portofolio</h3>";

echo "Lokasi proyek: " . $folder_proyek . "<br>";
echo "Lokasi uploads: " . $folder_uploads . "<br>";
echo "Lokasi portofolio: " . $folder_portofolio . "<br><br>";

echo "Folder proyek: " . (is_dir($folder_proyek) ? "ADA" : "TIDAK ADA") . "<br>";
echo "Folder uploads: " . (is_dir($folder_uploads) ? "ADA" : "TIDAK ADA") . "<br>";
echo "Folder portofolio: " . (is_dir($folder_portofolio) ? "ADA" : "TIDAK ADA") . "<br>";

if (!is_dir($folder_portofolio)) {
    $hasil = @mkdir($folder_portofolio, 0777, true);

    echo "Percobaan membuat folder: " . ($hasil ? "BERHASIL" : "GAGAL") . "<br>";
}

echo "Folder portofolio sekarang: " . (is_dir($folder_portofolio) ? "ADA" : "TIDAK ADA") . "<br>";
echo "Folder bisa ditulisi: " . (is_writable($folder_portofolio) ? "YA" : "TIDAK") . "<br>";

?>

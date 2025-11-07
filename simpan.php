<?php
include "koneksi.php";

$nama           = $_POST['nama'];
$tanggal_lahir  = $_POST['tanggal_lahir'];
$nomor_anggota  = $_POST['nomor_anggota'];
$jabatan        = $_POST['jabatan'];

// Upload foto
$target_dir = "uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}
$foto_name = time() . "_" . basename($_FILES["foto"]["name"]);
$target_file = $target_dir . $foto_name;
move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);

// Simpan ke database
$sql = "INSERT INTO anggota (nama, tanggal_lahir, nomor_anggota, foto, jabatan)
        VALUES ('$nama', '$tanggal_lahir', '$nomor_anggota', '$foto_name', '$jabatan')";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil disimpan. <a href='laporan.php'>Lihat Laporan</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>

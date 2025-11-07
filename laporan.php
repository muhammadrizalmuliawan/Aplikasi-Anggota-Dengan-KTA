<?php
include "koneksi.php";

$cari = "";
if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    $query = "SELECT * FROM anggota WHERE nama LIKE '%$cari%' OR nomor_anggota LIKE '%$cari%'";
} else {
    $query = "SELECT * FROM anggota";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Anggota</title>
</head>
<body>
<h2>Laporan Anggota</h2>

<form method="GET">
  <input type="text" name="cari" placeholder="Cari nama / nomor anggota" value="<?= htmlspecialchars($cari) ?>">
  <button type="submit">Cari</button>
</form>

<br>
<table border="1" cellpadding="8">
<tr>
  <th>Foto</th>
  <th>Nama</th>
  <th>Tanggal Lahir</th>
  <th>Nomor Anggota</th>
  <th>Jabatan</th>
  <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><img src="uploads/<?= $row['foto'] ?>" width="80"></td>
  <td><?= $row['nama'] ?></td>
  <td><?= $row['tanggal_lahir'] ?></td>
  <td><?= $row['nomor_anggota'] ?></td>
  <td><?= $row['jabatan'] ?></td>
  <td><a href="cetak_kartu.php?id=<?= $row['id'] ?>" target="_blank">Cetak Kartu</a></td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.php">+ Tambah Anggota</a>

</body>
</html>

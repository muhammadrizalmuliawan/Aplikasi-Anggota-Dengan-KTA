<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Input Anggota</title>
</head>
<body>
<h2>Form Input Anggota</h2>

<form action="simpan.php" method="POST" enctype="multipart/form-data">
  <label>Nama:</label><br>
  <input type="text" name="nama" required><br><br>

  <label>Tanggal Lahir:</label><br>
  <input type="date" name="tanggal_lahir" required><br><br>

  <label>Nomor Anggota:</label><br>
  <input type="text" name="nomor_anggota" required><br><br>

  <label>Jabatan:</label><br>
  <input type="text" name="jabatan" required><br><br>

  <label>Foto:</label><br>
  <input type="file" name="foto" accept="image/*" required><br><br>

  <button type="submit">Simpan</button>  <button><a href="input_anggota.php">Tambah Anggota</a> </button>
</form>

<br>
<a href="laporan.php">Lihat Laporan Anggota</a>

</body>
</html>

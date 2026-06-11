<!DOCTYPE html>
<html>
<head>
    <title>Tambah Prodi</title>
</head>
<body>

<h2>Tambah Data Prodi</h2>

<form action="<?= base_url('/prodi/simpan'); ?>" method="post">

    <label>Kode Prodi</label><br>
    <input type="text" name="kd_prodi" required>
    <br><br>

    <label>Nama Prodi</label><br>
    <input type="text" name="nama_prodi" required>
    <br><br>

    <button type="submit">Simpan</button>
    <a href="<?= base_url('/prodi'); ?>">Kembali</a>

</form>

</body>
</html>
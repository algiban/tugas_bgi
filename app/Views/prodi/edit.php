<!DOCTYPE html>
<html>
<head>
    <title>Edit Prodi</title>
</head>
<body>

<h2>Edit Data Prodi</h2>

<form action="<?= base_url('/prodi/update/' . $prodi['kd_prodi']); ?>" method="post">

    <label>Kode Prodi</label><br>
    <input type="text" name="kd_prodi" value="<?= $prodi['kd_prodi']; ?>" readonly>
    <br><br>

    <label>Nama Prodi</label><br>
    <input type="text" name="nama_prodi" value="<?= $prodi['nama_prodi']; ?>" required>
    <br><br>

    <button type="submit">Update</button>
    <a href="<?= base_url('/prodi'); ?>">Kembali</a>

</form>

</body>
</html>
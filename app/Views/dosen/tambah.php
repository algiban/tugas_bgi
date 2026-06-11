<!DOCTYPE html>
<html>
<head>
    <title>Tambah Dosen</title>
</head>
<body>

<h2>Tambah Data Dosen</h2>

<form action="<?= base_url('/dosen/simpan'); ?>" method="post">

    <label>Kode Dosen</label><br>
    <input type="text" name="kd_dosen" required>
    <br><br>

    <label>Nama Dosen</label><br>
    <input type="text" name="nama_dosen" required>
    <br><br>

    <label>Alamat</label><br>
    <input type="text" name="alamat" required>
    <br><br>

    <label>Prodi</label><br>
    <select name="kd_prodi" required>
        <option value="">-- Pilih Prodi --</option>
        <?php foreach ($prodi as $p): ?>
            <option value="<?= $p['kd_prodi']; ?>">
                <?= $p['kd_prodi'] . ' - ' . $p['nama_prodi']; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Simpan</button>
    <a href="<?= base_url('/dosen'); ?>">Kembali</a>

</form>

</body>
</html>
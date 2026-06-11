<!DOCTYPE html>
<html>
<head>
    <title>Edit Dosen</title>
</head>
<body>

<h2>Edit Data Dosen</h2>

<form action="<?= base_url('/dosen/update/' . $dosen['kd_dosen']); ?>" method="post">

    <label>Kode Dosen</label><br>
    <input type="text" name="kd_dosen" value="<?= $dosen['kd_dosen']; ?>" readonly>
    <br><br>

    <label>Nama Dosen</label><br>
    <input type="text" name="nama_dosen" value="<?= $dosen['nama_dosen']; ?>" required>
    <br><br>

    <label>Alamat</label><br>
    <input type="text" name="alamat" value="<?= $dosen['alamat']; ?>" required>
    <br><br>

    <label>Prodi</label><br>
    <select name="kd_prodi" required>
        <option value="">-- Pilih Prodi --</option>

        <?php foreach ($prodi as $p): ?>
            <option value="<?= $p['kd_prodi']; ?>"
                <?= $p['kd_prodi'] == $dosen['kd_prodi'] ? 'selected' : ''; ?>>
                <?= $p['nama_prodi']; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Update</button>
    <a href="<?= base_url('/dosen'); ?>">Kembali</a>

</form>

</body>
</html>
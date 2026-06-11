<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>

<h2>Edit Mahasiswa</h2>

<form action="/mahasiswa/update/<?= $mahasiswa['nim']; ?>" method="post">
    <label>NIM</label><br>
    <input type="text" name="nim" value="<?= $mahasiswa['nim']; ?>" readonly><br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= $mahasiswa['nama']; ?>" required><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required><?= $mahasiswa['alamat']; ?></textarea><br><br>

    <label>Program Studi</label><br>
    <select name="kd_prodi" required>
        <?php foreach ($prodi as $p): ?>
            <option value="<?= $p['kd_prodi']; ?>" 
                <?= $p['kd_prodi'] == $mahasiswa['kd_prodi'] ? 'selected' : ''; ?>>
                <?= $p['nama_prodi']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <button type="submit">Update</button>
    <a href="/mahasiswa">Kembali</a>
</form>

</body>
</html>
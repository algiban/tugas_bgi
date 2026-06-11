<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>

<h2>Tambah Mahasiswa</h2>

<form action="/mahasiswa/simpan" method="post">
    <label>NIM</label><br>
    <input type="text" name="nim" required><br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required></textarea><br><br>

    <label>Program Studi</label><br>
    <select name="kd_prodi" required>
        <option value="">-- Pilih Prodi --</option>
        <?php foreach ($prodi as $p): ?>
            <option value="<?= $p['kd_prodi']; ?>">
                <?= $p['kd_prodi'], " - ", $p['nama_prodi']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <button type="submit">Simpan</button>
    <a href="/mahasiswa">Kembali</a>
</form>

</body>
</html>
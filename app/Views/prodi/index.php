<!DOCTYPE html>
<html>
<head>
    <title>Data Prodi</title>
</head>
<body>

<h2>Data Prodi</h2>

<a href="<?= base_url('/prodi/tambah'); ?>">Tambah Prodi</a>
<a href="<?= base_url('/mahasiswa'); ?>"> Mahasiswa</a>
<a href="<?= base_url('/dosen'); ?>">Dosen</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Kode Prodi</th>
        <th>Nama Prodi</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php foreach ($prodi as $p): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $p['kd_prodi']; ?></td>
            <td><?= $p['nama_prodi']; ?></td>
            <td>
                <a href="<?= base_url('/prodi/edit/' . $p['kd_prodi']); ?>">Edit</a> |
                <a href="<?= base_url('/prodi/hapus/' . $p['kd_prodi']); ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<br>

</body>
</html>
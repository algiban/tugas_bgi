<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
</head>
<body>

<h2>Data Dosen</h2>

<a href="<?= base_url('/dosen/tambah'); ?>">Tambah Dosen</a>
<a href="<?= base_url('/mahasiswa'); ?>">Mahasiswa</a>
<a href="<?= base_url('/prodi'); ?>">Prodi</a> 
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Kode Dosen</th>
        <th>Nama Dosen</th>
        <th>Alamat</th>
        <th>Prodi</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php foreach ($dosen as $d): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['kd_dosen']; ?></td>
            <td><?= $d['nama_dosen']; ?></td>
            <td><?= $d['alamat']; ?></td>
            <td><?= $d['nama_prodi'] ?? '-'; ?></td>
            <td>
                <a href="<?= base_url('/dosen/edit/' . $d['kd_dosen']); ?>">Edit</a> |
                <a href="<?= base_url('/dosen/hapus/' . $d['kd_dosen']); ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="<?= base_url('/prodi'); ?>">Lihat Data Prodi</a>

</body>
</html>
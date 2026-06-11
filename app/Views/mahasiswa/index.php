<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<a href="/mahasiswa/tambah">Tambah Mahasiswa</a>|
<a href="/prodi">Prodi</a> 
<a href="/dosen">Dosen</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>NO</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Prodi</th>
        <th>Aksi</th>
    </tr>

    <?php
     $no = 1;
     foreach ($mahasiswa as $m): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $m['nim']; ?></td>
        <td><?= $m['nama']; ?></td>
        <td><?= $m['alamat']; ?></td>
        <td><?= $m['nama_prodi']; ?></td>
        <td>
            <a href="/mahasiswa/edit/<?= $m['nim']; ?>">Edit</a> |
            <a href="/mahasiswa/hapus/<?= $m['nim']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
<?php
include_once(__DIR__ . '/../../models/Inventaris_model.php');
$model = new Inventaris_model();
$data = $model->getAll();
?>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f7f7f7;
}
h2 {
    color: #333;
}
table {
    border-collapse: collapse;
    width: 100%;
    background: #fff;
}
th, td {
    border: 1px solid #ccc;
    padding: 8px 12px;
    text-align: left;
}
th {
    background: #f0f0f0;
}
a {
    color: #007bff;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
form {
    background: #fff;
    padding: 20px;
    border: 1px solid #ccc;
    width: 400px;
    margin-bottom: 20px;
}
input[type="text"], input[type="number"], textarea {
    width: 100%;
    padding: 6px;
    margin: 4px 0 10px 0;
    border: 1px solid #ccc;
    border-radius: 3px;
}
button {
    background: #007bff;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 3px;
    cursor: pointer;
}
button:hover {
    background: #0056b3;
}
</style>
<h2>Data Inventaris</h2>
<a href="index.php?page=tambah">Tambah Inventaris</a>
<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Jumlah</th>
        <th>Kondisi</th>
        <th>Lokasi</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>
    <?php $no=1; foreach($data as $row): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
        <td><?= $row['jumlah'] ?></td>
        <td><?= htmlspecialchars($row['kondisi']) ?></td>
        <td><?= htmlspecialchars($row['lokasi']) ?></td>
        <td><?= htmlspecialchars($row['keterangan']) ?></td>
        <td>
            <a href="index.php?page=edit&id=<?= $row['id_inventaris'] ?>">Edit</a> | 
            <a href="index.php?page=hapus&id=<?= $row['id_inventaris'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
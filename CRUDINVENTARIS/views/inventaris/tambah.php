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

<h2>Tambah Inventaris</h2>
<form method="post" action="index.php?page=simpan_tambah">
    <p>Nama Barang: <input type="text" name="nama_barang" required></p>
    <p>Jumlah: <input type="number" name="jumlah" required></p>
    <p>Kondisi: <input type="text" name="kondisi" required></p>
    <p>Lokasi: <input type="text" name="lokasi" required></p>
    <p>Keterangan: <textarea name="keterangan"></textarea></p>
    <p><button type="submit">Simpan</button> <a href="index.php">Batal</a></p>
</form>
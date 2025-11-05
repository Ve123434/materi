<div class="card">
    <h2><?php echo $data['title']; ?></h2>
    <form action="<?php echo URLROOT; ?>/klien/create" method="POST">
        <div>
            <label for="id">ID Klien</label>
            <input type="text" id="id" name="id" value="(Akan dibuat otomatis)" disabled 
            style="background-color: #eee; color: #777;">
        </div>
        <div>
            <label for="nama_klien">Nama Klien: <sup>*</sup></label>
            <input type="text" name="nama_klien" value="<?php echo $data['nama_klien']; ?>">
            <span class="text-danger"><?php echo $data['errors']['nama_klien'] ?? ''; ?></span>
        </div>
        <div>
            <label for="perusahaan">Perusahaan:</label>
            <input type="text" name="perusahaan" value="<?php echo $data['perusahaan']; ?>">
        </div>
        <div>
            <label for="telepon">Telepon:</label>
            <input type="text" name="telepon" value="<?php echo $data['telepon']; ?>">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
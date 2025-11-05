<div class="card">
    <h2><?php echo $data['title']; ?></h2>
    <form action="<?php echo URLROOT; ?>/klien/edit/<?php echo $data['id']; ?>" method="POST">
        <div>
            <label for="id">ID Klien (Tidak bisa diubah)</label>
            <input type="text" id="id" name="id" value="<?php echo $data['id']; ?>" readonly 
            style="background-color: #eee; cursor: not-allowed;">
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
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
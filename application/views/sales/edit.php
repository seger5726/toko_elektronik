<div class="container-fluid">
<h2 class="h3 mb-4 text-gray-800">Edit Sales</h2>

<div class="card shadow">
    <div class="card-body">
<form method="post" action="<?= site_url('sales/update/'.$sales->id_sales); ?>">

<div class="form-group">
        <label>User Sales</label>
        <select name="id_user" class="form-control" required>
            <option value="">-- Pilih User --</option>

            <?php foreach($users as $u): ?>
                <option value="<?= $u->id_user; ?>" <?= $u->id_user == $sales->id_user ? 'selected' : ''; ?>>
                    <?= $u->username; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

<div class="form-group">
    <label>Kode Sales</label><br>
    <input type="text" name="kode_sales" class="form-control" value="<?= $sales->kode_sales; ?>" required>
</div>
<div class="form-group">
    <label>Nama Sales</label><br>
    <input type="text" name="nama_sales" class="form-control" value="<?= $sales->nama_sales; ?>" required>
</div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= site_url('sales');?>" class="btn btn-secondary">Kembali</a>

</form>
</div>
</div>
</div>
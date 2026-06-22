<div class="container-fluid">
    <h2 class="h3 mb-4 text-gray-800">Edit Produk</h2>

    <div class="card shadow">
        <div class="card-body">

            <form method="post" action="<?= site_url('produk/update/'.$produk->id_produk); ?>">

                <!-- Kode Produk -->
                 <div class="form-group mb-3">
                    <label>Kode Produk</label>
                    <input type="text"
                           name="kode_produk"
                           class="form-control"
                           value="<?= $produk->kode_produk; ?>"
                           required>
                </div>

                <!-- Nama Produk -->
                <div class="form-group mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" 
                           value="<?= $produk->nama_produk; ?>" required>
                </div>

                <!-- Harga -->
                <div class="form-group mb-3">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" 
                           value="<?= $produk->harga; ?>" required>
                </div>

                <!-- Stok -->
                <div class="form-group mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" 
                           value="<?= $produk->stok; ?>" required>
                </div>


                <!-- Button -->
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= site_url('produk'); ?>" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>
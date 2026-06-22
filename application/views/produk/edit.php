<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow border-0">

                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-edit mr-2"></i>
                        Form Edit Produk
                    </h5>
                </div>

                <div class="card-body">

                    <form action="<?= site_url('produk/update'); ?>" method="post">

                        <input type="hidden"
                               name="id_produk"
                               value="<?= $produk->id_produk; ?>">

                        <div class="form-group">
                            <label>Kode Produk</label>
                            <input type="text"
                                   name="kode_produk"
                                   class="form-control"
                                   value="<?= $produk->kode_produk; ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text"
                                   name="nama_produk"
                                   class="form-control"
                                   value="<?= $produk->nama_produk; ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Harga</label>
                            <input type="number"
                                   name="harga"
                                   class="form-control"
                                   value="<?= $produk->harga; ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number"
                                   name="stok"
                                   class="form-control"
                                   value="<?= $produk->stok; ?>"
                                   required>
                        </div>

                        <hr>

                        <button type="submit"
                                class="btn btn-warning text-white">
                            <i class="fas fa-save"></i>
                            Update
                        </button>

                        <a href="<?= site_url('produk'); ?>"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
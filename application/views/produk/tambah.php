<div class="row justify-content-center">

    <div class="col-lg-7">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-box mr-2"></i>
                    Form Tambah Produk
                </h5>
            </div>

            <div class="card-body">

                <form action="<?= site_url('produk/simpan'); ?>" method="post">

                    <div class="form-group">
                        <label>Kode Produk</label>
                        <input type="text"
                               name="kode_produk"
                               class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text"
                               name="nama_produk"
                               class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number"
                               name="harga"
                               class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number"
                               name="stok"
                               class="form-control">
                    </div>

                    <hr>

                    <button class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Simpan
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
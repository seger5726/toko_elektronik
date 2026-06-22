<div class="container-fluid">

```
<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-shopping-cart mr-2"></i>
                    Form Tambah Sales Order
                </h5>
            </div>

            <div class="card-body">

                <form method="post"
                      action="<?= site_url('sales_order/simpan'); ?>">

                    <h6 class="font-weight-bold text-primary mb-3">
                        Informasi Order
                    </h6>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pelanggan</label>
                                <select name="id_pelanggan"
                                        class="form-control"
                                        required>

                                    <option value="">
                                        -- Pilih Pelanggan --
                                    </option>

                                    <?php foreach($pelanggan as $p): ?>
                                        <option value="<?= $p->id_pelanggan; ?>">
                                            <?= $p->nama_pelanggan; ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sales</label>
                                <select name="id_sales"
                                        class="form-control"
                                        required>

                                    <option value="">
                                        -- Pilih Sales --
                                    </option>

                                    <?php foreach($sales as $s): ?>
                                        <option value="<?= $s->id_sales; ?>">
                                            <?= $s->nama_sales; ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>
                        </div>

                    </div>

                    <hr>

                    <h6 class="font-weight-bold text-primary mb-3">
                        Detail Produk
                    </h6>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Produk</label>
                                <select name="id_produk"
                                        id="id_produk"
                                        class="form-control"
                                        required>

                                    <option value="">
                                        -- Pilih Produk --
                                    </option>

                                    <?php foreach($produk as $pr): ?>
                                        <option
                                            value="<?= $pr->id_produk; ?>"
                                            data-harga="<?= $pr->harga; ?>">
                                            <?= $pr->nama_produk; ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jumlah Barang</label>
                                <input type="number"
                                       name="jumlah"
                                       id="jumlah"
                                       class="form-control"
                                       min="1"
                                       value="1"
                                       required>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Harga</label>
                                <input type="text"
                                       name="total_harga"
                                       id="total_harga"
                                       class="form-control bg-light font-weight-bold text-primary"
                                       readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>

                                <select name="status"
                                        class="form-control"
                                        required>
                                    <option value="draft">Draft</option>
                                    <option value="dikirim">Dikirim</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="dibatalkan">Dibatalkan</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <hr>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Simpan
                    </button>

                    <a href="<?= site_url('sales_order');?>"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>

                </form>
                <script>
                    function hitungTotal()
                    {
                        let produk = document.getElementById('id_produk');
                        let jumlah = document.getElementById('jumlah').value;

                        let harga =
                            produk.options[produk.selectedIndex]
                            .getAttribute('data-harga');

                        harga = parseInt(harga) || 0;
                        jumlah = parseInt(jumlah) || 0;

                        document.getElementById('total_harga').value =
                        'Rp ' + (harga * jumlah).toLocaleString('id-ID');
                    }

                    document.getElementById('id_produk')
                        .addEventListener('change', hitungTotal);

                    document.getElementById('jumlah')
                        .addEventListener('input', hitungTotal);

                    hitungTotal();
                    </script>
            </div>

        </div>

    </div>

</div>
```

</div>

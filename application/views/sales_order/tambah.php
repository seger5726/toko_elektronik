<div class="container-fluid">

    <h2 class="h3 mb-4 text-gray-800">Tambah Sales Order</h2>

        <div class="card shadow">
            <div class="card-body">

        <form method="post" action="<?= site_url('sales_order/simpan'); ?>">

            <div class="form-group">
                <label>Pelanggan</label>
                <select name="id_pelanggan" class="form-control" required>

                    <option value="">-- Pilih Pelanggan --</option>

                    <?php foreach($pelanggan as $p): ?>
                        <option value="<?= $p->id_pelanggan; ?>">
                            <?= $p->nama_pelanggan; ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Sales</label>
                <select name="id_sales" class="form-control" required>

                    <option value="">-- Pilih Sales --</option>

                    <?php foreach($sales as $s): ?>
                        <option value="<?= $s->id_sales; ?>">
                            <?= $s->nama_sales; ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Produk</label>
                <select name="id_produk" id="id_produk" class="form-control" required>
                    <option value="">-- Pilih Produk --</option>

                    <?php foreach($produk as $pr): ?>
                        <option
                            value="<?= $pr->id_produk; ?>"
                            data-harga="<?= $pr->harga; ?>">
                            <?= $pr->nama_produk; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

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

            <div class="form-group">
                <label>Total Harga</label>
                <input type="number"
                    name="total_harga"
                    id="total_harga"
                    class="form-control"
                    readonly>
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="status" class="form-control" required>
                    <option value="draft">Draft</option>
                    <option value="dikirim">Dikirim</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="<?= site_url('sales_order'); ?>"
            class="btn btn-secondary">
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
                harga * jumlah;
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
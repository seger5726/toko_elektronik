<style>
.table td,
.table th{
    padding: 12px !important;
    vertical-align: middle !important;
}

.table{
    margin-top: 15px;
}

.card-body{
    padding: 25px;
}

.btn{
    margin-top: 2px;
}

.form-control{
    margin-bottom: 10px;
}
</style>

<div class="container-fluid">

<h2 class="h3 mb-4 text-gray-800">Laporan Sales Order</h2>

<div class="card shadow">
    <div class="card-body">

        <form method="get" class="mb-3">

            <div class="row">

                <div class="col-md-4">
                    <label>Tanggal Awal</label>
                    <input type="date"
                        name="tanggal_awal"
                        value="<?= $this->input->get('tanggal_awal'); ?>"
                        class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Tanggal Akhir</label>
                    <input type="date"
                        name="tanggal_akhir"
                        value="<?= $this->input->get('tanggal_akhir'); ?>"
                        class="form-control">
                </div>

                <div class="col-md-4">
                    <label>&nbsp;</label><br>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>

                    <a href="<?= site_url('laporan/cetak_sales_order?tanggal_awal='.$this->input->get('tanggal_awal').'&tanggal_akhir='.$this->input->get('tanggal_akhir')); ?>"
                    target="_blank"
                    class="btn btn-success">

                    <i class="fas fa-print"></i> Cetak
                    </a>
                </div>

        </form>

        <div class="table-responsive">
            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Order</th>
                        <th>Sales</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php $no=1; foreach($data as $d): ?>

                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d->tanggal_order; ?></td>
                    <td><?= $d->nama_sales; ?></td>
                    <td><?= $d->nama_pelanggan; ?></td>
                    <td><?= $d->nama_produk; ?></td>
                    <td><?= $d->jumlah; ?></td>
                    <td>Rp <?= number_format($d->total_harga,0,',','.'); ?></td>
                    <td><?= $d->status; ?></td>
                </tr>

                <?php endforeach; ?>

                </tbody>

            </table>
        </div>

    </div>
</div>

</div>
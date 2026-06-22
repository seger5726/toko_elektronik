<div class="container-fluid">

<h2 class="h3 mb-4 text-gray-800">
    Laporan Penjualan Per Sales
</h2>

<div class="card shadow">
    <div class="card-body">

        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Sales</th>
                    <th>Total Order</th>
                    <th>Total Penjualan</th>
                </tr>
            </thead>

            <tbody>

            <?php $no=1; foreach($data as $d): ?>

            <tr>
                <td><?= $no++; ?></td>

                <td><?= $d->nama_sales; ?></td>

                <td><?= $d->total_order; ?></td>

                <td>
                    Rp <?= number_format($d->total_penjualan,0,',','.'); ?>
                </td>
            </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>
</div>

</div>
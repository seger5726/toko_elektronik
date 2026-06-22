<div class="container-fluid">

<h1 class="h3 mb-4 font-weight-bold">
    Penjualan Per Produk
</h1>

<a href="<?= site_url('laporan/cetak_per_produk'); ?>"
   class="btn btn-danger mb-3">
    <i class="fas fa-print"></i>
    Cetak
</a>
<div class="card shadow">

<div class="card-body">

<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

<thead class="thead-dark">
<tr>
    <th>No</th>
    <th>Produk</th>
    <th>Qty Terjual</th>
    <th>Total Penjualan</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($laporan as $l): ?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $l->nama_produk; ?></td>
    <td><?= $l->total_terjual; ?></td>
    <td>
        Rp <?= number_format($l->total_penjualan,0,',','.'); ?>
    </td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>
</div>
</div>
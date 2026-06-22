<!DOCTYPE html>
<html>
<head>
<title>Laporan Penjualan Per Sales</title>
</head>
<body onload="window.print()">

<h2 align="center">
Laporan Penjualan Per Sales
</h2>

<p>
    Tanggal Cetak :
    <?= date('d-m-Y H:i'); ?>
</p>

<table border="1"
       width="100%"
       cellspacing="0"
       cellpadding="5">

<tr>
    <th>No</th>
    <th>Sales</th>
    <th>Total Order</th>
    <th>Total Penjualan</th>
</tr>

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

</table>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
<title>Laporan Penjualan Per Produk</title>
</head>
<body onload="window.print()">

<h2 align="center">
Laporan Penjualan Per Produk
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
    <th>Produk</th>
    <th>Qty Terjual</th>
    <th>Total Penjualan</th>
</tr>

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

</table>

</body>
</html>
<!DOCTYPE html>

<html>
<head>
    <title>Laporan Sales Order</title>

<style>
    body{
        font-family: Arial;
        font-size:12px;
    }

    h2{
        text-align:center;
        margin-bottom:5px;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    th, td{
        border:1px solid #000;
        padding:6px;
    }

    th{
        background:#f2f2f2;
        text-align:center;
    }

    .total-row{
        background:#e9ecef;
        font-weight:bold;
    }
</style>

</head>

<body onload="window.print()">

<h2 align="center">LAPORAN SALES ORDER</h2>
<br>
<br>
<p>
Periode :
<?= $tanggal_awal ?: '-' ?>
s/d
<?= $tanggal_akhir ?: '-' ?>
</p>
<p>
Jumlah Transaksi :
<b><?= count($data); ?></b>
</p>
<table>
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Sales</th>
    <th>Pelanggan</th>
    <th>Produk</th>
    <th>Jumlah</th>
    <th>Total Harga</th>
    <th>Status</th>
</tr>

<?php $grand_total = 0; ?>

<?php $no=1; foreach($data as $d): ?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $d->tanggal_order; ?></td>
    <td><?= $d->nama_sales; ?></td>
    <td><?= $d->nama_pelanggan; ?></td>
    <td><?= $d->nama_produk; ?></td>
    <td><?= $d->jumlah; ?></td>
    <td>Rp <?= number_format($d->total_harga,0,',','.'); ?></td>
    <td><?= ucfirst($d->status); ?></td>
</tr>

<?php $grand_total += $d->total_harga; ?>

<?php endforeach; ?>

<tr class="total-row">
    <td colspan="6" align="center">
        TOTAL KESELURUHAN
    </td>

    <td align="right">
        Rp <?= number_format($grand_total,0,',','.'); ?>
    </td>

    <td></td>
</tr>

</table>
<br><br><br>

<table style="width:100%; border:none;">
    <tr>
        <td style="border:none; text-align:right;">
            Tangerang, <?= date('d-m-Y'); ?>
            <br><br>
            Mengetahui,
            <br><br><br><br><br>

            <b>(Darwin)</b><br>
            Manager
        </td>
    </tr>
</table>

</body>
</html>

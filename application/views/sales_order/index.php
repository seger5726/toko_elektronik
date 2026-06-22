<div class="container-fluid">
<h2 class="h3 mb-4 text-gray-800">Data Sales Order</h2>

<a href="<?= site_url('sales_order/tambah'); ?>" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i>Tambah</a>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
            <?php if($this->session->flashdata('success')): ?>

<div class="alert alert-success alert-dismissible fade show">

    <?= $this->session->flashdata('success'); ?>

    <button type="button"
            class="close"
            data-dismiss="alert">

        <span>&times;</span>

    </button>

</div>

<?php endif; ?>


<?php if($this->session->flashdata('error')): ?>

<div class="alert alert-danger alert-dismissible fade show">

    <?= $this->session->flashdata('error'); ?>

    <button type="button"
            class="close"
            data-dismiss="alert">

        <span>&times;</span>

    </button>

</div>

<?php endif; ?>
<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
<thead class="thead-dark">
    <tr>
        <th>No</th>
        <th>Tanggal Order</th>
        <th>Sales</th>
        <th>Pelanggan</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Total Harga</th>
        <th>Status</th>
        <th>Aksi</th>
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
        
        <td>
        <?php if($d->status == 'draft'): ?>
        <span class="badge badge-warning">Draft</span>

        <?php elseif($d->status == 'dikirim'): ?>
            <span class="badge badge-info">Dikirim</span>

        <?php elseif($d->status == 'selesai'): ?>
            <span class="badge badge-success">Selesai</span>

        <?php else: ?>
            <span class="badge badge-danger">Dibatalkan</span>
        <?php endif; ?>
        </td>
        
        <td class="text-nowrap">
        <?php if($d->status == 'draft'): ?>
            <a href="<?= site_url('sales_order/ubah_status/'.$d->id_order.'/dikirim'); ?>"
                class="btn btn-info btn-sm mr-1">
                Dikirim
            </a>
        <?php endif; ?>

        <?php if($d->status == 'dikirim'): ?>
            <a href="<?= site_url('sales_order/ubah_status/'.$d->id_order.'/selesai'); ?>"
                class="btn btn-success btn-sm mr-1">
                Selesai
            </a>
        <?php endif; ?>
        
        <a href="<?= site_url('sales_order/ubah_status/'.$d->id_order.'/dibatalkan'); ?>"
            class="btn btn-danger btn-sm">
            Batal
        </a>
        <a href="<?= site_url('sales_order/hapus/'.$d->id_order); ?>"
            class="btn btn-danger btn-sm mr-1"
            onclick="return confirm('Yakin hapus data?')">
            Hapus
        </a>

    </td>
    </tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<div class="container-fluid">
<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <div>
        <h1 class="h3 text-dark font-weight-bold mb-1">
            Data Produk
        </h1>

        <p class="text-muted mb-0">
            Kelola seluruh produk elektronik yang tersedia.
        </p>
    </div>

    <a href="<?= site_url('produk/tambah'); ?>"
       class="btn btn-primary shadow-sm">
        <i class="fas fa-plus"></i>
        Tambah Produk
    </a>

</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">

<table id="dataTable" class="table table-bordered" width="100%" cellspacing="0">
<thead class="thead-dark">
    <tr>
        <th>No</th>
        <th>Kode Produk</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
</thead>

<tbody>
<?php if (!empty($produk)) : ?>
    <?php $no = 1; foreach($produk as $p): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $p->kode_produk; ?></td>
            <td><?= $p->nama_produk; ?></td>
            <td>Rp <?= number_format($p->harga,0,',','.'); ?></td>
            <td><?= $p->stok; ?></td>
            <td>
                <a href="<?= site_url('produk/edit/'.$p->id_produk); ?>" 
                   class="btn btn-success btn-sm">
                   Edit
                </a>

                <a href="<?= site_url('produk/hapus/'.$p->id_produk); ?>" 
                   class="btn btn-info btn-sm"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                   Hapus
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else : ?>
    <tr>
        <td colspan="7" class="text-center">Data produk kosong</td>
    </tr>
<?php endif; ?>
</tbody>

</table>

        </div>
    </div>
</div>
</div>
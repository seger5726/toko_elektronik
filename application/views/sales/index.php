<div class="container-fluid">
<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <div>
        <h1 class="h3 text-dark font-weight-bold mb-1">
            Data Sales
        </h1>

        <p class="text-muted mb-0">
            Kelola seluruh sales yang tersedia.
        </p>
    </div>

    <a href="<?= site_url('sales/tambah'); ?>"
       class="btn btn-primary shadow-sm">
        <i class="fas fa-plus"></i>
        Tambah Sales
    </a>

</div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
<table id="dataTable" class="table table-bordered" width="100%" cellspacing="0">
<thead class="thead-dark">
    <tr>
        <th class="text-center">No</th>
        <th>Kode Sales</th>
        <th>Nama Sales</th>
        <th>Aksi</th>
    </tr>
</thead>
<tbody>
<?php $no=1; foreach($sales as $s): ?>
    <tr>
        <td class="text-center"><?= $no++; ?></td>
        <td><?= $s->kode_sales; ?></td>
        <td><?= $s->nama_sales; ?></td>
        <td>
            <a href="<?= site_url('sales/edit/'.$s->id_sales); ?>" class="btn btn-sm btn-success">Edit</a>
            <a href="<?= site_url('sales/hapus/'.$s->id_sales); ?>" class="btn btn-sm btn-info"
            onclick="return confirm('yakin?')">Hapus</a>
        </td>
    </tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
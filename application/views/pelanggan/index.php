<div class="container-fluid">
<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <div>
        <h1 class="h3 text-dark font-weight-bold mb-1">
            Data Pelanggan
        </h1>

        <p class="text-muted mb-0">
            Kelola seluruh pelanggan yang tersedia.
        </p>
    </div>

    <a href="<?= site_url('pelanggan/tambah'); ?>"
       class="btn btn-primary shadow-sm">
        <i class="fas fa-plus"></i>
        Tambah Pelanggan
    </a>

</div>

<div class="card shadow mb-4">
<div class="card-body">
<div class="table-responsive">

<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

<thead class="thead-dark">
<tr>
    <th>No</th>
    <th>Nomor Pelanggan</th>
    <th>Alamat</th>
    <th>Telepon</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php $no = 1; foreach($pelanggan as $k): ?>
<tr>

    <!-- Nomor urut -->
    <td><?= $no++; ?></td>

    <!-- Data -->
    <td><?= $k->nama_pelanggan; ?></td>
    <td><?= $k->alamat; ?></td>
    <td><?= $k->telepon; ?></td>
    

    <!-- Aksi -->
    <td>
        <a href="<?= site_url('pelanggan/edit/'.$k->id_pelanggan); ?>" class="btn btn-sm btn-success">Edit</a>
        <a href="<?= site_url('pelanggan/hapus/'.$k->id_pelanggan); ?>" 
           class="btn btn-sm btn-info"
           onclick="return confirm('Yakin hapus data?')">Hapus</a>
    </td>

</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>
</div>
</div>

</div>
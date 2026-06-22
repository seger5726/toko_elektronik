<div class="container-fluid">

<h2 class="h3 mb-4 text-gray-800">Data Pelanggan</h2>

<a href="<?= site_url('pelanggan/tambah'); ?>" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah
</a>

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
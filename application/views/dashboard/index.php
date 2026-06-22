<?php if($this->session->userdata('role') == 'admin'): ?>
<div class="card shadow mb-4">
    <div class="card-body">
        <h4>Selamat Datang,  <?= ucfirst($this->session->userdata('role')); ?>!</h4>
        <p>
            Sistem Toko Elektronik digunakan untuk mengelola data produk, pelanggan, sales, transaksi penjualan, dan laporan penjualan.
        </p>
        <p class="text-muted">
            <?= date('d F Y'); ?>
        </p>
    </div>
</div>

<div class="row">
    <!--Produk-->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Jumlah Produk
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $total_produk; ?>
                        </div>
                    </div>

                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!--Pelanggan-->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Jumlah Pelanggan
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $total_pelanggan; ?>
                        </div>
                    </div>
                    
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
            
                </div>

            </div>
        </div>
    </div>
    <!-- Sales -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">

                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Jumlah Sales
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $total_sales; ?>
                        </div>

                    </div>

                    <div class="col-auto">
                        <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                    </div>

                </div>

            </div>
        </div>
    </div>
    <!--Sales Order-->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
    
                    <div class="col mr-2">

                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Jumlah Sales Order
                        </div>

                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $total_sales_order; ?>
                        </div>

                    </div>

                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
    
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            Transaksi Terbaru
        </h6>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Sales</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
            </tr>

            <?php $no = 1; ?>
            
            <?php foreach($transaksi_terbaru as $t): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d-m-Y', strtotime($t->tanggal_order)); ?></td>
                    <td><?= $t->nama_sales; ?></td>
                    <td><?= $t->nama_pelanggan; ?></td>
                    <td>
                        Rp <?= number_format($t->total_harga,0,',','.'); ?>
                    </td>
                    <td>
                        <?php if($t->status == 'selesai'): ?>

                            <span class="badge badge-success">
                                Selesai
                            </span>

                        <?php elseif($t->status == 'dikirim'): ?>

                            <span class="badge badge-info">
                                Dikirim
                            </span>

                        <?php elseif($t->status == 'draft'): ?>

                            <span class="badge badge-warning">
                                Draft
                            </span>

                        <?php else: ?>

                            <span class="badge badge-danger">
                                Batal
                            </span>

                        <?php endif; ?>

                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
    <!-- Total Pendapatan -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">

                    <div class="col mr-2"> 

                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Total Pendapatan
                        </div>

                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?>
                        </div>
                            
                        <div class="small text-muted">
                            Dari seluruh transaksi sales order
                        </div>
                    </div>
                
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                    </div>

                </div>

            </div>
        </div>
    </div>
<?php endif; ?>


<!-- Dashboard untuk Sales -->
<?php if($this->session->userdata('role') == 'sales'): ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <h4>Dashboard Sales</h4>

        <p>
            Selamat datang <?= $this->session->userdata('nama_lengkap'); ?>.
        </p>

        <p>
            Silakan kelola Sales Order yang menjadi tanggung jawab Anda.
        </p>
    </div>
</div>

<div class="row">

    <div class="col-md-4 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase">
                    Total Order Saya
                </div>
                <div class="h5 font-weight-bold">
                    <?= $total_order_saya; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase">
                    Order Draft
                </div>
                <div class="h5 font-weight-bold">
                    <?= $total_draft; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase">
                    Order Selesai
                </div>
                <div class="h5 font-weight-bold">
                    <?= $total_selesai; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            Order Terbaru Saya
        </h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php $no = 1; ?>

                <?php foreach($order_terbaru_saya as $o): ?>

                <tr>
                    <td><?= $no++; ?></td>

                    <td>
                        <?= date('d-m-Y', strtotime($o->tanggal_order)); ?>
                    </td>

                    <td><?= $o->nama_pelanggan; ?></td>

                    <td>
                        Rp <?= number_format($o->total_harga,0,',','.'); ?>
                    </td>

                    <td>

                        <?php if($o->status == 'selesai'): ?>

                            <span class="badge badge-success">
                                Selesai
                            </span>

                        <?php elseif($o->status == 'dikirim'): ?>

                            <span class="badge badge-info">
                                Dikirim
                            </span>

                        <?php elseif($o->status == 'draft'): ?>

                            <span class="badge badge-warning">
                                Draft
                            </span>

                        <?php else: ?>

                            <span class="badge badge-danger">
                                Batal
                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>
    </div>
</div>
</div>

<?php endif; ?>

<?php if($this->session->userdata('role') == 'manager'): ?>

<div class="card shadow mb-4">
    <div class="card-body">

        <h4>Dashboard Manager</h4>

        <p>
            Selamat datang
            <?= $this->session->userdata('nama_lengkap'); ?>.
        </p>

        <p>
            Monitor penjualan dan laporan perusahaan.
        </p>

    </div>
</div>

<div class="row">

    <div class="col-md-3 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase">
                    Total Order
                </div>

                <div class="h5 font-weight-bold text-gray-800">
                    <?= $total_order_manager; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase">
                    Order Selesai
                </div>

                <div class="h5 font-weight-bold text-gray-800">
                    <?= $total_selesai_manager; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase">
                    Order Draft
                </div>

                <div class="h5 font-weight-bold text-gray-800">
                    <?= $total_draft_manager; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                    Total Sales
                </div>

                <div class="h4 mb-0 font-weight-bold text-gray-800">
                    <?= $total_sales_manager; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-danger text-uppercase">
                    Total Pendapatan
                </div>

                <div class="h5 font-weight-bold text-gray-800">
                    Rp <?= number_format($total_pendapatan_manager,0,',','.'); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-secondary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                    Success Rate
                </div>

                <div class="h4 mb-0 font-weight-bold text-gray-800">
                    <?= number_format($success_rate,2); ?>%
                </div>
            </div>
        </div>
    </div>

</div>
<div class="card shadow mb-4">

    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            Transaksi Terbaru
        </h6>
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Sales</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
            </tr>

            <?php $no=1; foreach($transaksi_manager as $t): ?>

            <tr>

                <td><?= $no++; ?></td>

                <td>
                    <?= date('d-m-Y', strtotime($t->tanggal_order)); ?>
                </td>

                <td><?= $t->nama_sales; ?></td>

                <td><?= $t->nama_pelanggan; ?></td>

                <td>
                    Rp <?= number_format($t->total_harga,0,',','.'); ?>
                </td>

                <td>
                    <?php if($t->status == 'selesai'): ?>
                        <span class="badge badge-success">Selesai</span>

                    <?php elseif($t->status == 'draft'): ?>
                        <span class="badge badge-warning">Draft</span>

                    <?php else: ?>
                        <span class="badge badge-info">
                            <?= ucfirst($t->status); ?>
                        </span>
                    <?php endif; ?>
                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

<?php endif; ?>
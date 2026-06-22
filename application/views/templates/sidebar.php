<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    
<a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
    <div class="sidebar-brand-icon rotate-15">
        <i class="fas fa-plug"></i>
    </div>    
    <div class="sidebar-brand-text mx-3">PhaiStore</div>
</a>

<hr class="sidebar-divider my-0">

<li class="nav-item active">
    <a class="nav-link" href="<?= site_url('dashboard') ?>">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span>
    </a>
</li>

<hr class="sidebar-divider">

<?php if($this->session->userdata('role') == 'admin'): ?>

<div class="sidebar-heading">
    Master Data
</div>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('produk') ?>">
        <i class="fas fa-fw fa-box"></i>
        <span>Data Produk</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('pelanggan') ?>">
        <i class="fas fa-fw fa-user-friends"></i>
        <span>Data Pelanggan</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('sales') ?>">
        <i class="fas fa-fw fa-user-tie"></i>
        <span>Data Sales</span>
    </a>
</li>

<div class="sidebar-heading">
    Transaksi
</div>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('sales_order') ?>">
        <i class="fas fa-fw fa-shopping-cart"></i>
        <span>Sales Order</span>
    </a>
</li>

<div class="sidebar-heading">
    Laporan
</div>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('laporan/sales_order') ?>">
        <i class="fas fa-fw fa-file-alt"></i>
        <span>Laporan</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link"
       href="<?= site_url('laporan/penjualan_per_sales'); ?>">
        <i class="fas fa-chart-bar"></i>
        <span>Penjualan Per Sales</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link"
       href="<?= site_url('laporan/per_produk'); ?>">
        <i class="fas fa-box"></i>
        <span>Penjualan Per Produk</span>
    </a>
</li>

<?php endif; ?>

<?php if($this->session->userdata('role') == 'sales'): ?>

<div class="sidebar-heading">
    Transaksi
</div>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('sales_order') ?>">
        <i class="fas fa-fw fa-shopping-cart"></i>
        <span>Sales Order</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('pelanggan') ?>">
        <i class="fas fa-fw fa-user-friends"></i>
        <span>Data Pelanggan</span>
    </a>
</li>

<?php endif; ?>

<?php if($this->session->userdata('role') == 'manager'): ?>

<div class="sidebar-heading">
    Laporan
</div>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('laporan/sales_order') ?>">
        <i class="fas fa-fw fa-chart-bar"></i>
        <span>Laporan Penjualan</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link"
       href="<?= site_url('laporan/penjualan_per_sales'); ?>">
        <i class="fas fa-chart-bar"></i>
        <span>Penjualan Per Sales</span>
    </a>
</li>
<?php endif; ?>

</ul>

<!--  -->
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
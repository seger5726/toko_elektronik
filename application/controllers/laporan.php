<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class laporan extends CI_Controller{

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('login')){
            redirect('login');
        }

        if(
            $this->session->userdata('role') != 'admin'
            &&
            $this->session->userdata('role') != 'manager'
        ){
            redirect('dashboard');
        }
    }

    public function sales_order()
    {
        $tanggal_awal = $this->input->get('tanggal_awal');
        $tanggal_akhir = $this->input->get('tanggal_akhir');

        $this->db->select('
            sales_order.*,
            pelanggan.nama_pelanggan,
            sales.nama_sales,
            produk.nama_produk
        ');

        $this->db->from('sales_order');

        $this->db->join(
            'pelanggan',
            'pelanggan.id_pelanggan = sales_order.id_pelanggan'
        );

        $this->db->join(
            'sales',
            'sales.id_sales = sales_order.id_sales'
        );

        $this->db->join(
            'produk',
            'produk.id_produk = sales_order.id_produk',
            'left'
        );

        if($tanggal_awal && $tanggal_akhir){
            $this->db->where('tanggal_order >=', $tanggal_awal);
            $this->db->where('tanggal_order <=', $tanggal_akhir);
        }

        $data['data'] = $this->db->get()->result();
        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('laporan/sales_order', $data);
        $this->load->view('templates/footer');
    }

    public function produk()
    {
        $data['data'] = $this->db->get('produk')->result();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('laporan/produk', $data);
        $this->load->view('templates/footer');
    }

    public function sales()
    {
        $data['data'] = $this->db->get('sales')->result();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('laporan/sales', $data);
        $this->load->view('templates/footer');
    }

    public function cetak_sales_order()
    {
        $tanggal_awal  = $this->input->get('tanggal_awal');
        $tanggal_akhir = $this->input->get('tanggal_akhir');

        $this->db->select('
            sales_order.*,
            pelanggan.nama_pelanggan,
            sales.nama_sales,
            produk.nama_produk
        ');

        $this->db->from('sales_order');

        $this->db->join(
            'pelanggan',
            'pelanggan.id_pelanggan = sales_order.id_pelanggan'
        );

        $this->db->join(
            'sales',
            'sales.id_sales = sales_order.id_sales'
        );

        $this->db->join(
            'produk',
            'produk.id_produk = sales_order.id_produk',
            'left'
        );

        if($tanggal_awal && $tanggal_akhir){
            $this->db->where('tanggal_order >=', $tanggal_awal);
            $this->db->where('tanggal_order <=', $tanggal_akhir);
        }

        $data['data'] = $this->db->get()->result();

        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;

        $this->load->view('laporan/cetak_sales_order', $data);
    }

    public function penjualan_per_sales()
    {
        $this->db->select('
            sales.nama_sales,
            COUNT(sales_order.id_order) as total_order,
            SUM(sales_order.total_harga) as total_penjualan
        ');

        $this->db->from('sales');

        $this->db->join(
            'sales_order',
            'sales_order.id_sales = sales.id_sales',
            'left'
        );

        $this->db->group_by('sales.id_sales');

        $data['data'] = $this->db->get()->result();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('laporan/penjualan_per_sales', $data);
        $this->load->view('templates/footer');
    }
    
    public function cetak_penjualan_per_sales()
    {
        $this->db->select('
            sales.nama_sales,
            COUNT(sales_order.id_order) as total_order,
            SUM(sales_order.total_harga) as total_penjualan
        ');

        $this->db->from('sales');

        $this->db->join(
            'sales_order',
            'sales_order.id_sales = sales.id_sales',
            'left'
        );

        $this->db->group_by('sales.id_sales');

        $data['data'] = $this->db->get()->result();

        $this->load->view(
            'laporan/cetak_penjualan_per_sales',
            $data
        );
    }

    public function per_produk()
    {
        $this->db->select('
            produk.nama_produk,
            SUM(sales_order.jumlah) as total_terjual,
            SUM(sales_order.total_harga) as total_penjualan
        ');

        $this->db->from('sales_order');

        $this->db->join(
            'produk',
            'produk.id_produk = sales_order.id_produk'
        );

        $this->db->group_by('produk.id_produk');

        $data['laporan'] =
            $this->db->get()->result();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('laporan/per_produk', $data);
        $this->load->view('templates/footer');
    }

    public function cetak_per_produk()
    {
        $this->db->select('
            produk.nama_produk,
            SUM(sales_order.jumlah) as total_terjual,
            SUM(sales_order.total_harga) as total_penjualan
        ');

        $this->db->from('sales_order');

        $this->db->join(
            'produk',
            'produk.id_produk = sales_order.id_produk'
        );

        $this->db->group_by('produk.id_produk');

        $data['laporan'] =
            $this->db->get()->result();

        $this->load->view(
            'laporan/cetak_per_produk',
            $data
        );
    }
}
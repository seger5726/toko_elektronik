<?php
defined('BASEPATH') OR exit('No direct script acces allowed');

class dashboard extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('login')){
            redirect('auth');
        }
    }

    public function index()
    {   
        $data['total_produk'] = $this->db->count_all('produk');
        $data['total_pelanggan'] = $this->db->count_all('pelanggan');
        $data['total_sales'] = $this->db->count_all('sales');
        $data['total_sales_order'] = $this->db->count_all('sales_order');

    // Total pendapatan
    $total = $this->db
        ->select_sum('total_harga')
        ->where('status', 'selesai')
        ->get('sales_order')
        ->row();

    $data['total_pendapatan'] = $total->total_harga;
    
    // Transaksi terbaru
    $this->db->select('
        sales_order.*,
        sales.nama_sales,
        pelanggan.nama_pelanggan
    ');

    $this->db->from('sales_order');

    $this->db->join(
        'sales',
        'sales.id_sales = sales_order.id_sales'
    );

    $this->db->join(
        'pelanggan',
        'pelanggan.id_pelanggan = sales_order.id_pelanggan'
    );

    $this->db->order_by('id_order', 'DESC');
    $this->db->limit(5);

    $data['transaksi_terbaru'] = $this->db->get()->result();
    
    $data['role'] = $this->session->userdata('role');

    // Dashboard untuk sales
    if($this->session->userdata('role') == 'sales'){

        $sales = $this->db
            ->where(
                'nama_sales',
                $this->session->userdata('nama_lengkap')
            )
            ->get('sales')
            ->row();

        if($sales){
            $id_sales = $sales->id_sales;
        } else {
            $id_sales = 0;
        }

        $data['total_order_saya'] = $this->db
            ->where('id_sales', $id_sales)
            ->count_all_results('sales_order');

        $data['total_draft'] = $this->db
            ->where('id_sales', $id_sales)
            ->where('status', 'draft')
            ->count_all_results('sales_order');

        $data['total_selesai'] = $this->db
            ->where('id_sales', $id_sales)
            ->where('status', 'selesai')
            ->count_all_results('sales_order');

        $this->db->select('
            sales_order.*,
            pelanggan.nama_pelanggan
        ');

        $this->db->from('sales_order');

        $this->db->join(
            'pelanggan',
            'pelanggan.id_pelanggan = sales_order.id_pelanggan'
        );

        $this->db->where('sales_order.id_sales', $id_sales);

        $this->db->order_by('id_order', 'DESC');

        $this->db->limit(5);

        $data['order_terbaru_saya'] = $this->db->get()->result();
    }

    // Dashboard untuk manager
    if($this->session->userdata('role') == 'manager'){

        // Statistik
        $data['total_sales_manager'] =
            $this->db->count_all('sales');

        $data['total_order_manager'] =
            $this->db->count_all('sales_order');

        $data['total_selesai_manager'] =
            $this->db
                ->where('status','selesai')
                ->count_all_results('sales_order');

        $data['total_draft_manager'] =
            $this->db
                ->where('status','draft')
                ->count_all_results('sales_order');

        // Pendapatan
        $total_manager = $this->db
            ->select_sum('total_harga')
            ->where('status','selesai')
            ->get('sales_order')
            ->row();

        $data['total_pendapatan_manager'] =
            $total_manager->total_harga;

        // Success Rate
        if($data['total_order_manager'] > 0){
            $data['success_rate'] =
                ($data['total_selesai_manager'] /
                $data['total_order_manager']) * 100;
        }else{
            $data['success_rate'] = 0;
        }

        // Transaksi terbaru
        $this->db->select('
            sales_order.*,
            sales.nama_sales,
            pelanggan.nama_pelanggan
        ');

        $this->db->from('sales_order');

        $this->db->join(
            'sales',
            'sales.id_sales = sales_order.id_sales'
        );

        $this->db->join(
            'pelanggan',
            'pelanggan.id_pelanggan = sales_order.id_pelanggan'
        );

        $this->db->order_by('id_order','DESC');
        $this->db->limit(5);

        $data['transaksi_manager'] =
            $this->db->get()->result();
    }

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
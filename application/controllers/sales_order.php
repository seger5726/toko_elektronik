<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class sales_order extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('login')){
            redirect('auth');
        }

        if(
            $this->session->userdata('role') != 'admin'
            &&
            $this->session->userdata('role') != 'sales'
        ){
            redirect('dashboard');
        }

        $this->load->model('sales_order_model');
    }
    
    public function index()
    {
        $data['data']= $this->sales_order_model->get_all();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('sales_order/index', $data);
        $this->load->view('templates/footer'); 
    }

    public function tambah()
    {
        $data['pelanggan'] = $this->db->get('pelanggan')->result();
        $data['sales'] = $this->db->get('sales')->result();
        $data['produk'] = $this->db->get('produk')->result();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('sales_order/tambah', $data);
        $this->load->view('templates/footer'); 
    }

    public function simpan()
    {
        $data=[
            'tanggal_order' => date('Y-m-d'),
            'id_sales' => $this->input->post('id_sales'),
            'id_pelanggan' => $this->input->post('id_pelanggan'),
            'id_produk' => $this->input->post('id_produk'),
            'jumlah' => $this->input->post('jumlah'),
            'total_harga' => $this->input->post('total_harga'),
            'status' => $this->input->post('status')
        ];

        $id_produk = $this->input->post('id_produk');
        $jumlah    = $this->input->post('jumlah');

        $produk = $this->db
            ->where('id_produk', $id_produk)
            ->get('produk')
            ->row();
        
        if($produk->stok < $jumlah){
            $this->session->set_flashdata(
                'error',
                'Stok produk tidak mencukupi!'
            );

            redirect('sales_order/tambah');
        }
        
        $stok_baru = $produk->stok - $jumlah;

        $this->db->where('id_produk', $id_produk);
        $this->db->update('produk', [
            'stok' => $stok_baru
        ]);
        $this->sales_order_model->insert($data);
        redirect('sales_order');
    }

    public function ubah_status($id_order, $status)
    {
        if(
            $status != 'draft' &&
            $status != 'dikirim' &&
            $status != 'selesai' &&
            $status != 'dibatalkan'
        ){
            redirect('sales_order');
        }

        $this->db->where('id_order', $id_order);
        $this->db->update('sales_order', [
            'status' => $status
        ]);

        $this->session->set_flashdata(
            'success',
            'Status berhasil diubah'
        );

        redirect('sales_order');
    }

    public function hapus($id_order)
    {
        $this->sales_order_model->delete($id_order);

        redirect('sales_order');
    }

    public function cetak_sales_order()
    {
    $bulan = $this->input->get('bulan');

    $this->db->select('
        sales_order.*,
        pelanggan.nama_pelanggan,
        sales.nama_sales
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

    if($bulan){
        $this->db->where(
            "DATE_FORMAT(tanggal_order,'%Y-%m') =",
            $bulan
        );
    }

    $data['data'] = $this->db->get()->result();
    $data['bulan'] = $bulan;

    $this->load->view(
        'laporan/cetak_sales_order',
        $data
    );
    }
}
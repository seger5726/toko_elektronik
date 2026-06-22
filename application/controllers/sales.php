<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class sales extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('sales_model');
        if (!$this->session->userdata('login')){
            redirect('login');
        }

        if($this->session->userdata('role') != 'admin'){
            redirect('dashboard');
        }
    }
    public function index()
    {
        $data['sales'] = $this->sales_model->get_all();
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('sales/index', $data);
        $this->load->view('templates/footer');

    }
    public function tambah()
    {   
        $data['users'] = $this->sales_model->get_users_sales();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('sales/tambah', $data);
        $this->load->view('templates/footer');
    }
    public function simpan()
    {
        // simpan user
        $user = [
            'username'      => $this->input->post('username'),
            'password'      => $this->input->post('password'),
            'nama_lengkap'  => $this->input->post('nama_sales'),
            'role'          => 'sales'
        ];

        $this->db->insert('users', $user);

        $id_user = $this->db->insert_id();

        // simpan sales
        $sales = [
            'id_user'    => $id_user,
            'kode_sales' => $this->input->post('kode_sales'),
            'nama_sales' => $this->input->post('nama_sales')
        ];

        $this->db->insert('sales', $sales);

        redirect('sales');
    }

    public function hapus($id_sales)
    {
        // if($this->Kategori_model->is_used($id)){
            // $this->session->set_flashdata('error', 'Kategori tidak bisa dihapus karna masih digunakan');
            // } else{
                $this->sales_model->delete($id_sales);
                $this->session->set_flashdata('success','Data berhasil dihapus');
            // }
            redirect('sales');
    }
    public function edit($id_sales)
    {
        $data['sales'] = $this->sales_model->get_by_id($id_sales);
        $data['users'] = $this->sales_model->get_users_sales();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('sales/edit', $data);
        $this->load->view('templates/footer');   
    }
    public function update($id_sales)
    {
        $data = [
            'id_user'    => $this->input->post('id_user'),
            'kode_sales' => $this->input->post('kode_sales'),
            'nama_sales' => $this->input->post('nama_sales')
        ];

        $this->sales_model->update($id_sales, $data);

        redirect('sales');
    }
}
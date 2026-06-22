<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pelanggan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pelanggan_model');
        if (!$this->session->userdata('login')){
            redirect('login');
        }

        if(
            $this->session->userdata('role') != 'admin'
            &&
            $this->session->userdata('role') != 'sales'
        ){
            redirect('dashboard');
        }

        $this->load->model('auth_model');
    }

    public function index()
    {
        $data['pelanggan'] = $this->pelanggan_model->get_all();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('pelanggan/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('pelanggan/tambah');
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $data = [
            'nama_pelanggan' => $this->input->post('nama_pelanggan'),
            'alamat' => $this->input->post('alamat'),
            'telepon' => $this->input->post('telepon')
        ];

        $this->pelanggan_model->insert($data);
        redirect('pelanggan');
    }

    public function edit($id_pelanggan)
    {
        $data['pelanggan'] = $this->pelanggan_model->get_by_id($id_pelanggan);

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('pelanggan/edit', $data);
        $this->load->view('templates/footer');
    }

    public function update($id_pelanggan)
    {
        $data = [
            'nama_pelanggan' => $this->input->post('nama_pelanggan'),
            'alamat'         => $this->input->post('alamat'),
            'telepon'        => $this->input->post('telepon')
        ];

        $this->pelanggan_model->update($id_pelanggan, $data);
        redirect('pelanggan');
    }

    public function hapus($id_pelanggan)
    {
        $this->pelanggan_model->delete($id_pelanggan);
        redirect('pelanggan');
    }

//     public function cetak_pelanggan()
//     {
//         $bulan = $this->input->get('bulan');
//         $nama = $this->input->get('nama');

//         $this->db->from('pelanggan');

//         if($bulan){
//             $this->db->where('DATE_FORMAT(tanggal_daftar, "%Y-%m")=', $bulan);
//         }
//         if($nama){
//             $this->db->like('nama', $nama);
//         }
//         $data['data'] = $this->db->get()->result();
//         $data['bulan']= $bulan;
//         $data['nama']= $nama;

//         $this->load->view('laporan/cetak_daftar', $data);
//     }
}
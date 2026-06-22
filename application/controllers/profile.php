<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class profile extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('login')){
            redirect('auth');
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        $data['user'] = $this->db
            ->get_where('users', ['id_user' => $id_user])
            ->row();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('profile/index', $data);
        $this->load->view('templates/footer');
    }

    public function edit()
    {
        $id_user = $this->session->userdata('id_user');

        $data['user'] = $this->db
            ->get_where('users', ['id_user' => $id_user])
            ->row();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('profile/edit', $data);
        $this->load->view('templates/footer');
    }

   public function update()
    {
        $id_user = $this->session->userdata('id_user');

        $data = [
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'username'     => $this->input->post('username')
        ];

        // UPDATE USERS
        $this->db->where('id_user', $id_user);
        $this->db->update('users', $data);

        // UPDATE SALES
        $this->db->where(
            'nama_sales',
            $this->session->userdata('nama_lengkap')
        );

        $this->db->update('sales', [
            'nama_sales' => $this->input->post('nama_lengkap')
        ]);

        // UPDATE SESSION
        $this->session->set_userdata([
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'username'     => $this->input->post('username')
        ]);

        redirect('profile');
    }

    public function password()
    {
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('profile/password');
        $this->load->view('templates/footer');
    }

    public function update_password()
    {
        $id_user = $this->session->userdata('id_user');

        $password_baru = $this->input->post('password_baru');

        $this->db->where('id_user', $id_user);
        $this->db->update('users', [
            'password' => $password_baru
        ]);

        redirect('profile');
    }
}
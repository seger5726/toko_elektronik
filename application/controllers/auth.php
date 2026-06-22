<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class auth extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('auth_model');
        
    }
    public function index()
    {
        $this->load->view('auth/login');
    }
    public function login()
    {
        $username= $this->input->post('username');
        $password= $this->input->post('password');

        $user= $this->auth_model->cek_login($username, $password);
        
        if($user){

        $data = [
        'id_user'      => $user['id_user'],
        'username'     => $user['username'],
        'nama_lengkap' => $user['nama_lengkap'],
        'role'         => $user['role'],
        'login'        => TRUE
        ];

        $this->session->set_userdata($data);

        if($user['role'] == 'admin'){
            redirect('dashboard');
        }

        elseif($user['role'] == 'sales'){
            redirect('dashboard');
        }

        elseif($user['role'] == 'manager'){
            redirect('dashboard');
        }

        }else{
            $this->session->set_flashdata('error', 'Username atau Password salah!');
            redirect('login');
        }
    }

    public function forgot_password()
    {
        $this->session->set_flashdata(
            'info',
            'Silakan hubungi Administrator untuk reset password.'
        );

        redirect('login');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
    
}
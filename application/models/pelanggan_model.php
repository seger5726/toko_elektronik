<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pelanggan_model extends CI_Model {

    private $table = 'pelanggan';

    // Ambil semua data
    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id_pelanggan)
    {
        $this->db->where('id_pelanggan', $id_pelanggan);
        return $this->db->get($this->table)->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function delete($id_pelanggan)
    {
        return $this->db->delete($this->table, ['id_pelanggan' => $id_pelanggan]);
    }

    public function update($id_pelanggan, $data)
    {
        $this->db->where('id_pelanggan', $id_pelanggan);
        return $this->db->update($this->table, $data);
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class produk_model extends CI_Model {

    private $table = 'produk';

    public function get_all()
    {
        $this->db->from('produk');
        $this->db->order_by('kode_produk', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->where('id_produk', $id)
            ->get('produk')
            ->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id_produk', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('id_produk', $id);
        return $this->db->delete($this->table);
    }

}
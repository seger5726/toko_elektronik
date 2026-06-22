<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class sales_order_model extends CI_Model {

    private $table = 'sales_order';

    public function get_all()
    {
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

        return $this->db->get()->result();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table,$data);
    }

    public function delete($id_order)
    {
        return $this->db
            ->where('id_order',$id_order)
            ->delete($this->table);
    }

    public function get_by_id($id_order)
    {
        return $this->db
            ->get_where(
                $this->table,
                ['id_order'=>$id_order]
            )
            ->row();
    }

    public function update($id_order,$data)
    {
        return $this->db
            ->where('id_order',$id_order)
            ->update($this->table,$data);
    }
}
<?php
class Chartminmaxall_model extends CI_Model
{

    public function get_all_categories()
    {
        return ['tenaga', 'material', 'alat', 'itempekerjaan', 'smkk', 'pengujianteknis'];
    }

    public function get_items_by_category($kategori)
    {
        $table = 'hsd_' . strtolower($kategori);
        $this->db->distinct();
        $this->db->select('items');
        return $this->db->get($table)->result();
    }

    public function get_provinsi_by_category($kategori)
    {
        $table = 'hsd_' . strtolower($kategori);
        $this->db->distinct();
        $this->db->select('provinsi');
        $this->db->order_by('id', 'asc');
        return $this->db->get($table)->result();
    }

    public function get_data_harga($kategori, $item, $provinsi = '')
    {
        $table = 'hsd_' . strtolower($kategori);

        // Ganti nama kolom sesuai kebutuhan
        $this->db->select("kota, harga281 AS harga, harga282 AS harga2, harga283 AS harga3, harga284 AS harga4");
        $this->db->from($table);
        $this->db->where("items", $item);
        if ($provinsi != '') {
            $this->db->where("provinsi", $provinsi);
        }
        return $this->db->get()->result();
    }
}

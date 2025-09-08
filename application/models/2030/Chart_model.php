<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chart_model extends CI_Model {

    public function get_avg_price_per_kota($provinsi, $kategori)
    {
        $allowed = [
            'hsd_tenaga', 'hsd_alat', 'hsd_material',
            'hsd_itempekerjaan', 'hsd_pengujianteknis',
            'hsd_smkk'
        ];

        $kategori = in_array($kategori, $allowed) ? $kategori : 'hsd_tenaga';

        $this->db->select('kota, AVG(harga) AS rata_harga');
        $this->db->from($kategori);
        $this->db->where('provinsi', $provinsi);
        $this->db->group_by('kota');
        $this->db->order_by('rata_harga', 'DESC');
        return $this->db->get()->result();
    }
}

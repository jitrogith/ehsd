<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Charttenaga_model extends CI_Model {

    public function get_summary_per_item() {
        $this->db->select("
            ht.items,
            MIN(ht.harga) as harga_min,
            MAX(ht.harga) as harga_max,
            ROUND(AVG(ht.harga)) as harga_avg,
            (SELECT kota FROM hsd_tenaga WHERE items = ht.items AND harga = MIN(ht.harga) LIMIT 1) as kota_min,
            (SELECT kota FROM hsd_tenaga WHERE items = ht.items AND harga = MAX(ht.harga) LIMIT 1) as kota_max
        ");
        $this->db->from('hsd_tenaga ht');
        $this->db->join('balai_provinsi bp', 'bp.provinsi = ht.provinsi');
        $this->db->where_in('ht.items', ['pekerja', 'tukang', 'mandor', 'operator']);
        $this->db->group_by('ht.items');
        return $this->db->get()->result();
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tahun_model extends CI_Model {

    public function get_all() {
        return $this->db->get('hsd_tahun')->result();
    }

    public function update_status($tahun, $status) {
        return $this->db->where('tahun', $tahun)
                        ->update('hsd_tahun', ['status' => $status]);
    }

    public function is_active($tahun) {
        $row = $this->db->where('tahun', $tahun)
                        ->where('status', 'aktif')
                        ->get('hsd_tahun')
                        ->row();
        return $row ? true : false;
    }
    
    public function reset_status() {
        return $this->db->update('hsd_tahun', ['status' => 'nonaktif']);
    }

}

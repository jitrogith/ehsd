<?php
class Dokumen_model extends CI_Model {

    public function get_all_dokumen() {
        $this->db->select('*');
        $this->db->from('hsd_dokumen d');
        $this->db->where('tahun', 2025);
        $this->db->join('hsd_user u', 'u.id = d.id_user');
        return $this->db->get()->result_array();
    }
    
}

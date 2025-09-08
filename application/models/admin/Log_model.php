<?php
class Log_model extends CI_Model {
    
    public function get_all_log() {
        $this->db->select('l.*, u.nama, u.username');
        $this->db->from('log_aktivitas l');
        $this->db->join('hsd_user u', 'u.id = l.id_user');
        $this->db->order_by('l.waktu', 'DESC');
        return $this->db->get()->result();
    }

}

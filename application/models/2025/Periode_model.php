<?php
class Periode_model extends CI_Model {

    public function get_user($id) {
        $this->db->distinct();
        $this->db->select('balai');
        $this->db->where('id_user', $id);
        return $this->db->get('balai_provinsi')->row();
    }
    
    public function get_kota_by_user($id) {
        $this->db->distinct();
        $this->db->select('kota');
        $this->db->where('id_user', $id);
        return $this->db->get('hsd_tenaga')->result();
    }

    public function get_all_kontrol(){
        return $this->db->where('id', $this->session->userdata('id'))->get('hsd_kontrol')->row();
    }

    public function get_data_by_user_tenaga($id, $keyword = '') {
        $this->db->select('id, items, kode, satuan, kota, harga');
        $this->db->where('id_user', $id);
    
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('items', $keyword);
            $this->db->or_like('kode', $keyword);
            $this->db->or_like('satuan', $keyword);
            $this->db->group_end();
        }
    
        $this->db->order_by('kode', 'ASC');
        return $this->db->get('hsd_tenaga')->result();
    }
    
    
}

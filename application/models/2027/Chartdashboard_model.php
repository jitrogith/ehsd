<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chartdashboard_model extends CI_Model {

    public function count_balai() {
        return $this->db->distinct()->select('balai')->get('balai_provinsi')->num_rows();
    }

    public function count_provinsi() {
        return $this->db->distinct()->select('provinsi')->get('balai_provinsi')->num_rows();
    }

    public function count_kota() {
        return $this->db->distinct()->select('kota')->get('hsd_tenaga')->num_rows();
    }
    
    public function count_all_user() {
        return $this->db->count_all('hsd_user');
    }
    
    public function count_by_status($status) {
        return $this->db->where('status', $status)->count_all_results('hsd_user');
    }
    
    public function get_balai_list() {
        $this->db->select('balai');
        $this->db->distinct();
        $this->db->from('balai_provinsi');
        $this->db->order_by('balai', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function get_provinsi_by_balai() {
        $this->db->select('provinsi');
        $this->db->distinct();
        $this->db->from('balai_provinsi');
        $this->db->where('id_user', 6);
        $query = $this->db->get();
        
        $result = array();
        foreach ($query->result() as $row) {
            $result[] = $row->provinsi;
        }
        
        return $result;
    }
    
    public function get_balai_by_user($id_user) {
        $this->db->select('balai');
        $this->db->distinct();
        $this->db->from('balai_provinsi');
        $this->db->where('id_user', $id_user);
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function get_provinsi_by_user($balai) {
        $this->db->select('provinsi');
        $this->db->distinct();
        $this->db->from('balai_provinsi');
        $this->db->where('balai', $balai);
        $query = $this->db->get();
        
        $result = array();
        foreach ($query->result() as $row) {
            $result[] = $row->provinsi;
        }
        
        return $result;
    }

}

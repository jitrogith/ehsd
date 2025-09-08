<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Itempekerjaan_model extends CI_Model {

  public function get_unique_items_itempekerjaan()
    {
        $this->db->select('items, kode, satuan');
        $this->db->from('hsd_itempekerjaan');
        $this->db->group_by('items, kode, satuan');
        return $this->db->get()->result();
    }
    
    public function delete_item_by_name($item)
    {
        $this->db->where('items', $item);
        $this->db->delete('hsd_itempekerjaan');
    }

    public function update_item_by_name($originalItem, $data)
    {
        $this->db->where('items', $originalItem);
        $this->db->update('hsd_itempekerjaan', $data);
    }
}

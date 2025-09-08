<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Itemsmkk_model extends CI_Model {

  public function get_unique_items_smkk()
    {
        $this->db->select('items, kode, satuan, subkat1');
        $this->db->from('hsd_smkk');
        $this->db->group_by('items, kode, satuan, subkat1');
        return $this->db->get()->result();
    }
    
    public function delete_item_by_name($item)
    {
        $this->db->where('items', $item);
        $this->db->delete('hsd_smkk');
    }

    public function update_item_by_name($originalItem, $data)
    {
        $this->db->where('items', $originalItem);
        $this->db->update('hsd_smkk', $data);
    }
    
    

}

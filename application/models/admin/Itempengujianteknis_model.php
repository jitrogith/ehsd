<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Itempengujianteknis_model extends CI_Model {

  public function get_unique_items_pengujianteknis()
    {
        $this->db->select('items, kode, satuan, subkat1, subkat2');
        $this->db->from('hsd_pengujianteknis');
        $this->db->group_by('items, kode, satuan, subkat1, subkat2');
        return $this->db->get()->result();
    }
    
    public function delete_item_by_name($item)
    {
        $this->db->where('items', $item);
        $this->db->delete('hsd_pengujianteknis');
    }

    public function update_item_by_name($originalItem, $data)
    {
        $this->db->where('items', $originalItem);
        $this->db->update('hsd_pengujianteknis', $data);
    }
    
    public function get_subkategoris()
    {
        $this->db->select('subkat1, subkat2');
        $this->db->from('hsd_pengujianteknis');
        $this->db->where('subkat1 IS NOT NULL', null, false);
        $this->db->where('subkat2 IS NOT NULL', null, false);
        $query = $this->db->get()->result();
    
        $result = [];
        foreach ($query as $row) {
            $sub1 = $row->subkat1;
            $sub2 = $row->subkat2;
    
            if (!isset($result[$sub1])) {
                $result[$sub1] = [];
            }
    
            if (!in_array($sub2, $result[$sub1])) {
                $result[$sub1][] = $sub2;
            }
        }
        return $result; // format: ['subkat1' => ['subkat2a', 'subkat2b']]
    }

}

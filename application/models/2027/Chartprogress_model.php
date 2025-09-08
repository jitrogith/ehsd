<?php
class Chartprogress_model extends CI_Model {

  public function get_all_kota() {
    return $this->db->distinct()->select('kota')->get('hsd_tenaga')->result();
  }

  public function get_all_items() {
    return $this->db->distinct()->select('items')->get('hsd_tenaga')->result();
  }
  
    public function get_dropdown_data($kategori) {
      $table = $this->resolve_table_name($kategori);
      $kota = $this->db->distinct()->select('kota')->get($table)->result();
      $items = $this->db->distinct()->select('items')->get($table)->result();
    
      return [
        'kota' => array_map(fn($k) => $k->kota, $kota),
        'item' => array_map(fn($i) => $i->items, $items)
      ];
    }
    
    public function get_item_prices($kategori, $kota, $item) {
      $table = $this->resolve_table_name($kategori);
      $this->db->where('kota', $kota);
      $this->db->where('items', $item);
      $query = $this->db->get($table);
    
      if ($query->num_rows() > 0) {
        $row = $query->row();
        return [
          'periode' => ['Periode 1', 'Periode 2', 'Periode 3', 'Periode 4'],
          'harga' => [
            (float)$row->harga ?? 0,
            (float)$row->harga2 ?? 0,
            (float)$row->harga3 ?? 0,
            (float)$row->harga4 ?? 0,
          ]
        ];
      } else {
        return ['periode' => [], 'harga' => []];
      }
    }
    
    private function resolve_table_name($kategori) {
      $map = [
        'tenaga' => 'hsd_tenaga',
        'material' => 'hsd_material',
        'alat' => 'hsd_alat',
        'itempekerjaan' => 'hsd_itempekerjaan',
        'smkk' => 'hsd_smkk',
        'pengujianteknis' => 'hsd_pengujianteknis'
      ];
      return $map[$kategori] ?? 'hsd_tenaga';
    }
    
    public function get_items_by_kategori($kategori) {
        $table_map = [
            'tenaga' => 'hsd_tenaga',
            'material' => 'hsd_material',
            'alat' => 'hsd_alat',
            'itempekerjaan' => 'hsd_itempekerjaan',
            'smkk' => 'hsd_smkk',
            'pengujianteknis' => 'hsd_pengujianteknis',
        ];
    
        $table = $table_map[$kategori] ?? 'hsd_tenaga';
    
        $this->db->select('DISTINCT(items)');
        return $this->db->get($table)->result();
    }


}

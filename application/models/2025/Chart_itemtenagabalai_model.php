<?php
class Chart_itemtenagabalai_model extends CI_Model {

    public function get_items() {
        $this->db->select('DISTINCT(items) as item');
        $this->db->from('hsd_tenaga');
        $this->db->where('id_user', $this->session->userdata('id'));
        $this->db->order_by('items');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_chart_data($item) {
    $data = [];

    for ($i = 1; $i <= 4; $i++) {
      $harga_col = 'harga' . ($i == 1 ? '' : $i);

      $this->db->select("MIN($harga_col) as min, MAX($harga_col) as max, AVG($harga_col) as avg");
      $this->db->where('items', $item);
      $this->db->where('id_user', $this->session->userdata('id'));
      $row = $this->db->get('hsd_tenaga')->row();

      $this->db->select('kota');
      $this->db->where('items', $item);
      $this->db->where($harga_col, $row->min);
      $min_kota = $this->db->get('hsd_tenaga')->row('kota');

      $this->db->select('kota');
      $this->db->where('items', $item);
      $this->db->where($harga_col, $row->max);
      $max_kota = $this->db->get('hsd_tenaga')->row('kota');

      $data[] = [
        'periode' => "Periode $i",
        'min' => (float) $row->min,
        'max' => (float) $row->max,
        'avg' => round($row->avg, 2),
        'min_kota' => $min_kota,
        'max_kota' => $max_kota,
      ];
    }

    return $data;
  }

}

<?php
class Chart_itemtenaga_model extends CI_Model {

    public function get_all_items() {
        $this->db->distinct();
        $this->db->select('items');
        $this->db->from('hsd_tenaga');
        $this->db->order_by('kode', 'asc');
        return $this->db->get()->result();
    }

    public function get_chart_data_by_item($item) {
        $periode_fields = ['harga', 'harga2', 'harga3', 'harga4'];
        $data = [];

        foreach ($periode_fields as $i => $field) {
            $periode = 'Periode ' . ($i + 1);

            $this->db->select("MIN($field) as min_harga, MAX($field) as max_harga, AVG($field) as avg_harga", false);
            $this->db->where('items', $item);
            $result = $this->db->get('hsd_tenaga')->row();

            // Ambil kota untuk harga minimum dan maksimum
            $this->db->select('kota');
            $this->db->where('items', $item);
            $this->db->where($field, $result->min_harga);
            $min_kota = $this->db->get('hsd_tenaga')->row('kota');

            $this->db->select('kota');
            $this->db->where('items', $item);
            $this->db->where($field, $result->max_harga);
            $max_kota = $this->db->get('hsd_tenaga')->row('kota');

            $data[] = [
                'periode' => $periode,
                'min' => round($result->min_harga, 2),
                'min_kota' => $min_kota,
                'avg' => round($result->avg_harga, 2),
                'max' => round($result->max_harga, 2),
                'max_kota' => $max_kota
            ];
        }

        return $data;
    }
}

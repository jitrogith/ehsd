<?php
class Chartminmax_model extends CI_Model
{

    public function get_items_by_kategori($kategori)
    {
        $this->db->select('DISTINCT(items)');
        $query = $this->db->get('hsd_' . $kategori);
        return $query->result();
    }

    public function get_chart_data($kategori, $item)
    {
        $table = 'hsd_' . $kategori;
        $this->db->select('kota, harga291, harga292, harga293, harga294');
        $this->db->where('items', $item);
        $query = $this->db->get($table);
        $result = $query->result();

        $data = [
            'periode1' => [],
            'periode2' => [],
            'periode3' => [],
            'periode4' => [],
        ];

        foreach ($result as $row) {
            $data['periode1'][] = ['harga' => $row->harga291, 'kota' => $row->kota];
            $data['periode2'][] = ['harga' => $row->harga292, 'kota' => $row->kota];
            $data['periode3'][] = ['harga' => $row->harga293, 'kota' => $row->kota];
            $data['periode4'][] = ['harga' => $row->harga294, 'kota' => $row->kota];
        }

        return $data;
    }
}

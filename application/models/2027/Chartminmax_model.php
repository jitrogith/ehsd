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
        $this->db->select('kota, harga271, harga272, harga273, harga274');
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
            $data['periode1'][] = ['harga' => $row->harga271, 'kota' => $row->kota];
            $data['periode2'][] = ['harga' => $row->harga272, 'kota' => $row->kota];
            $data['periode3'][] = ['harga' => $row->harga273, 'kota' => $row->kota];
            $data['periode4'][] = ['harga' => $row->harga274, 'kota' => $row->kota];
        }

        return $data;
    }
}

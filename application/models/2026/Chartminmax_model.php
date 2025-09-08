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
        $this->db->select('kota, harga261, harga262, harga263, harga264');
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
            $data['periode1'][] = ['harga' => $row->harga261, 'kota' => $row->kota];
            $data['periode2'][] = ['harga' => $row->harga262, 'kota' => $row->kota];
            $data['periode3'][] = ['harga' => $row->harga263, 'kota' => $row->kota];
            $data['periode4'][] = ['harga' => $row->harga264, 'kota' => $row->kota];
        }

        return $data;
    }
}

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
        $this->db->select('kota, harga301, harga302, harga303, harga304');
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
            $data['periode1'][] = ['harga' => $row->harga301, 'kota' => $row->kota];
            $data['periode2'][] = ['harga' => $row->harga302, 'kota' => $row->kota];
            $data['periode3'][] = ['harga' => $row->harga303, 'kota' => $row->kota];
            $data['periode4'][] = ['harga' => $row->harga304, 'kota' => $row->kota];
        }

        return $data;
    }
}

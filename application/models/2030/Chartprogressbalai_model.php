<?php
class Chartprogressbalai_model extends CI_Model
{

    public function get_all_kota()
    {
        return $this->db->distinct()->select('kota')->get('hsd_tenaga')->result();
    }

    public function get_all_items()
    {
        return $this->db->distinct()->select('items')->get('hsd_tenaga')->result();
    }

    public function get_dropdown_data($kategori)
    {
        $table = $this->resolve_table_name($kategori);
        $kota = $this->db->distinct()->select('kota')->get($table)->result();
        $items = $this->db->distinct()->select('items')->get($table)->result();

        return [
            'kota' => array_map(fn($k) => $k->kota, $kota),
            'item' => array_map(fn($i) => $i->items, $items)
        ];
    }

    public function get_item_prices($kategori, $kota, $item)
    {
        $table = $this->resolve_table_name($kategori);
        $this->db->where('kota', $kota);
        $this->db->where('items', $item);
        $query = $this->db->get($table);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            return [
                'periode' => ['Periode 1', 'Periode 2', 'Periode 3', 'Periode 4'],
                'harga' => [
                    (float)$row->harga301 ?? 0,
                    (float)$row->harga302 ?? 0,
                    (float)$row->harga303 ?? 0,
                    (float)$row->harga304 ?? 0,
                ]
            ];
        } else {
            return ['periode' => [], 'harga' => []];
        }
    }

    private function resolve_table_name($kategori)
    {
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

    public function get_items_by_kategori($kategori)
    {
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

    public function get_provinsi_by_user()
    {
        if ($this->session->userdata('status') == 'admin' || $this->session->userdata('status') == 'user') {
            $id_user = $this->session->userdata('id');
            return $this->db->distinct()
                ->select('provinsi')
                ->where('id_user', $id_user)
                ->order_by('id', 'asc')
                ->get('hsd_tenaga')
                ->result();
        }

        if ($this->session->userdata('status') == 'administrator' || $this->session->userdata('status') == 'binamarga') {
            return $this->db->distinct()
                ->select('provinsi')
                ->order_by('id', 'asc')
                ->get('hsd_tenaga')
                ->result();
        }
    }

    public function get_kota_by_provinsi($kategori, $provinsi)
    {
        if ($this->session->userdata('status') == 'admin' || $this->session->userdata('status') == 'user') {
            $id_user = $this->session->userdata('id');
            $table = $this->resolve_table_name($kategori);
            return $this->db->distinct()
                ->select('kota')
                ->where('provinsi', $provinsi)
                ->where('id_user', $id_user)
                ->order_by('id', 'asc')
                ->get($table)
                ->result();
        }

        if ($this->session->userdata('status') == 'administrator' || $this->session->userdata('status') == 'binamarga') {
            $table = $this->resolve_table_name($kategori);
            return $this->db->distinct()
                ->select('kota')
                ->where('provinsi', $provinsi)
                ->order_by('id', 'asc')
                ->get($table)
                ->result();
        }
    }
}

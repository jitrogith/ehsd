<?php
class Chartminmaxbalai_model extends CI_Model {

    private function getHargaFields() {
        return [
            'harga'  => 'harga251',
            'harga2' => 'harga252',
            'harga3' => 'harga253',
            'harga4' => 'harga254'
        ];
    }

    public function get_balai_by_user($id) {
        $this->db->select('DISTINCT(balai)');
        $this->db->where('id_user', $id);
        return $this->db->get('balai_provinsi')->result();
    }
    
    public function get_provinsi_by_balai($balai) {
        $this->db->select('DISTINCT(provinsi)');
        $this->db->where('balai', $balai);
        $this->db->order_by('id','asc');
        return $this->db->get('balai_provinsi')->result();
    }
    
    public function get_items_by_kategori($table) {
        $this->db->select('DISTINCT(items)');
        return $this->db->get($table)->result();
    }
    
    public function get_table_data($kategori, $item, $balai, $provinsi = null) {
        $hargaFields = $this->getHargaFields();

        $table = 'hsd_' . $kategori;
        $this->db->select('provinsi, kota, ' . implode(', ', $hargaFields));
        $this->db->from($table);
        $this->db->order_by('id','asc');
        $this->db->where('items', $item);
    
        if ($provinsi) {
            $this->db->where('provinsi', $provinsi);
        } elseif ($balai) {
            $this->db->where_in('provinsi', function($q) use ($balai) {
                $q->select('provinsi')->from('balai_provinsi')->where('balai', $balai);
            });
        }
    
        $query = $this->db->get()->result_array();
    
        $min = $max = $avg = $kota_min = $kota_max = [];
    
        $i = 1;
        foreach ($hargaFields as $alias => $field) {
            $harga_list = array_column($query, $field);
            $kota_list  = array_column($query, 'kota');
    
            if (!empty($harga_list)) {
                $min_val = min($harga_list);
                $max_val = max($harga_list);
                $avg_val = round(array_sum($harga_list) / count($harga_list));
    
                $min_idx = array_search($min_val, $harga_list);
                $max_idx = array_search($max_val, $harga_list);
    
                $min[] = $min_val;
                $max[] = $max_val;
                $avg[] = $avg_val;
                $kota_min[] = $kota_list[$min_idx];
                $kota_max[] = $kota_list[$max_idx];
            } else {
                $min[] = $max[] = $avg[] = 0;
                $kota_min[] = $kota_max[] = '-';
            }
            $i++;
        }
    
        return [
            'min' => $min,
            'max' => $max,
            'avg' => $avg,
            'kota_min' => $kota_min,
            'kota_max' => $kota_max
        ];
    }
    
    public function get_chart_data($kategori, $item, $provinsi, $balai) {
        return $this->get_table_data($kategori, $item, $balai, $provinsi);
    }

}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chartharga_model extends CI_Model
{

    private function getHargaFields()
    {
        return [
            'harga'  => 'harga271',
            'harga2' => 'harga272',
            'harga3' => 'harga273',
            'harga4' => 'harga274'
        ];
    }

    public function get_items($table)
    {
        $this->db->distinct();
        $this->db->select('items');
        return array_column($this->db->get('hsd_' . $table)->result_array(), 'items');
    }

    public function get_all_provinsi()
    {
        $this->db->distinct();
        $this->db->select('provinsi');
        return array_column($this->db->get('hsd_tenaga')->result_array(), 'provinsi');
    }

    public function get_chart_data($table, $item, $provinsi)
    {
        $hargaFields = $this->getHargaFields();

        $this->db->where('items', $item);
        if ($provinsi != '') {
            $this->db->where('provinsi', $provinsi);
        }
        $query = $this->db->get('hsd_' . $table);

        $result = $query->result();
        $data = [
            'kota'   => [],
            'harga'  => [],
            'harga2' => [],
            'harga3' => [],
            'harga4' => [],
            'avg'    => ['harga' => 0, 'harga2' => 0, 'harga3' => 0, 'harga4' => 0],
        ];

        $sum   = ['harga' => 0, 'harga2' => 0, 'harga3' => 0, 'harga4' => 0];
        $count = 0;

        foreach ($result as $row) {
            $data['kota'][] = $row->kota;

            foreach ($hargaFields as $alias => $field) {
                $value = isset($row->$field) ? (float)$row->$field : 0;
                $data[$alias][] = $value;
                $sum[$alias] += $value;
            }
            $count++;
        }

        if ($count > 0) {
            foreach ($sum as $alias => $total) {
                $data['avg'][$alias] = $total / $count;
            }
        }

        return $data;
    }

    public function get_provinsi_by_balai($balai)
    {
        $this->db->select('provinsi');
        $this->db->distinct();
        $this->db->from('balai_provinsi');
        $this->db->where('balai', $balai);
        $query = $this->db->get();

        $result = [];
        foreach ($query->result() as $row) {
            $result[] = $row->provinsi;
        }
        return $result;
    }
}

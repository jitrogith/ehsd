<?php
class Adminpengujianteknis_model extends CI_Model
{

    public function get_user($id)
    {
        $this->db->distinct();
        $this->db->select('balai');
        $this->db->where('id_user', $id);
        return $this->db->get('balai_provinsi')->row();
    }

    public function get_kota_by_user($id)
    {
        $this->db->distinct();
        $this->db->select('kota');
        $this->db->where('id_user', $id);
        return $this->db->get('hsd_pengujianteknis')->result();
    }

    public function get_all_kontrol()
    {
        return $this->db->where('id', $this->session->userdata('id'))->get('hsd_kontrol')->row();
    }

    public function get_data_by_user_pengujianteknis1($id, $keyword = '')
    {
        $this->db->select('id, subkat1, subkat2, items, kode, satuan, kota, harga271');
        $this->db->where('id_user', $id);

        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('subkat1', $keyword);
            $this->db->or_like('subkat2', $keyword);
            $this->db->or_like('items', $keyword);
            $this->db->or_like('kode', $keyword);
            $this->db->or_like('satuan', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('subkat1', 'ASC');
        return $this->db->get('hsd_pengujianteknis')->result();
    }

    public function get_data_by_user_pengujianteknis2($id, $keyword = '')
    {
        $this->db->select('id, subkat1, subkat2, items, kode, satuan, kota, harga272');
        $this->db->where('id_user', $id);

        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('subkat1', $keyword);
            $this->db->or_like('subkat2', $keyword);
            $this->db->or_like('items', $keyword);
            $this->db->or_like('kode', $keyword);
            $this->db->or_like('satuan', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('subkat1', 'ASC');
        return $this->db->get('hsd_pengujianteknis')->result();
    }

    public function get_data_by_user_pengujianteknis3($id, $keyword = '')
    {
        $this->db->select('id, subkat1, subkat2, items, kode, satuan, kota, harga273');
        $this->db->where('id_user', $id);

        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('subkat1', $keyword);
            $this->db->or_like('subkat2', $keyword);
            $this->db->or_like('items', $keyword);
            $this->db->or_like('kode', $keyword);
            $this->db->or_like('satuan', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('subkat1', 'ASC');
        return $this->db->get('hsd_pengujianteknis')->result();
    }

    public function get_data_by_user_pengujianteknis4($id, $keyword = '')
    {
        $this->db->select('id, subkat1, subkat2, items, kode, satuan, kota, harga274');
        $this->db->where('id_user', $id);

        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('subkat1', $keyword);
            $this->db->or_like('subkat2', $keyword);
            $this->db->or_like('items', $keyword);
            $this->db->or_like('kode', $keyword);
            $this->db->or_like('satuan', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('subkat1', 'ASC');
        return $this->db->get('hsd_pengujianteknis')->result();
    }

    public function get_dokumen_by_user($id)
    {
        return $this->db->get_where('hsd_dokumen', [
            'id_user' => $id,
            'tahun'   => 2027
        ])->row();
    }

    public function insert_or_update_dokumen($id, $field, $filename)
    {
        $cek = $this->db->get_where('hsd_dokumen', [
            'id_user' => $id,
            'tahun'   => 2027
        ])->row();

        if ($cek) {
            // Update jika sudah ada
            $this->db->where('id_user', $id);
            $this->db->where('tahun', 2027);
            return $this->db->update('hsd_dokumen', [$field => $filename]);
        } else {
            // Insert baru
            return $this->db->insert('hsd_dokumen', [
                'id_user' => $id,
                'tahun'   => 2027, // Pastikan tahun tersimpan 2027
                $field    => $filename
            ]);
        }
    }
}

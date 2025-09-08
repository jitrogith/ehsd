<?php
class Ehsd_model extends CI_Model
{
    public $hargaField; // variabel umum

    public function __construct()
    {
        parent::__construct();

        $bulan = date('n'); // 1–12
        if ($bulan >= 1 && $bulan <= 3) {
            $this->hargaField = 'harga261';
        } elseif ($bulan >= 4 && $bulan <= 6) {
            $this->hargaField = 'harga262';
        } elseif ($bulan >= 7 && $bulan <= 9) {
            $this->hargaField = 'harga263';
        } else {
            $this->hargaField = 'harga264';
        }
    }

    public function get_table($kategori)
    {
        switch (strtolower($kategori)) {
            case 'tenaga':
                return 'hsd_tenaga';
            case 'material':
                return 'hsd_material';
            case 'alat':
                return 'hsd_alat';
            case 'itempekerjaan':
                return 'hsd_itempekerjaan';
            case 'smkk':
                return 'hsd_smkk';
            case 'pengujianteknis':
                return 'hsd_pengujianteknis';
            default:
                return 'hsd_tenaga';
        }
    }

    public function get_all_provinsi_by_kategori($kategori)
    {
        $table = $this->get_table($kategori);
        $this->db->distinct();
        $this->db->select('provinsi');
        $this->db->from($table);
        $this->db->order_by('provinsi');
        return $this->db->get()->result();
    }

    public function get_nama_balai()
    {
        $this->db->select('*');
        $this->db->from('balai_provinsi');
        $this->db->where('id_user', $this->session->userdata('id'));
        return $this->db->get()->row();
    }

    public function get_all_balai()
    {
        return $this->db->distinct()->select('balai')->order_by('balai')->get('balai_provinsi')->result();
    }

    public function get_all_kontrol()
    {
        return $this->db->where('id', $this->session->userdata('id'))->get('hsd_kontrol')->row();
    }

    public function get_provinsi_by_balai($balai)
    {
        return $this->db->select('provinsi')->where('balai', $balai)->get('balai_provinsi')->result();
    }

    public function get_by_kategori($kategori, $provinsi = null)
    {
        $table = $this->get_table($kategori);
        if ($provinsi && $provinsi != 'null') {
            if (strpos($provinsi, ',') !== false) {
                $provList = explode(',', $provinsi);
                $this->db->where_in('provinsi', $provList);
            } else {
                $this->db->where('provinsi', $provinsi);
            }
        }

        $this->db->distinct();
        $this->db->select('kota');
        $kota_query = $this->db->get($table);
        $kota_list = array_column($kota_query->result_array(), 'kota');

        $select = "items AS item, MAX(kode) AS kode, MAX(satuan) AS satuan, MAX(subkat1) AS subkat1, MAX(subkat2) AS subkat2";
        foreach ($kota_list as $kota) {
            $select .= ", MAX(CASE WHEN kota = " . $this->db->escape($kota) . " THEN {$this->hargaField} END) AS `$kota`";
        }

        $this->db->select($select, false);
        if ($provinsi && $provinsi != 'null') {
            if (strpos($provinsi, ',') !== false) {
                $provList = explode(',', $provinsi);
                $this->db->where_in('provinsi', $provList);
            } else {
                $this->db->where('provinsi', $provinsi);
            }
        }
        $this->db->group_by(['subkat1', 'subkat2', 'items', 'kode', 'satuan']);
        $this->db->order_by('items');
        $query = $this->db->get($table);

        return [
            'columns' => array_merge(['Subkat1', 'Subkat2', 'Item', 'Kode', 'Satuan'], $kota_list),
            'data' => $query->result()
        ];
    }

    public function get_by_balai($kategori, $balai = null)
    {
        $table = $this->get_table($kategori);
        $this->db->select('provinsi');
        $this->db->where('balai', $balai);
        $provinsi_query = $this->db->get('balai_provinsi');
        $provinsi_list = array_column($provinsi_query->result_array(), 'provinsi');

        if (empty($provinsi_list)) {
            return ['columns' => ['Item'], 'data' => []];
        }

        $this->db->distinct();
        $this->db->select('kota');
        $this->db->where_in('provinsi', $provinsi_list);
        $kota_query = $this->db->get($table);
        $kota_list = array_column($kota_query->result_array(), 'kota');

        $select = "items AS item, MAX(kode) AS kode, MAX(satuan) AS satuan, MAX(subkat1) AS subkat1, MAX(subkat2) AS subkat2";
        foreach ($kota_list as $kota) {
            $select .= ", MAX(CASE WHEN kota = " . $this->db->escape($kota) . " THEN {$this->hargaField} END) AS `$kota`";
        }

        $this->db->select($select, false);
        $this->db->from($table);
        $this->db->where_in('provinsi', $provinsi_list);
        $this->db->group_by(['subkat1', 'subkat2', 'items', 'kode', 'satuan']);
        $this->db->order_by('items');
        $query = $this->db->get();

        return [
            'columns' => array_merge(['Subkat1', 'Subkat2', 'Item', 'Kode', 'Satuan'], $kota_list),
            'data' => $query->result()
        ];
    }

    public function get_by_user($id_user)
    {
        return $this->db->get_where('balai_provinsi', ['id_user' => $id_user])->row();
    }

    public function get_balai_login()
    {
        $this->db->select('*');
        $this->db->from('balai_provinsi');
        $this->db->where('id_user', $this->session->userdata('id'));
        return $this->db->get()->row();
    }

    public function save_bulk_data($kategori, $data)
    {
        $table = $this->get_table($kategori);

        if (empty($data)) return false;

        $columns = array_keys($data[0]);
        $this->db->trans_start();

        foreach ($data as $row) {
            $item    = $row['Item'] ?? $row['items'] ?? '';
            $kode    = $row['Kode'] ?? $row['kode'] ?? '';
            $satuan  = $row['Satuan'] ?? $row['satuan'] ?? '';
            $subkat1 = $row['Subkat1'] ?? $row['subkat1'] ?? '';
            $subkat2 = $row['Subkat2'] ?? $row['subkat2'] ?? '';

            foreach ($columns as $col) {
                $lower = strtolower($col);
                if (in_array($lower, ['item', 'items', 'kode', 'satuan', 'subkat1', 'subkat2', 'no'])) continue;

                $kota = $col;
                $harga = $row[$col] ?? null;

                if ($harga === null || $harga === '') continue;

                $insertData = [
                    'provinsi' => '',
                    'kota' => $kota,
                    'subkat1' => $subkat1,
                    'subkat2' => $subkat2,
                    'items' => $item,
                    'kode' => $kode,
                    'satuan' => $satuan,
                    $this->hargaField => is_numeric($harga) ? $harga : 0
                ];
                $this->db->insert($table, $insertData);
            }
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function get_sorted_data($kategori, $sortBy, $sortDir)
    {
        $this->db->from('hsd_tenaga');
        $this->db->where('kategori', $kategori);
        $this->db->order_by($sortBy, $sortDir);

        return $this->db->get()->result_array();
    }

    public function get_edit_status()
    {
        $this->db->select('*');
        $this->db->from('hsd_kontrol');
        $this->db->where('id_user', $this->session->userdata('id'));
        return $this->db->get()->row();
    }

    public function get_harga_kategori($kategori, $provinsi = '')
    {
        $this->db->select("id, provinsi, kota, subkat1, subkat2, items, kode, satuan, {$this->hargaField} as harga");
        $this->db->from("hsd_" . strtolower($kategori));
        if (!empty($provinsi)) {
            $provList = explode(',', $provinsi);
            $this->db->where_in('provinsi', $provList);
        }
        $query = $this->db->get();
        $result = $query->result_array();

        return [
            'columns' => ['no', 'subkat1', 'subkat2', 'items', 'kode', 'satuan', 'provinsi', 'kota', 'harga'],
            'data' => array_map(function ($row, $i) {
                $row['no'] = $i + 1;
                return $row;
            }, $result, array_keys($result))
        ];
    }

    public function get_tenaga_data($provinsi = '')
    {
        if ($provinsi) {
            $this->db->where('provinsi', $provinsi);
        }
        return $this->db->get('hsd_tenaga')->result_array();
    }

    public function get_kota_list($provinsi = '')
    {
        if ($provinsi) {
            $this->db->where('provinsi', $provinsi);
        }
        $this->db->distinct();
        $this->db->select('kota');
        $result = $this->db->get('hsd_tenaga')->result_array();
        return array_column($result, 'kota');
    }
}

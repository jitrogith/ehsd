<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Itemsmkk extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Itemsmkk_model');
        if (!$this->session->userdata('logged_in')) {
            redirect('');
        }

        $status = $this->session->userdata('status');

        if (!in_array($status, ['binamarga', 'administrator'])) {
            redirect('error404');
        }
    }

    public function index()
    {
        $this->load->view('admin/itemsmkk_view');
    }

    public function tes_data()
    {
        $data = $this->Itemsmkk_model->get_unique_items_smkk();
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }

    public function get_unique_items_ajax()
    {
        $this->load->model('admin/Itemsmkk_model');
        $result = $this->Itemsmkk_model->get_unique_items_smkk();

        $data = [];
        $no = 1;
        $status_user = $this->session->userdata('status');

        foreach ($result as $row) {
            $disabled = ($status_user === 'binamarga') ? 'disabled' : '';

            $editButton = '<button class="btn btn-sm btn-warning" ' . $disabled .
                ' onclick="editItem(' . htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') . ')">Edit</button>';

            $deleteButton = '<button class="btn btn-sm btn-danger" ' . $disabled .
                ' onclick="hapusItem(\'' . addslashes($row->items) . '\')">Delete</button>';

            $data[] = [
                'no' => $no++,
                'items' => $row->items,
                'kode' => $row->kode,
                'satuan' => $row->satuan,
                'subkat1' => $row->subkat1,
                'aksi' => $editButton . ' ' . $deleteButton
            ];
        }

        echo json_encode(['data' => $data]);
    }

    public function delete_item_by_name()
    {
        $item = $this->input->post('item');

        if (!$item) {
            show_error('Item tidak valid.', 400);
        }

        $this->load->model('admin/Itemsmkk_model');
        $this->Itemsmkk_model->delete_item_by_name($item);

        echo json_encode(['status' => 'success']);
    }

    public function update_item()
    {
        // Debug: cek data POST masuk
        log_message('error', 'UPDATE_ITEM POST: ' . print_r($_POST, true));

        $original = $this->input->post('original_item');
        $data = [
            'items'   => $this->input->post('item'),
            'kode'    => $this->input->post('kode'),
            'satuan'  => $this->input->post('satuan'),
            'subkat1' => $this->input->post('subkat1')
        ];

        // Validasi minimal
        if (!$original || !$data['items']) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
            return;
        }

        $this->db->where('items', $original);
        $updated = $this->db->update('hsd_smkk', $data);

        if ($updated) {
            echo json_encode(['status' => 'success']);
        } else {
            $error = $this->db->error(); // Ambil error MySQL jika ada
            log_message('error', 'DB ERROR: ' . print_r($error, true));
            echo json_encode(['status' => 'error', 'message' => 'Update gagal']);
        }
    }

    public function tambah_item()
    {
        $item = $this->input->post('item');
        $kode = $this->input->post('kode');
        $satuan = $this->input->post('satuan');
        $subkat1 = $this->input->post('subkat1');

        if (!$item || !$satuan) {
            echo json_encode(['status' => 'error', 'message' => 'Item dan Satuan wajib diisi']);
            return;
        }

        // Ambil semua kota (provinsi + kota) dari hsd_smkk
        $this->db->select('provinsi, kota');
        $this->db->group_by(['provinsi', 'kota']);
        $kotaList = $this->db->get('hsd_smkk')->result();

        // Ambil data id_user dari balai_provinsi
        $userMap = []; // [provinsi => id_user]
        $users = $this->db->get('balai_provinsi')->result();
        foreach ($users as $u) {
            $userMap[$u->provinsi] = $u->id_user;
        }

        $insertData = [];
        foreach ($kotaList as $row) {
            $prov = $row->provinsi;
            if (!isset($userMap[$prov])) continue; // skip jika id_user tidak ditemukan

            $insertData[] = [
                'id_user'  => $userMap[$prov],
                'items'    => $item,
                'kode'     => $kode,
                'satuan'   => $satuan,
                'subkat1'  => $subkat1,
                'provinsi' => $row->provinsi,
                'kota'     => $row->kota,
                'harga251'	=> 0,
                'harga252'	=> 0,
                'harga253'	=> 0,
                'harga254'	=> 0,
				'harga261'	=> 0,
                'harga262'	=> 0,
                'harga263'	=> 0,
                'harga264'	=> 0,
				'harga271'	=> 0,
                'harga272'	=> 0,
                'harga273'	=> 0,
                'harga274'	=> 0,
				'harga281'	=> 0,
                'harga282'	=> 0,
                'harga283'	=> 0,
                'harga284'	=> 0,
				'harga291'	=> 0,
                'harga292'	=> 0,
                'harga293'	=> 0,
                'harga294'	=> 0,
				'harga301'	=> 0,
                'harga302'	=> 0,
                'harga303'	=> 0,
                'harga304'	=> 0
            ];
        }

        if (!empty($insertData)) {
            $this->db->insert_batch('hsd_smkk', $insertData);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Tidak ada data kota atau ID user tidak ditemukan']);
        }
    }

    public function get_subkategori_dropdown()
    {
        $this->db->distinct();
        $this->db->select('subkat1');
        $this->db->from('hsd_smkk');
        $this->db->where('subkat1 IS NOT NULL', null, false);
        $this->db->order_by('subkat1');
        $result = $this->db->get()->result();

        $list = [];
        foreach ($result as $r) {
            $list[] = $r->subkat1;
        }

        echo json_encode($list);
    }
    
    public function get_satuan_dropdown()
    {
        $this->db->distinct();
        $this->db->select('satuan');
        $this->db->from('hsd_smkk');
        $this->db->where('satuan IS NOT NULL', null, false);
        $this->db->order_by('satuan');
        $result = $this->db->get()->result();

        $list = [];
        foreach ($result as $r) {
            $list[] = $r->satuan;
        }

        echo json_encode($list);
    }
}

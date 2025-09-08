<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Adminpengujianteknis1 extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('2029/Adminpengujianteknis_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        if (!$this->session->userdata('logged_in')) {
            redirect('');
        }

        $status = $this->session->userdata('status');

        if (!in_array($status, ['admin', 'user'])) {
            redirect('error404');
        }
    }

    public function index()
    {
        $id = $this->session->userdata('id');
        $data['kota_list'] = $this->Adminpengujianteknis_model->get_kota_by_user($id);
        $data['id'] = $id;
        $data['title'] = 'PENGUJIAN TEKNIS (Periode-1)';
        $data['balai'] = $this->Adminpengujianteknis_model->get_user($id);
        $data['kontrol'] = $this->Adminpengujianteknis_model->get_all_kontrol();
        $data['dokumen'] = $this->Adminpengujianteknis_model->get_dokumen_by_user($id);
        // $data['kontrol'] = (object)['pengujianteknis1' => '1']; // dummy data
        $this->load->view('2029/adminpengujianteknis1_view', $data);
    }

    public function get_data()
    {
        $id = $this->session->userdata('id');
        $keyword = $this->input->get('keyword', true);

        $raw = $this->Adminpengujianteknis_model->get_data_by_user_pengujianteknis1($id, $keyword);

        $result = [];
        foreach ($raw as $row) {
            $key = $row->subkat1 . '|' . $row->subkat2 . '|' . $row->items . '|' . $row->kode . '|' . $row->satuan;
            if (!isset($result[$key])) {
                $result[$key] = [
                    'subkat1' => $row->subkat1,
                    'subkat2' => $row->subkat2,
                    'items' => $row->items,
                    'kode' => $row->kode,
                    'satuan' => $row->satuan,
                    'harga_kota' => [],
                    'id_kota' => []
                ];
            }
            $result[$key]['harga_kota'][$row->kota] = (float)$row->harga291;
            $result[$key]['id_kota'][$row->kota] = $row->id;
        }

        echo json_encode(array_values($result));
    }

    public function save()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $updated = $input['data'];

        foreach ($updated as $row) {
            $harga_kota = $row['harga_kota'];
            $id_kota = $row['id_kota'];

            foreach ($harga_kota as $kota => $harga) {
                $id = $id_kota[$kota] ?? null;
                if ($id) {
                    $this->db->where('id', $id);
                    $this->db->update('hsd_pengujianteknis', ['harga291' => $harga]);
                }
            }
        }
        catat_log('Update eHSD', 'Update PengujianTeknis Periode-1');
        echo json_encode(['status' => 'ok']);
    }

    public function upload_dokumen()
    {
        $id_user = $this->session->userdata('id');
        $nama_user = $this->session->userdata('nama'); // pastikan session 'nama' tersedia
        $upload_path = './uploads/2029/pengujianteknis/';

        if (!file_exists($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $this->load->library('upload');

        $existing = $this->Adminpengujianteknis_model->get_dokumen_by_user($id_user);

        $file_configs = [
            'dokumen1' => [
                'db_field' => 'pengujianteknis11',
                'filename_prefix' => 'BAPenetapanHSPBalai_PengujianteknisP1_'
            ],
            'dokumen2' => [
                'db_field' => 'pengujianteknis12',
                'filename_prefix' => 'KuesionerBDLainnya_PengujianteknisP1_'
            ]
        ];

        foreach ($file_configs as $input_name => $cfg) {
            if (isset($_FILES[$input_name]['name']) && !empty($_FILES[$input_name]['name'])) {
                $nama_sanitized = preg_replace('/[^a-zA-Z0-9]/', '', $nama_user); // hapus karakter aneh
                $timestamp = date('dmy_His');
                $final_filename = $cfg['filename_prefix'] . $nama_sanitized . '_' . $timestamp . '.pdf';

                $config = [
                    'upload_path'   => $upload_path,
                    'allowed_types' => 'pdf',
                    'max_size'      => 20480, // 20MB
                    'file_name'     => $final_filename,
                    'overwrite'     => true
                ];
                $this->upload->initialize($config);

                if (!$this->upload->do_upload($input_name)) {
                    echo json_encode(['status' => false, 'error' => $this->upload->display_errors()]);
                    return;
                } else {
                    $upload_data = $this->upload->data();

                    // Hapus file lama jika ada
                    if (!empty($existing) && !empty($existing->{$cfg['db_field']})) {
                        $old_path = $upload_path . $existing->{$cfg['db_field']};
                        if (file_exists($old_path)) {
                            unlink($old_path);
                        }
                    }

                    // Simpan ke database
                    $this->Adminpengujianteknis_model->insert_or_update_dokumen($id_user, $cfg['db_field'], $upload_data['file_name']);
                    $this->load->helper('log'); // jika belum autoload
                    catat_log('upload', 'Upload file: ' . $upload_data['file_name']);
                    echo json_encode(['status' => true, 'filename' => $upload_data['file_name']]);
                    return;
                }
            }
        }
        echo json_encode(['status' => false, 'message' => 'Tidak ada file yang diupload.']);
    }
}

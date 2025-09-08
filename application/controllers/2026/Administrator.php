<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Administrator extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('2026/Administrator_model');
    // $this->load->model('2026/Hsd_model');
    if ($this->session->userdata('status') !== 'administrator' && $this->session->userdata('status') !== 'binamarga') {
      redirect('404');
    }
  }

  public function index()
  {
    $data['balai'] = $this->Administrator_model->get_all_balai();
    $data['isi'] = 'backend/administrator_view';
    $this->load->view('2026/frontend/layout', $data);
  }

  public function items()
  {
    $data['balai'] = $this->Administrator_model->get_all_balai();
    $data['isi'] = 'backend/administrator_additems_view';
    $this->load->view('2026/frontend/layout', $data);
  }

  public function get_subkat_by_kategori($kategori)
  {
    $this->load->model('2026/Administrator_model');
    $result = $this->Administrator_model->get_subkat_dropdown($kategori);
    echo json_encode($result);
  }


  public function save_item()
  {
    $kategori = $this->input->post('kategori');
    $item     = $this->input->post('item');
    $kode     = $this->input->post('kode');
    $satuan   = $this->input->post('satuan');
    $subkat1  = $this->input->post('subkat1');
    $subkat2  = $this->input->post('subkat2');

    // Ambil semua kota & provinsi dari tabel hsd_tenaga (sumber referensi kota)
    $kotaData = $this->Administrator_model->get_all_kota();

    // Tentukan nama tabel tujuan
    $tableName = 'hsd_' . strtolower($kategori);

    $insertData = [];
    foreach ($kotaData as $k) {
      $insertData[] = [
        'provinsi' => $k->provinsi,
        'kota'     => $k->kota,
        'items'    => $item,
        'satuan'   => $satuan,
        'kode'     => $kode,
        'harga'    => 0,
        'subkat1'  => $subkat1,
        'subkat2'  => $subkat2
      ];
    }

    $this->Administrator_model->insert_batch_items($tableName, $insertData);
    $this->session->set_flashdata('success', 'Item berhasil ditambahkan ke semua kota.');
    redirect('administrator');
  }

  public function save_data()
  {
    $json = file_get_contents('php://input');
    $payload = json_decode($json, true);

    if (!$payload || !isset($payload['kategori']) || !isset($payload['data'])) {
      http_response_code(400);
      echo json_encode(['error' => 'Payload tidak valid']);
      return;
    }

    $kategori = $payload['kategori'];
    $data = $payload['data'];

    // Validasi angka >= 0
    foreach ($data as $row) {
      foreach ($row as $key => $value) {
        if (is_numeric($value) && $value < 0) {
          http_response_code(400);
          echo json_encode(['error' => 'Angka harus >= 0']);
          return;
        }
      }
    }

    // Simpan ke database (sesuaikan logika simpan Anda)
    // Misal: update atau insert berdasarkan kolom "item" dan "provinsi" atau "kota"
    foreach ($data as $row) {
      // Simpan ke tabel sesuai kategori, misal:
      // $this->db->replace('hsd_tenaga', $row);
    }

    echo json_encode(['success' => true]);
  }


  private function get_table_name_by_kategori($kategori)
  {
    // Disesuaikan dengan struktur aplikasi kamu
    return 'hsd_harga';
  }

  public function get_data_json($kategori = 'tenaga')
  {
    $data = $this->Data_model->get_data_by_kategori($kategori);
    $result = [];

    foreach ($data as $i => $row) {
      $result[] = [
        $i + 1,
        $row->item,
        $row->kode,
        $row->satuan,
        '<button class="btn btn-sm btn-warning">Ubah</button> 
                 <button class="btn btn-sm btn-danger">Hapus</button>'
      ];
    }

    echo json_encode(["data" => $result]);
  }

  // ======================================
  // SWITCH START

  public function statusinput()
  {
    $this->Administrator_model->auto_update_kontrol_by_date();
    $data['users'] = $this->Administrator_model->get_all_users_with_kontrol();
    $this->load->view('2026/statusinput_view', $data);
  }

  public function update_kontrol()
  {
    $id_user = $this->input->post('id');
    $kolom = $this->input->post('kolom');
    $nilai = $this->input->post('nilai');

    if (in_array($kolom, [
      'tenaga26_1',
      'tenaga26_2',
      'tenaga26_3',
      'tenaga26_4'
    ])) {
      $updated = $this->Administrator_model->update_kontrol($id_user, $kolom, $nilai);
      echo json_encode(['status' => $updated ? 'success' : 'failed']);
    } else {
      echo json_encode(['status' => 'invalid_column']);
    }
  }

  public function periodekontrol()
  {
    $data['periode'] = $this->Administrator_model->get_periode();
    $this->load->view('2026/periodekontrol_view', $data);
  }

  public function simpan_periode()
  {
    $periode = $this->input->post('periode');
    $data = [];

    foreach ($periode as $item) {
      if (!empty($item['semester']) && !empty($item['start']) && !empty($item['end'])) {
        $data[] = [
          'semester' => $item['semester'],
          'start_date' => $item['start'],
          'end_date' => $item['end']
        ];
      }
    }

    $result = $this->Administrator_model->update_periode($data);
    echo json_encode(['status' => $result ? 'success' : 'failed']);
  }







  // SWITCH END
  // ======================================

}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ehsdperiode3 extends CI_Controller {
  public function __construct() {
    parent::__construct();
    $this->load->model('2025/Ehsdperiode3_model');
    if (!$this->session->userdata('logged_in')) {
      redirect('');
    }

    $status = $this->session->userdata('status');

    if (!in_array($status, ['binamarga', 'administrator'])) {
      redirect('error404');
    }
  }

  public function index() {
    $kategori = 'Tenaga'; // default
    $data['provinsi'] = $this->Ehsdperiode3_model->get_all_provinsi_by_kategori($kategori);
    $data['balai'] = $this->Ehsdperiode3_model->get_all_balai();
    // $data['isi'] = 'frontend/hsd_view';
    $this->load->view('2025/ehsdperiode3_view', $data);
  }
  public function test() {
    $kategori = 'Tenaga'; // default
    $data['provinsi'] = $this->Ehsdperiode3_model->get_all_provinsi_by_kategori($kategori);
    $data['balai'] = $this->Ehsdperiode3_model->get_all_balai();
    $data['isi'] = 'frontend/hsd_view_test';
    $this->load->view('frontend/layout', $data);
  }

  public function get_by_kategori($kategori = 'Tenaga', $provinsi = null) {
    header('Content-Type: application/json');
    $kategori = ucfirst(strtolower($kategori));
    $provinsi = urldecode($provinsi);
    $data = $this->Ehsdperiode3_model->get_by_kategori($kategori, $provinsi);
    echo json_encode($data);
  }

  public function get_provinsi_dropdown($balai) {
    header('Content-Type: application/json');
    $data = $this->Ehsdperiode3_model->get_provinsi_by_balai(urldecode($balai));
    echo json_encode($data);
  }

  public function get_by_balai($kategori = 'Tenaga', $balai = null) {
    header('Content-Type: application/json');
    $kategori = ucfirst(strtolower($kategori));
    $balai = urldecode($balai);
    $data = $this->Ehsdperiode3_model->get_by_balai($kategori, $balai);
    echo json_encode($data);
  }

  public function save_data() {
    $json = file_get_contents('php://input');
    $input = json_decode($json, true);

    if (!isset($input['kategori']) || !isset($input['data'])) {
      echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
      return;
    }


    $kategori = strtolower($input['kategori']);
    $data = $input['data'];

    $table = $this->Ehsdperiode3_model->get_table($kategori);

    foreach ($data as $row) {
      $item = $row['Item'] ?? $row['item'] ?? null;
      if (!$item) continue;
    
      $subkat1 = $row['Subkat1'] ?? $row['subkat1'] ?? null;
      $subkat2 = $row['Subkat2'] ?? $row['subkat2'] ?? null;
    
      foreach ($row as $kota => $harga) {
        if (in_array(strtolower($kota), ['item', 'subkat1', 'subkat2'])) continue;
        $harga = str_replace(['.', ','], ['', '.'], $harga);
    
        $this->db->where('items', $item);
        if ($subkat1) $this->db->where('subkat1', $subkat1);
        if ($subkat2) $this->db->where('subkat2', $subkat2);
        $this->db->where('kota', $kota);
        $this->db->update($table, ['harga251' => floatval($harga)]);
      }
    }
    echo json_encode(['status' => 'success']);
  }
  
  public function get_sorted_data()
    {
        $kategori = $this->input->post('kategori');
        $sortBy   = $this->input->post('sort_by');
        $sortDir  = $this->input->post('sort_dir');
    
        $this->load->model('Ehsdperiode3_model');
        $data = $this->Ehsdperiode3_model->get_sorted_data($kategori, $sortBy, $sortDir);
    
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

  
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chartprogress extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('2029/Chartprogress_model');
    if (!$this->session->userdata('logged_in')) {
      redirect('Auth');
    }
  }

  public function index()
  {
    $data['kota'] = $this->Chartprogress_model->get_all_kota();
    $data['items_progress'] = $this->Chartprogress_model->get_all_items();
    $this->load->view('2029/chartprogress_view', $data);
  }

  public function get_dropdown_options()
  {
    $kategori = $this->input->post('kategori');
    $data = $this->Chartprogress_model->get_dropdown_data($kategori);
    echo json_encode($data);
  }

  public function get_chart_data()
  {
    $kategori = $this->input->post('kategori');
    $kota = $this->input->post('kota');
    $item = $this->input->post('item');
    $data = $this->Chartprogress_model->get_item_prices($kategori, $kota, $item);
    echo json_encode($data);
  }
}

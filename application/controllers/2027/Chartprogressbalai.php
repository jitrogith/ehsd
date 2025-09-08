<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chartprogressbalai extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('2027/Chartprogressbalai_model');
        if (!$this->session->userdata('logged_in')) {
            redirect('Auth');
        }
    }

    public function index()
    {
        $data['kota'] = $this->Chartprogressbalai_model->get_all_kota();
        $data['items_progress'] = $this->Chartprogressbalai_model->get_all_items();
        $this->load->view('2027/chartprogressbalai_view', $data);
    }

    public function get_dropdown_options()
    {
        $kategori = $this->input->post('kategori');
        $data = $this->Chartprogressbalai_model->get_dropdown_data($kategori);
        echo json_encode($data);
    }

    public function get_chart_data()
    {
        $kategori = $this->input->post('kategori');
        $kota = $this->input->post('kota');
        $item = $this->input->post('item');
        $data = $this->Chartprogressbalai_model->get_item_prices($kategori, $kota, $item);
        echo json_encode($data);
    }

    public function get_provinsi()
    {
        $data = $this->Chartprogressbalai_model->get_provinsi_by_user();
        echo json_encode($data);
    }

    public function get_kota_by_provinsi()
    {
        $kategori = $this->input->post('kategori');
        $provinsi = $this->input->post('provinsi');
        $data = $this->Chartprogressbalai_model->get_kota_by_provinsi($kategori, $provinsi);
        echo json_encode($data);
    }
}

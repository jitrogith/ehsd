<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chartminmaxbalai extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('2026/Chartminmaxbalai_model');
    }

    public function index()
    {
        $id_user = $this->session->userdata('id');
        $data['kategori'] = ['tenaga', 'material', 'alat', 'itempekerjaan', 'smkk', 'pengujianteknis'];
        $data['balai'] = $this->Chartminmaxbalai_model->get_balai_by_user($id_user);
        $data['default_kategori'] = 'tenaga';
        $data['default_item'] = 'Pekerja';
        $this->load->view('2026/chartminmaxbalai_view', $data);
    }

    public function get_provinsi_by_balai()
    {
        $balai = $this->input->post('balai');
        $provinsi = $this->Chartminmaxbalai_model->get_provinsi_by_balai($balai);
        echo json_encode($provinsi);
    }

    public function get_items_by_kategori()
    {
        $kategori = $this->input->post('kategori');
        $table = 'hsd_' . strtolower($kategori);
        $items = $this->Chartminmaxbalai_model->get_items_by_kategori($table);
        echo json_encode($items);
    }

    public function get_chart_data()
    {
        $kategori = $this->input->post('kategori');
        $item = $this->input->post('item');
        $provinsi = $this->input->post('provinsi');
        $balai = $this->input->post('balai');

        $data = $this->Chartminmaxbalai_model->get_chart_data($kategori, $item, $provinsi, $balai);
        echo json_encode($data);
    }

    public function get_table_data()
    {
        $kategori = $this->input->post('kategori');
        $item = $this->input->post('item');
        $balai = $this->input->post('balai');
        $provinsi = $this->input->post('provinsi');

        $data = $this->Chartminmaxbalai_model->get_table_data($kategori, $item, $balai, $provinsi);
        echo json_encode($data);
    }
}

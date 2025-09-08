<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chartharga extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('2030/Chartharga_model');
    }

    public function index()
    {
        $this->load->view('2030/backend/admin/chartharga_view');
    }

    public function get_items_by_table($table)
    {
        $items = $this->Chartharga_model->get_items($table);
        echo json_encode($items);
    }

    public function get_all_provinsi()
    {
        $provinsi = $this->Chartharga_model->get_all_provinsi();
        echo json_encode($provinsi);
    }

    public function get_chart_data_harga()
    {
        $table = $this->input->post('tabel');
        $item = $this->input->post('item');
        $provinsi = $this->input->post('provinsi');

        $data = $this->Chartharga_model->get_chart_data($table, $item, $provinsi);
        echo json_encode($data);
    }

    public function get_provinsi_by_balai($balai)
    {
        $balai = urldecode($balai);
        $provinsi = $this->Chartharga_model->get_provinsi_by_balai($balai);
        echo json_encode($provinsi);
    }
}

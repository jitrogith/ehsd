<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Charttenaga_balai extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('2026/Adminalat_model');
        $this->load->model('2026/Chart_itemtenagabalai_model');
        if (!$this->session->userdata('id')) {
            redirect('Auth');
        }
    }

    public function index()
    {
        $id = $this->session->userdata('id');
        $data['balai'] = $this->Adminalat_model->get_user($id);
        $data['items'] = $this->Chart_itemtenagabalai_model->get_items();
        $data['default_item'] = 'Pekerja';
        $data['title'] = 'TENAGA';
        $this->load->view('2026/backend/admin/chart_itemtenagabalai_view', $data);
    }

    public function get_chart_data()
    {
        $item = $this->input->post('item');
        $data = $this->Chart_itemtenagabalai_model->get_chart_data($item);
        echo json_encode($data);
    }
}

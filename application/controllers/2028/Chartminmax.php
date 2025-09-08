<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chartminmax extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('2028/Chartminmax_model');
        if (!$this->session->userdata('logged_in')) {
            redirect('Auth');
        }
    }

    public function index()
    {
        $data['kategori'] = ['tenaga', 'material', 'alat', 'itempekerjaan', 'smkk', 'pengujianteknis'];
        $data['selected_kategori'] = 'tenaga';
        $data['items'] = $this->Chartminmax_model->get_items_by_kategori('tenaga');
        $data['selected_item'] = 'Pekerja'; // default
        $this->load->view('2028/chartminmax_view', $data);
    }

    public function get_items()
    {
        $kategori = $this->input->post('kategori');
        $items = $this->Chartminmax_model->get_items_by_kategori($kategori);
        echo json_encode($items);
    }

    public function get_chart_data()
    {
        $kategori = $this->input->post('kategori');
        $item = $this->input->post('item');
        $data = $this->Chartminmax_model->get_chart_data($kategori, $item);
        echo json_encode($data);
    }
}

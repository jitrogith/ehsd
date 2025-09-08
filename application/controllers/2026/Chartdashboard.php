<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chartdashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('2026/Chartminmaxall_model');
        $this->load->model('2026/Chartminmaxbalai_model');
        $this->load->model('2026/Chartminmax_model');
        $this->load->model('2026/Chartprogress_model');
        $this->load->model('2026/Chartdashboard_model');
        $this->load->model('2026/Chartharga_model');
        // if (!$this->session->userdata('logged_in')) {
        //     redirect('/');
        // }
    }

    public function index()
    {

        // ChartminmaxBalai
        $id_user = $this->session->userdata('id');
        $data['kategori'] = ['tenaga', 'material', 'alat', 'itempekerjaan', 'smkk', 'pengujianteknis'];
        $data['balai'] = $this->Chartminmaxbalai_model->get_balai_by_user($id_user);

        // ChartminmaxAll
        $data['kategori'] = $this->Chartminmaxall_model->get_all_categories();
        $data['items'] = $this->Chartminmaxall_model->get_items_by_category('tenaga'); // default
        $data['provinsi'] = $this->Chartminmaxall_model->get_provinsi_by_category('tenaga'); // default
        $data['default_kategori'] = 'tenaga';
        $data['default_item'] = 'Pekerja';

        $data['kota'] = $this->Chartprogress_model->get_all_kota();
        $data['items_progress'] = $this->Chartprogress_model->get_all_items();

        $data['jumlah_balai'] = $this->Chartdashboard_model->count_balai();
        $data['jumlah_provinsi'] = $this->Chartdashboard_model->count_provinsi();
        $data['jumlah_kota'] = $this->Chartdashboard_model->count_kota();
        $data['jumlah_user'] = $this->Chartdashboard_model->count_all_user();
        $data['jumlah_admin'] = $this->Chartdashboard_model->count_by_status('admin');
        $data['jumlah_user_biasa'] = $this->Chartdashboard_model->count_by_status('user');

        if ($this->session->userdata('status') == 'administrator' || $this->session->userdata('status') == 'binamarga') {

            $data['balai_list'] = $this->Chartdashboard_model->get_balai_list();
            $data['default_provinsi'] = $this->Chartdashboard_model->get_provinsi_by_balai();
        }

        if ($this->session->userdata('status') == 'admin' || $this->session->userdata('status') == 'user') {
            $id_user = $this->session->userdata('id');
            $user_status = $this->session->userdata('status');
            $data['balai_list'] = $this->Chartdashboard_model->get_balai_by_user($id_user);

            $default_balai = $data['balai_list'][0]['balai'] ?? '';
            $data['default_provinsi'] = $this->Chartdashboard_model->get_provinsi_by_user($default_balai);
            $data['default_provinsi_name'] = $data['default_provinsi'][0] ?? '';
        }

        $this->load->view('2026/chartdashboard_view', $data);
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Log extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Log_model');
        if (!$this->session->userdata('logged_in')) {
            redirect('');
        }

        $status = $this->session->userdata('status');

        if (!in_array($status, ['binamarga', 'administrator'])) {
            redirect('error404');
        }
    }

    public function index()
    {
        $this->load->model('admin/Log_model');
        $data['logs'] = $this->Log_model->get_all_log();
        $this->load->view('admin/log_view', $data);
    }
}

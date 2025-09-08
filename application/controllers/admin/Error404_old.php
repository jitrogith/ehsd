<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Error404 extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('id')) {
        redirect('/');
        }
    }

    public function index()
    {
        $this->output->set_status_header('404');
        $this->load->view('admin/error404');
    }
}

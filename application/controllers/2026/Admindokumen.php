<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admindokumen extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('2026/Dokumen_model');
        if (!$this->session->userdata('logged_in')) {
            redirect('');
        }

        $status = $this->session->userdata('status');

        if (!in_array($status, ['binamarga', 'administrator'])) {
            redirect('error404');
        }
    }

    public function tenaga()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2026/dokumentenaga_view', $data);
    }

    public function material()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2026/dokumenmaterial_view', $data);
    }

    public function alat()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2026/dokumenalat_view', $data);
    }

    public function itempekerjaan()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2026/dokumenitempekerjaan_view', $data);
    }

    public function smkk()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2026/dokumensmkk_view', $data);
    }

    public function pengujianteknis()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2026/dokumenpengujianteknis_view', $data);
    }
}

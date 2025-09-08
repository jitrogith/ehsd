<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admindokumen extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('2028/Dokumen_model');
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
        $this->load->view('2028/dokumentenaga_view', $data);
    }

    public function material()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2028/dokumenmaterial_view', $data);
    }

    public function alat()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2028/dokumenalat_view', $data);
    }

    public function itempekerjaan()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2028/dokumenitempekerjaan_view', $data);
    }

    public function smkk()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2028/dokumensmkk_view', $data);
    }

    public function pengujianteknis()
    {
        $data['dokumen'] = $this->Dokumen_model->get_all_dokumen();
        $this->load->view('2028/dokumenpengujianteknis_view', $data);
    }
}

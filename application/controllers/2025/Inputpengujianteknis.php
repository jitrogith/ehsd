<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inputpengujianteknis extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('2025/Inputpengujianteknis_model');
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
        $this->load->helper('warna'); // panggil helper
        $data['title'] = "Persentase Input Data";

        $data['rekap'] = $this->Inputpengujianteknis_model->get_rekap_per_balai();

        $data['klasifikasi_warna'] = [
            ['warna' => '#f8d7da', 'label' => '(0% - <20%)'],
            ['warna' => '#ffe0b2', 'label' => '(20% - <50%)'],
            ['warna' => '#fff9c4', 'label' => '(50% - <75%)'],
            ['warna' => '#d0f0c0', 'label' => '(≥75%)'],
        ];
       
        $this->load->view('2025/input_view', $data);
    }

}

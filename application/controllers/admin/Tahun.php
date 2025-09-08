<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tahun extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('admin/Tahun_model');
        if (!$this->session->userdata('logged_in')) {
            redirect('');
        }

        $status = $this->session->userdata('status');

        if (!in_array($status, ['binamarga', 'administrator'])) {
            redirect('error404');
        }
    }

    public function index() {
        $data['tahun'] = $this->Tahun_model->get_all();
        $this->load->view('admin/tahun_view', $data);
    }

    public function update_status() {
        $tahun_aktif = $this->input->post('tahun'); // array berisi tahun yang dicentang
    
        // reset semua ke nonaktif
        $this->Tahun_model->reset_status();
    
        // aktifkan yang dicentang
        if (!empty($tahun_aktif)) {
            foreach ($tahun_aktif as $t) {
                $this->Tahun_model->update_status($t, 'aktif');
            }
        }
    
        $this->session->set_flashdata('msg', 'Status tahun diperbarui!');
        redirect('admin/tahun');
    }

}

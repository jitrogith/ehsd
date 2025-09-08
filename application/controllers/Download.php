<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Download extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('download'); // helper bawaan CI
        $this->load->helper('file');     // jika perlu
    }

    public function manual($file) {
        // mapping file supaya aman
        $allowed_files = [
            'balai' => 'uploads/Manual_eHSDBM_Balai.pdf',
            'pusat' => 'uploads/Manual_eHSDBM_Admin_Pusat.pdf'
        ];

        if (!isset($allowed_files[$file])) {
            show_404();
        }

        $path = FCPATH . $allowed_files[$file];

        if (!file_exists($path)) {
            show_404();
        }

        // catat log
        catat_log('Download Manual', $allowed_files[$file]);

        // force download
        force_download($path, NULL);
    }
}

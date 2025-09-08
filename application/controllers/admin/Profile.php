<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('admin/User_model');
        $this->load->library('session');
        $this->load->helper(array('form', 'url'));
        if (!$this->session->userdata('logged_in')) {
            redirect('/');
        }
    }

    public function index() {
        $id_user = $this->session->userdata('idreal');
        $data['user'] = $this->User_model->get_user_by_id($id_user);
        $this->load->view('admin/profile_view', $data);
    }

    public function update_password() {
        $id_user = $this->session->userdata('idreal');
        $old = $this->input->post('old_password');
        $new = $this->input->post('new_password');

        $user = $this->User_model->get_user_by_id($id_user);
        if (password_verify($old, $user->password)) {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $this->User_model->update_password($id_user, $hashed);
            $this->session->set_flashdata('successprofile', 'Password berhasil diubah.');
        } else {
            $this->session->set_flashdata('erroprofiler', 'Password lama salah.');
        }
		catat_log('Update Profile', 'Update Password');
        redirect('admin/profile');
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/User_model');
        $this->load->helper(['form', 'url']);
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
        $data['users'] = $this->User_model->get_all_users();
        $this->load->view('admin/user_view', $data);
    }

    public function add()
    {
        $data['balai_list'] = $this->User_model->get_balai_with_id_user();
        $this->session->set_flashdata('message', 'User baru berhasil ditambahkan.');
        $this->load->view('admin/user_add_view', $data);
    }

    public function insert()
    {
        $data = [
            'id_user' => $this->input->post('id_user'),
            'nama' => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'balai' => $this->input->post('balai'),
            'email' => $this->input->post('email'),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'status' => $this->input->post('status')
        ];
        $this->User_model->insert_user($data);
        redirect('admin/user');
    }

    public function edit($id)
    {
        $data['user'] = $this->User_model->get_user($id);
        $data['balai_list'] = $this->User_model->get_balai_with_id_user();
        $this->load->view('admin/user_edit_view', $data);
    }

    public function update($id)
    {
        $data = [
            'id_user' => $this->input->post('id_user'),
            'nama' => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'balai' => $this->input->post('balai'),
            'email' => $this->input->post('email'),
            'status' => $this->input->post('status')
        ];

        if ($this->input->post('password')) {
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        }

        $this->User_model->update_user($id, $data);
        $this->session->set_flashdata('message', 'User berhasil diupdate.');
        redirect('admin/user');
    }

    public function delete($id)
    {
        $this->User_model->delete_user($id);
        $this->session->set_flashdata('message', 'User berhasil didelete.');
        redirect('admin/user');
    }

    public function reset_password($id)
    {
        $default_password = 'Admin123#';
        $data = [
            'password' => password_hash($default_password, PASSWORD_DEFAULT)
        ];
        $this->User_model->update_user($id, $data);
        $this->session->set_flashdata('message', 'Password berhasil direset.');
        redirect('admin/user');
    }
}

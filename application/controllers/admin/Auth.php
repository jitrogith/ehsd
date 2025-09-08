<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('admin/User_model');
    $this->load->library('session');
    $this->load->library('email');
  }

  public function index()
  {
    $data['isi'] = 'auth/login_view';
    $this->load->view('frontend/layout', $data);
  }

  public function login()
  {
    ob_clean();
    $email = $this->input->post('email');
    $password = $this->input->post('password');

    $user = $this->User_model->get_by_email($email);

    if ($user && password_verify($password, $user->password)) {
      $this->session->set_userdata([
        'id' => $user->id_user,
        'idreal' => $user->id,
        'nama' => $user->nama,
        'username' => $user->username,
        'email' => $user->email,
        'status' => $user->status,
        'balai' => $user->balai,
        'balai_list' => $balai,
        'can_edit' => $user->can_edit,
        'logged_in' => true
      ]);
      catat_log('login', 'Berhasil login');

      redirect('/2025');
      // echo 'success';
    } else {
      $this->session->set_flashdata('error', 'Email atau password salah.');
      redirect(base_url(''));
    }
    exit;
  }

  public function register()
  {
    if (($this->session->userdata('logged_in') && $this->session->userdata('status') == 'administrator')) {
      $data['isi'] = 'admin/auth/register_view';
      // $this->load->view('auth/register_view');
      $this->load->view('frontend/layout', $data);
    } else {
      redirect('404');
    }
  }

  public function register_submit()
  {
    $data = [
      'nama' => $this->input->post('nama'),
      'email' => $this->input->post('email'),
      'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
      'status' => $this->input->post('status')
    ];
    $this->User_model->insert($data);
    redirect('2025/auth');
  }

  public function logout()
  {
    catat_log('logout', 'Berhasil logout');
    $this->session->sess_destroy();

    redirect('/2025');
  }

  public function registeruser()
  {
    // $data['isi'] = 'auth/registeruser_view';
    $this->load->view('frontend/layout', $data);
  }
}

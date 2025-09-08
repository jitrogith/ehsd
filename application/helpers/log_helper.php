<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

function catat_log($aktivitas, $keterangan = '')
{
    $CI =& get_instance();

    if (!$CI->session->userdata('id')) return; // hanya log jika user login

    $data = [
        'id_user'     => $CI->session->userdata('id'),
        'aktivitas'   => $aktivitas,
        'keterangan'  => $keterangan,
        'ip_address'  => $CI->input->ip_address(),
        'user_agent'  => $CI->input->user_agent()
    ];

    $CI->db->insert('log_aktivitas', $data);
}

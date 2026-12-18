<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base controller untuk halaman yang wajib login.
 * Memakai session 'logged_in' yang diset oleh Auth::login().
 */
class Auth_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ( ! $this->session->userdata('logged_in'))
        {
            redirect('auth');
        }

        $this->load->helper('ui'); // status_badge()
    }

    /** Tampilkan $view di dalam layout utama (views/main.php). */
    protected function render($view, $data = array())
    {
        $data['page'] = $view;

        if ( ! isset($data['active_menu']))
        {
            $data['active_menu'] = isset($data['active']) ? $data['active'] : '';
        }

        // Auth::login() menyimpan 'nama' & 'email'; Dashboard membaca 'user_name' & 'user_email'
        if (empty($data['user_name']))  { $data['user_name']  = $this->session->userdata('nama'); }
        if (empty($data['user_email'])) { $data['user_email'] = $this->session->userdata('email'); }

        $this->load->view('main', $data);
    }
}
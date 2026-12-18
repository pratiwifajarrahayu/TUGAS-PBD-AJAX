<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth');
    }

    public function index() {
        $data['title'] = 'Jadwal';
        $data['active_menu'] = 'jadwal';
        $data['page'] = 'pages/jadwal';
        $this->load->view('main', $data);
    }
}
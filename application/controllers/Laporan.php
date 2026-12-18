<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth');
    }

    public function index() {
        $data['title'] = 'Laporan';
        $data['active_menu'] = 'laporan';
        $data['page'] = 'pages/laporan';
        $this->load->view('main', $data);
    }
}
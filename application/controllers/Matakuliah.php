<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Matakuliah extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth');
    }

    public function index() {
        $data['title'] = 'Mata Kuliah';
        $data['active_menu'] = 'matakuliah';
        $data['page'] = 'pages/matakuliah';
        $this->load->view('main', $data);
    }
}
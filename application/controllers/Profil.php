<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Profil Saya';
        $data['active_menu'] = 'profil';
        $data['page'] = 'profil/index';

        $this->load->view('main', $data);
    }

    public function update()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('no_hp', 'No. HP', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->index();
        } else {
            // Update session (simulasi update profil)
            $this->session->set_userdata([
                'nama'   => $this->input->post('nama'),
                'email'  => $this->input->post('email'),
                'no_hp'  => $this->input->post('no_hp'),
                'jurusan'=> $this->input->post('jurusan')
            ]);

            $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
            redirect('profil');
        }
    }
}
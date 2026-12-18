<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Pastikan base class dimuat
require_once APPPATH.'core/Auth_Controller.php';

class Dashboard extends Auth_Controller
   { public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->model('User_model');
    }

    public function index()
    {
        $data = array(
            'title'       => 'Dashboard',
            'active'      => 'dashboard',
            'user_name'   => $this->session->userdata('user_name'),
            'user_email'  => $this->session->userdata('user_email'),
            'total'       => $this->Mahasiswa_model->count_all(),
            'prodi'       => $this->Mahasiswa_model->count_prodi(),
            'kelas'       => $this->Mahasiswa_model->count_kelas(),
            'aktif'       => $this->Mahasiswa_model->count_by_status('Aktif'),
            'latest'      => $this->Mahasiswa_model->get_latest(5),
        );
        $this->render('dashboard/index', $data);
    }

    public function profil()
    {
        if ($this->input->method() === 'post')
        {
            $this->_set_profil_rules();

            if ($this->form_validation->run())
            {
                $payload = array(
                    'nim'        => $this->input->post('npm', TRUE),
                    'nama'       => $this->input->post('nama', TRUE),
                    'email'      => $this->session->userdata('user_email'),
                    'prodi'      => $this->input->post('prodi', TRUE),
                    'kelas'      => $this->input->post('semester', TRUE),
                    'status'     => 'Aktif',
                    'alamat'     => '',
                    'created_at' => date('Y-m-d H:i:s'),
                );

                $existing = $this->db->get_where('mahasiswa', array('email' => $payload['email']))->row();
                if ($existing)
                {
                    $payload['email'] = $this->input->post('npm', TRUE) . '@mahasiswa.local';
                }

                $this->Mahasiswa_model->insert($payload);
                $this->session->set_flashdata('success', 'Data mahasiswa berhasil disimpan.');
                redirect('profil');
            }
        }

        $data = array(
            'title'  => 'Profil',
            'active' => 'profil',
            'user'   => $this->User_model->get_by_id($this->session->userdata('user_id')),
            'prodi'  => $this->Mahasiswa_model->prodi_options(),
        );
        $this->render('dashboard/profil', $data);
    }

    private function _set_profil_rules()
    {
        $prodi = implode(',', $this->Mahasiswa_model->prodi_options());

        $this->form_validation->set_rules('nama', 'Nama Mahasiswa', 'trim|required|min_length[3]|max_length[100]', array(
            'required'   => 'Nama mahasiswa wajib diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
        ));
        $this->form_validation->set_rules('npm', 'NPM', 'trim|required|numeric|min_length[5]|max_length[15]|is_unique[mahasiswa.nim]', array(
            'required'   => 'NPM wajib diisi.',
            'numeric'    => 'NPM hanya boleh berisi angka.',
            'min_length' => 'NPM minimal 5 digit.',
            'max_length' => 'NPM maksimal 15 digit.',
            'is_unique'  => 'NPM sudah terdaftar.',
        ));
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required|in_list['.$prodi.']', array(
            'required' => 'Pilih program studi.',
            'in_list'  => 'Program studi tidak valid.',
        ));
        $this->form_validation->set_rules('semester', 'Semester', 'trim|required|integer|greater_than[0]|less_than_equal_to[14]', array(
            'required'           => 'Semester wajib diisi.',
            'integer'            => 'Semester harus berupa angka.',
            'greater_than'       => 'Semester minimal 1.',
            'less_than_equal_to' => 'Semester maksimal 14.',
        ));
    }
}
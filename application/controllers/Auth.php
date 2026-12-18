<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    private $users = [
        [
            'username' => 'mahasiswa1',
            'password' => '123456',
            'nama'     => 'Pratiwi Fajar Rahayu',
            'nim'      => '24111100034',
            'jurusan'  => 'Informatika',
            'email'    => 'pratiwi@email.com',
            'no_hp'    => '085713863747'
        ],
        [
            'username' => 'mahasiswa2',
            'password' => '123456',
            'nama'     => 'Kim Mingyu',
            'nim'      => '2411100001',
            'jurusan'  => 'Informatika',
            'email'    => 'mingyu@email.com',
            'no_hp'    => '08129876543'
        ]
    ];

    public function index()
    {
        // Jika sudah login, langsung ke dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        $this->load->view('auth/login');
    }

    public function login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = null;
        foreach ($this->users as $u) {
            if ($u['username'] === $username && $u['password'] === $password) {
                $user = $u;
                break;
            }
        }

        if ($user) {
            $session_data = [
                'username'  => $user['username'],
                'nama'      => $user['nama'],
                'nim'       => $user['nim'],
                'jurusan'   => $user['jurusan'],
                'email'     => $user['email'],
                'no_hp'     => $user['no_hp'],
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($session_data);
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username atau Password salah!');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
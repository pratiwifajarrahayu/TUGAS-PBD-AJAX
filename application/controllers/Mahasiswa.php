<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    private $mahasiswa_list = [
        ['id' => 1, 'nim' => '24111100034', 'nama' => 'Pratiwi Fajar Rahaayu', 'jurusan' => 'Informatika', 'status' => 'Aktif'],
        ['id' => 2, 'nim' => '24111100001', 'nama' => 'Kim Mingyu', 'jurusan' => 'Informatika', 'status' => 'Cuti'],
        ['id' => 3, 'nim' => '2411100003', 'nama' => 'Lee Chan', 'jurusan' => 'Teknik Industri', 'status' => 'Aktif'],
        ['id' => 4, 'nim' => '2411100004', 'nama' => 'Lee Dokyeom', 'jurusan' => 'Informatika', 'status' => 'Lulus'],
        ['id' => 5, 'nim' => '2411111005', 'nama' => '', 'jurusan' => 'Sistem Informasi', 'status' => 'Aktif'],
        ['id' => 6, 'nim' => '2411100006', 'nama' => 'Fitri Handayani', 'jurusan' => 'Teknik Industri', 'status' => 'Cuti'],
    ];

    public function __construct()
    {
        parent::__construct();

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            // Request AJAX harus dijawab JSON (bukan redirect HTML) agar bisa dibaca JavaScript
            if ($this->input->is_ajax_request()) {
                $this->_json(401, [
                    'status'  => false,
                    'message' => 'Sesi login Anda telah berakhir. Silakan login kembali.'
                ]);
                $this->output->_display();
                exit;
            }
            redirect('auth');
        }

        $this->load->model('Mahasiswa_model');
        $this->load->helper('ui'); // status_badge()
    }

    public function index()
    {
        $data['title'] = 'Data Mahasiswa';
        $data['active_menu'] = 'mahasiswa';
        $data['page'] = 'mahasiswa/index';
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();

        $this->load->view('main', $data);
    }

    public function form($id = null)
    {
        $data['title'] = $id ? 'Edit Mahasiswa' : 'Tambah Mahasiswa';
        $data['active_menu'] = 'mahasiswa';
        $data['page'] = 'mahasiswa/form';
        $data['mahasiswa'] = null;

        if ($id) {
            foreach ($this->mahasiswa_list as $m) {
                if ($m['id'] == $id) {
                    $data['mahasiswa'] = $m;
                    break;
                }
            }
        }

        $this->load->view('main', $data);
    }

    public function simpan()
    {
        $this->form_validation->set_rules('nim', 'NIM', 'required|min_length[5]|max_length[15]');
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|min_length[3]');
        $this->form_validation->set_rules('jurusan', 'Jurusan', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = $this->input->post('id') ? 'Edit Mahasiswa' : 'Tambah Mahasiswa';
            $data['active_menu'] = 'mahasiswa';
            $data['page'] = 'mahasiswa/form';
            $data['mahasiswa'] = $this->input->post();
            $this->load->view('main', $data);
        } else {
            $this->session->set_flashdata('success', 'Data mahasiswa berhasil disimpan!');
            redirect('mahasiswa');
        }
    }

    public function hapus($id)
    {
        $this->session->set_flashdata('success', 'Data mahasiswa berhasil dihapus!');
        redirect('mahasiswa');
    }

    // =====================================================================
    //  AJAX + JSON: pencarian & update data mahasiswa tanpa reload halaman
    // =====================================================================

    /**
     * GET  mahasiswa/get_mahasiswa/{id}
     * Mengembalikan data mahasiswa dalam format JSON.
     */
    public function get_mahasiswa($id = NULL)
    {
        if ($this->input->method() !== 'get') {
            return $this->_json(405, ['status' => false, 'message' => 'Metode request harus GET.']);
        }

        $id = trim((string) $id);

        if ($id === '') {
            return $this->_json(400, ['status' => false, 'message' => 'ID mahasiswa tidak boleh kosong.']);
        }
        if (!ctype_digit($id)) {
            return $this->_json(400, ['status' => false, 'message' => 'ID mahasiswa harus berupa angka.']);
        }

        $mhs = $this->Mahasiswa_model->get_by_id($id);

        if (!$mhs) {
            return $this->_json(404, ['status' => false, 'message' => 'Data mahasiswa tidak ditemukan']);
        }

        return $this->_json(200, [
            'status'  => true,
            'message' => 'Data mahasiswa ditemukan.',
            'data'    => $this->_format($mhs)
        ]);
    }

    /**
     * POST mahasiswa/update
     * Menerima id, nim, nama, email -> validasi -> update -> JSON.
     */
    public function update()
    {
        if ($this->input->method() !== 'post') {
            return $this->_json(405, ['status' => false, 'message' => 'Metode request harus POST.']);
        }

        $id    = $this->_post_string('id');
        $nim   = $this->_post_string('nim');
        $nama  = $this->_post_string('nama');
        $email = $this->_post_string('email');

        // ---- Validasi ----
        $errors = [];

        if ($id === '' || !ctype_digit($id)) {
            $errors['id'] = 'ID mahasiswa tidak valid. Cari data mahasiswa terlebih dahulu.';
        }

        if ($nim === '') {
            $errors['nim'] = 'NPM tidak boleh kosong.';
        } elseif (mb_strlen($nim) > 20) {
            $errors['nim'] = 'NPM maksimal 20 karakter.';
        }

        if ($nama === '') {
            $errors['nama'] = 'Nama lengkap tidak boleh kosong.';
        } elseif (mb_strlen($nama) > 100) {
            $errors['nama'] = 'Nama maksimal 100 karakter.';
        }

        if ($email === '') {
            $errors['email'] = 'Email tidak boleh kosong.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif (mb_strlen($email) > 100) {
            $errors['email'] = 'Email maksimal 100 karakter.';
        }

        if (!empty($errors)) {
            return $this->_json(422, [
                'status'  => false,
                'message' => reset($errors),
                'errors'  => $errors
            ]);
        }

        // ---- Pastikan data ada ----
        if (!$this->Mahasiswa_model->get_by_id($id)) {
            return $this->_json(404, ['status' => false, 'message' => 'Data mahasiswa tidak ditemukan']);
        }

        // ---- Update (hanya 3 kolom ini; WHERE id ada di model) ----
        $ok = $this->Mahasiswa_model->update_data($id, [
            'nim'   => $nim,
            'nama'  => $nama,
            'email' => $email
        ]);

        if (!$ok) {
            return $this->_json(500, [
                'status'  => false,
                'message' => 'Gagal memperbarui data di database. Silakan coba lagi.'
            ]);
        }

        return $this->_json(200, [
            'status'  => true,
            'message' => 'Data mahasiswa berhasil diperbarui.',
            'data'    => $this->_format($this->Mahasiswa_model->get_by_id($id))
        ]);
    }

    /** Kirim respons JSON dengan kode HTTP tertentu. */
    private function _json($code, $payload)
    {
        return $this->output
            ->set_status_header($code)
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }

    /** Ambil nilai POST sebagai string yang sudah di-trim (array/null -> ''). */
    private function _post_string($key)
    {
        $value = $this->input->post($key);
        return is_string($value) ? trim($value) : '';
    }

    private function _format($row)
    {
        return [
            'id'    => (int) $row->id,
            'nim'   => $row->nim,
            'nama'  => $row->nama,
            'email' => $row->email
        ];
    }
}
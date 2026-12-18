<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    protected $table = 'mahasiswa';

    /** Semua mahasiswa (untuk tabel daftar di halaman index). */
    public function get_all()
    {
        return $this->db->order_by('id', 'ASC')->get($this->table)->result();
    }

    /** Satu mahasiswa berdasarkan ID. Mengembalikan object, atau NULL bila tidak ada. */
    public function get_by_id($id)
    {
        return $this->db
            ->select('id, nim, nama, email')
            ->where('id', $id)
            ->get($this->table)
            ->row();
    }

    /**
     * Perbarui data mahasiswa berdasarkan ID.
     * WHERE id = ... memastikan hanya satu baris yang berubah.
     * Mengembalikan TRUE bila query berhasil, FALSE bila gagal.
     */
    public function update_data($id, $data)
    {
        // db_debug dimatikan sementara agar error database tidak dicetak sebagai
        // halaman HTML (merusak JSON); kegagalan cukup dikembalikan sebagai FALSE.
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;

        $ok = $this->db->where('id', $id)->update($this->table, $data);

        $this->db->db_debug = $debug;
        return (bool) $ok;
    }

    // ---------------------------------------------------------------
    //  Method yang dipakai Dashboard.php
    // ---------------------------------------------------------------

    public function count_all()
    {
        return (int) $this->db->count_all($this->table);
    }

    public function count_prodi()
    {
        $row = $this->db->select('COUNT(DISTINCT prodi) AS n', FALSE)->get($this->table)->row();
        return $row ? (int) $row->n : 0;
    }

    public function count_kelas()
    {
        $row = $this->db->select('COUNT(DISTINCT kelas) AS n', FALSE)->get($this->table)->row();
        return $row ? (int) $row->n : 0;
    }

    public function count_by_status($status)
    {
        return (int) $this->db->where('status', $status)->count_all_results($this->table);
    }

    public function get_latest($limit = 5)
    {
        return $this->db->order_by('id', 'DESC')->limit((int) $limit)->get($this->table)->result();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /** Daftar prodi: gabungan prodi bawaan dan yang sudah ada di database. */
    public function prodi_options()
    {
        $options = array('Informatika', 'Sistem Informasi', 'Teknik Industri', 'Teknik Komputer', 'Teknik Elektro');
        foreach ($this->db->distinct()->select('prodi')->where('prodi !=', '')->get($this->table)->result() as $r)
        {
            if ( ! in_array($r->prodi, $options, TRUE)) { $options[] = $r->prodi; }
        }
        return $options;
    }
}
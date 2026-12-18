<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil_model extends CI_Model
{
    protected $table = 'profil';

    public function get_by_user($user_id)
    {
        return $this->db->get_where($this->table, array('user_id' => $user_id))->row();
    }

    /** Simpan data: buat baru jika belum ada, perbarui jika sudah ada. */
    public function save($user_id, $data)
    {
        if ($this->get_by_user($user_id))
        {
            $data['updated_at'] = date('Y-m-d H:i:s');
            return $this->db->where('user_id', $user_id)->update($this->table, $data);
        }

        $data['user_id']    = $user_id;
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }
}
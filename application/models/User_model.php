<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    protected $table = 'users';

    public function create($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function get_by_email($email)
    {
        return $this->db->get_where($this->table, array('email' => $email))->row();
    }

    public function get_by_token($token)
    {
        return $this->db->get_where($this->table, array('reset_token' => $token))->row();
    }

    public function set_reset_token($id, $token, $expires_at)
    {
        return $this->db->where('id', $id)->update($this->table, array(
            'reset_token'      => $token,
            'reset_expires_at' => $expires_at,
        ));
    }

    public function update_password($id, $hash)
    {
        return $this->db->where('id', $id)->update($this->table, array(
            'password'         => $hash,
            'reset_token'      => NULL,
            'reset_expires_at' => NULL,
        ));
    }
}
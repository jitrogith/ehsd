<?php
class User_model extends CI_Model {

  public function get_balai_by_user($user_id) {
    return $this->db->get_where('balai_provinsi', ['id_user' => $user_id])->result();
  }
  
  public function get_by_email($email) {
    return $this->db->get_where('hsd_user', ['email' => $email])->row();
  }

  public function insert($data) {
    return $this->db->insert('hsd_user', $data);
  }
  
    public function get_user_by_username($username) {
        return $this->db->get_where('hsd_user', ['username' => $username])->row();
    }
    
    public function get_user_by_id($id_user) {
        return $this->db->get_where('hsd_user', ['id' => $id_user])->row();
    }

    public function update_password($id_user, $new_password) {
        $this->db->where('id', $id_user);
        return $this->db->update('hsd_user', ['password' => $new_password]);
    }
    
    
    /////============= User.php ====================
    
    public function get_all_users() {
        return $this->db->get('hsd_user')->result();
    }

    public function get_user($id) {
        return $this->db->get_where('hsd_user', ['id' => $id])->row();
    }

    public function insert_user($data) {
        return $this->db->insert('hsd_user', $data);
    }

    public function update_user($id, $data) {
        return $this->db->where('id', $id)->update('hsd_user', $data);
    }

    public function delete_user($id) {
        return $this->db->delete('hsd_user', ['id' => $id]);
    }
    
    public function get_balai_with_id_user() {
        $this->db->select('DISTINCT(id_user), balai');
        $this->db->where('balai !=', '');
        return $this->db->get('hsd_user')->result();
    }
    
    

}

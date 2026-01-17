<?php
class M_login extends CI_Model{

public function cek_login($email,$pass){

    return $this->db->get_where('login',['email' => $email , 'password ' => $pass])->row();
}
public function insert_user($data){
    return $this->db->insert('login',$data);
}
}
?>
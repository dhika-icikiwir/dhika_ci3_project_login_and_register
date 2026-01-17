<?php
class Register extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_login', 'model');
        $this->tabel = 'login';
    }

    public function index(){
        $this->load->view('register');
    }

    public function insert(){
        $data = [
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'password' => $this->input->post('password')
        ];

            if($this->model->insert_user($data)){
                redirect('login');
            }else{
                redirect('register');
            }
    }
}
?>
<?php
class Login extends CI_Controller{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('M_login' , 'model');
        $this->table = 'login';
    }

    public function index(){

        $this->load->view('login');
    }

    public function process(){
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $cek = $this->model->cek_login($email,$password);

        if($cek){
            $data_session = [
            //  'key' => 'value',
                'email' => $cek->email,
                'nama' => $cek->nama,
                'status' => 'login'
            ];  
            $this->session->set_userdata($data_session);
            redirect('dashboard');
        }else{
            redirect('login');
        }

    }


}
?>
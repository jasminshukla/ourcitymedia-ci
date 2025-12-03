<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

// 	public function __construct()
//     {
//         parent::__construct();

//         $this->isLoggedIn();
//     }

    // public function isLoggedIn(){
    //     $is_logged_in = $this->session->userdata('logged_in');
    //     if(isset($is_logged_in) || $is_logged_in==TRUE)
    //     {
    //         redirect(base_url('dashboard'));
    //         exit;
    //     }
    // }
	public function index()
	{
		$this->load->view('login');
	}
	public function login()
	{
		if($this->input->post("email")){
			$email = $this->input->post("email");
			$pass = $this->input->post("pass");
			$this->load->model('login_model');
			$return = $this->login_model->login( $email , md5($pass));
			if($return[0] == 0){
				$this->session->set_userdata(array('email' => $email,'usertype' => $return[3],'logged_in'=>TRUE,'id'=>$return[2]) );
			}
			echo json_encode($return);
		}else{
			redirect(base_url());
		}
	}
	
		public function change_pass()
	{
	     $data['title'] = 'Change Password';
	    $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar');
      	$this->load->view('change_password');
        $this->load->view('includes/footer');
	
	}
	
		public function change_pass_check()
	{
		if($this->input->post("currentpass")){
		    
		    		            $this->form_validation->set_rules('pass', 'Password', 'required');

		            $this->form_validation->set_rules('cpass', 'cPassword', 'required|matches[pass]');

			$currentpass = $this->input->post("currentpass");
			$pass = $this->input->post("pass");
				$cpass = $this->input->post("cpass");
				
				if($pass == $cpass ){ 
				    
        			$this->load->model('login_model');
        			$return = $this->login_model->pass_change($currentpass,$pass,$cpass);
        		
        			    
        			     echo json_encode($return);
				            
        			
				}
				else{
				    
				    echo json_encode("Password and Confirm Password is not match");
				}
		
			
		}else{
// 			redirect(base_url());
		}
		
	}
	
	
	
}

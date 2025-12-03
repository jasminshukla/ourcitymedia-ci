<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_auth extends CI_Controller {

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
		$this->load->view('vendor_login');
	}
	public function login()
	{
		if($this->input->post("email")){
			$email = $this->input->post("email");
			$pass = $this->input->post("pass");
			$this->load->model('login_model');
			$return = $this->login_model->vendor_login( $email , md5($pass));
			if($return[0] == 0){
				$this->session->set_userdata(array('email' => $email,'usertype' => $return[3],'logged_in'=>TRUE,'id'=>$return[2]) );
			}
			echo json_encode($return);
		}else{
			redirect(base_url('vendor-login'));
		}
	}
	
		public function change_pass()
	{
	     $data['title'] = 'Change Password';
	    $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar');
      	$this->load->view('vendor_change_password');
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
				    
        			$return = $this->login_model->vendor_pass_change($currentpass,$pass,$cpass);
        		
        			    
        			     echo json_encode($return);
				            
        			
				}
				else{
				    
				    echo json_encode("Password and Confirm Password does not match");
				}
		
			
		}else{
// 			redirect(base_url());
		}
	}
	
	
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Author_auth extends CI_Controller {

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
		$this->load->view('author_login');
	}
	public function login()
	{
		if($this->input->post("email")){
			$email = $this->input->post("email");
			$pass = $this->input->post("pass");
			$this->load->model('login_model');
			$return = $this->login_model->author_login( $email , md5($pass));
			if($return[0] == 0){
				$this->session->set_userdata(array('email' => $email,'usertype' => $return[3],'logged_in'=>TRUE,'id'=>$return[2]) );
			}
			echo json_encode($return);
		}else{
			redirect(base_url('author-login'));
		}
	}
	
		public function change_pass()
	{
	     $data['title'] = 'Change Password';
	    $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar');
      	$this->load->view('author_change_password');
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
				    
        			$return = $this->login_model->author_pass_change($currentpass,$pass,$cpass);
        		
        			    
        			     echo json_encode($return);
				            
        			
				}
				else{
				    
				    echo json_encode("Password and Confirm Password does not match");
				}
		
			
		}else{
// 			redirect(base_url());
		}
	}
	public function deleteAuthor()
	{
		if(isset($_POST['author_id']) && $_POST['author_id'] !== '')
		{
			$authorData = $this->model->getRowData('author',['id'=>$_POST['author_id']]);
            $array = array(
                'author_id' =>$_POST['author_id'],
                'name' =>$authorData['name'],
                'email' =>$authorData['email'],
                'reason' =>$_POST['reason'],
            );
            if($this->model->add('author_delete_reason',$array)){
				$this->model->deleteData('author',['id'=>$_POST['author_id']]);
				$this->session->unset_userdata(array('user_logged_in','user_mobile','user_id'));
                $this->model->deleteData('article',['author_id'=>$_POST['author_id']]);
                $this->model->deleteData('news',['author_id'=>$_POST['author_id']]);
			}
		}
		else
		{
			echo json_encode(['return'=>false,'msg'=>'author_id is required']);
		}
		
	}

	
}

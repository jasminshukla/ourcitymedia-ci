<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff extends CI_Controller {

	public function __construct()
    {
        parent::__construct();

        $this->isAdminLoggedIn();
    }

    public function isAdminLoggedIn(){
        $is_logged_in = $this->session->userdata('logged_in');
        if(!isset($is_logged_in) || $is_logged_in!==TRUE && $this->session->userdata('usertype') != 'admin')
        {
            redirect(base_url());
            exit;
        }
    }

	public function header_and_footer($page, $data)
    {
        $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar',$data);
        $this->load->view($page);
        $this->load->view('includes/footer');
    }
	public function index()
    {
        $data['title'] = 'CRM | Staff';
		$data['staff'] = $this->model->getResultData('staff',[]);
        $page = 'staff/index';
        $this->header_and_footer($page, $data);
    }
	public function addStaff()
    {
        if($_POST['fullname'])
		{
		    
	
		    
			$array = array(
				'fullname' => ucfirst($_POST['fullname']),
				'emailid' => ucfirst($_POST['emailid']),
				'password' =>md5($_POST['password']),
				'mobile' =>  $_POST['mobile'],
				'country' => $_POST['country'],
				'state' => $_POST['state'],
				'city' => $_POST['city'],
			);
			if($this->model->add('staff',$array))
			{
				$this->viewStaff();
			}

			
		}
    }
	public function viewStaff()
    {
		$data['list'] = $this->model->getResultData('staff',[]);
		$this->load->view('staff/tb',$data);
    }
	public function editStaff()
    {
		$data['data'] = $this->model->getRowData('staff',['id' => $_POST['id']]);
		$this->load->view('staff/edit',$data);
    }
	public function updateStaff()
    {
        if($_POST['fullname'])
		{
			$array = array(
					'fullname' => ucfirst($_POST['fullname']),
				'emailid' => ucfirst($_POST['emailid']),
				'password' =>md5($_POST['password']),
				'mobile' =>  $_POST['mobile'],
				'country' => $_POST['country'],
				'state' => $_POST['state'],
				'city' => $_POST['city'],
			);
			if($this->model->edit('staff',$array,['id' => $_POST['id']]))
			{
				$this->viewStaff();
			}
			
		}
    }
    	public function suspend()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('staff',['is_suspended' => '1'],['id' => $_POST['id']]))
			{
				$this->viewStaff();
			}
			
		}
    }
    
    public function unsuspend()
    {
        if($_POST['id'])
		{
			if($this->model->edit('staff',['is_suspended' => '0'],['id' => $_POST['id']]))
			{
				$this->viewStaff();
			}
			
		}
    }
    
    	public function detail()
    {
        $id=$this->uri->segment(2);
        $data['title'] = 'Staff Detail';
		$data['data'] = $this->model->getRowData('staff',['id' => $id]);
		
        $page = 'staff/detail';
        
        $this->header_and_footer($page, $data);
    }
    
	public function deleteStaff()
    {
        if($_POST['id'])
		{
			if($this->model->delete('users',['id' => $_POST['id']]))
			{
				$this->viewStaff();
			}
			
		}
    }
    
    public function validate(){
       $mobile=$_POST['mobile'];
       

            $mobile_available = $this->model->check_validate('staff',['mobile' => $mobile]);

            if(empty($mobile_available)){
                
                echo true;
            }
            else{
                echo false;
            }
    }
     public function validate_email(){
       $email=$_POST['email'];
       

            $email_available = $this->model->check_validate('staff',['emailid' => $email]);

            if(empty($email_available)){
                
                echo true;
            }
            else{
                echo false;
            }
    }
    
}

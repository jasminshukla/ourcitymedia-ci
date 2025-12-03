<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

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
        $data['title'] = 'Ourcity | User';
		$data['user'] = $this->model->getResultData('user',[]);
		$data['countries'] = $this->model->getResultData('countries',[]);
        $page = 'user/index';
        $this->header_and_footer($page, $data);
    }
	public function adduser()
    {
        if(isset($_POST['fullname']))
		{   
			$array = array(
				'fullname' => ucfirst($_POST['fullname']),
				'emailid' => $_POST['emailid'],
				'password' =>md5($_POST['password']),
				'mobile' =>  $_POST['mobile'],
				'address' =>  $_POST['address'],
				'country' => $_POST['country'],
				'state' => $_POST['state'],
				'city' => $_POST['city'],
				'pincode' =>  $_POST['pincode'],
			);
			
			if($this->user_model->addUser($array))
			{
				$this->viewuser();
			}
			
		}
    }
	public function viewuser()
    {
		$data['list'] = $this->model->getResultData('user',['fullname!='=>'']);
		$this->load->view('user/tb',$data);
    }
	public function edituser()
    {
		$data['data'] = $this->model->getRowData('user',['id' => $_POST['id']]);
		$data['countries'] = $this->model->getResultData('countries',[]);
		$data['states'] = $this->model->getResultData('states',['country_id'=>$data['data']['country']]);
		$data['cities'] = $this->model->getResultData('cities',['state_id'=>$data['data']['state']]);
		$this->load->view('user/edit',$data);
    }
	public function updateuser()
    {
        if($_POST['fullname'])
		{
		    
			$array = array(
				'fullname' => ucfirst($_POST['fullname']),
				'emailid' => $_POST['emailid'],
				'password' =>md5($_POST['password']),
				'mobile' =>  $_POST['mobile'],
				'address' =>  $_POST['address'],
				'country' => $_POST['country'],
				'state' => $_POST['state'],
				'city' => $_POST['city'],
				'pincode' =>  $_POST['pincode'],
			);

	        if($this->user_model->updateUser($array,$_POST['e_id']))
			{
				$this->viewuser();
			}
			
		}
    }
    	public function suspend()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('user',['is_suspended' => '1'],['id' => $_POST['id']]))
			{
				$this->viewuser();
			}
			
		}
    }
    
    public function unsuspend()
    {
        if($_POST['id'])
		{
			if($this->model->edit('user',['is_suspended' => '0'],['id' => $_POST['id']]))
			{
				$this->viewuser();
			}
			
		}
    }
    
    	public function detail()
    {
        $id=$this->uri->segment(2);
        $data['title'] = 'user Detail';
		$data['data'] = $this->user_model->getUserRowData($id);
		
        $page = 'user/detail';
        
        $this->header_and_footer($page, $data);
    }
    
	public function deleteuser()
    {
        if($_POST['id'])
		{
			if($this->model->delete('user',['id' => $_POST['id']]))
			{
				$this->viewuser();
			}
			
		}
    }

	//Account delete info
	public function account_delete_reason()
    {
        $data['title'] = 'Ourcity | User Account Delete Reason';
        $page = 'user_account/index';
        $this->header_and_footer($page, $data);
    }
	public function viewUserAccount()
    {
		$data['list'] = $this->model->getResultData('user_delete_reason',[]);
		$this->load->view('user_account/tb',$data);
    }
}

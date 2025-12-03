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
        $data['title'] = ' Staff';
		$data['staff'] = $this->model->getResultData('staff',[]);
		$data['countries'] = $this->model->getResultData('countries',[]);
        $page = 'staff/index';
        $this->header_and_footer($page, $data);
    }
	public function addStaff()
    {
        if(isset($_POST['fullname']))
		{
			$countEmail = $this->model->countData('staff',['emailid'=>$_POST['emailid']]);
			if($countEmail > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Email already exist']);
			}
			else
			{
				$array = array(
					'fullname' => ucfirst($_POST['fullname']),
					'emailid' => $_POST['emailid'],
					'password' =>md5($_POST['password']),
					'mobile' =>  $_POST['mobile'],
					'country' => $_POST['country'],
					'state' => $_POST['state'],
					'city' => $_POST['city'],
				);
				if($this->model->add('staff',$array))
				{
					echo json_encode(['return'=>true,'msg'=>'Added Successfully']);
				}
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
        $response=array();
		$data['data'] = $this->model->getRowData('staff',['id' => $_POST['id']]);
		$data['countries'] = $this->model->getResultData('countries',[]);
		$data['states'] = $this->model->getResultData('states',['country_id'=>$data['data']['country']]);
		$data['cities'] = $this->model->getResultData('cities',['state_id'=>$data['data']['state']]);
		$this->load->view('staff/edit',$data);
    }
	public function updateStaff()
    {
        if(isset($_POST['fullname']))
		{
			$countEmail = $this->model->countData('staff',['emailid'=>$_POST['emailid'],'id!='=>$_POST['id']]);
			if($countEmail > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Email already exist']);
			}
			else
			{
				$array = array(
					'fullname' => ucfirst($_POST['fullname']),
					'emailid' => $_POST['emailid'],
					'mobile' =>  $_POST['mobile'],
					'country' => $_POST['country'],
					'state' => $_POST['state'],
					'city' => $_POST['city'],
				);
				if($this->model->edit('staff',$array,['id' => $_POST['id']]))
				{
					echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
				}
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
		$data['data'] = $this->staff_model->getStaffRowData($id);
		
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
	public function changePassword()
    {
        if($_POST['id'])
		{
			if($this->model->edit('staff',['password'=>md5($_POST['password'])],['id' => $_POST['id']]))
			{
				$this->viewStaff();
			}
			
		}
    }
}

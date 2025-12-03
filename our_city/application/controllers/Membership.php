<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Membership extends CI_Controller {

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
        $data['title'] = 'CRM | Membership';
		$data['Membership'] = $this->model->getResultData('membership',[]);
        $page = 'membership/index';
        $this->header_and_footer($page, $data);
    }
	public function addMembership()
    {
        
        if($_POST['package_name'])
		{
			$array = array(
				'package_name' => ucfirst($_POST['package_name']),
				'package_price' => $_POST['package_price'],
				'duration' =>$_POST['duration'],
				'package_description' =>  $_POST['package_description'],
			);
			if($this->model->add('membership',$array))
			{
				$this->viewMembership();
			}
			
		}
    }
	public function viewMembership()
    {
		$data['list'] = $this->model->getResultData('membership',[]);
		$this->load->view('membership/tb',$data);
    }
	public function editMembership()
    {
		$data['data'] = $this->model->getRowData('membership',['id' => $_POST['id']]);
		$this->load->view('membership/edit',$data);
		
    }
	public function updateMembership()
    {
        if($_POST['package_name'])
		{
			$array = array(
						'package_name' => ucfirst($_POST['package_name']),
				'package_price' => $_POST['package_price'],
				'duration' =>$_POST['duration'],
				'package_description' =>  $_POST['package_description'],
			);
			if($this->model->edit('membership',$array,['id' => $_POST['id']]))
			{
				$this->viewMembership();
			}
			
		}
    }
    	public function suspend()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('membership',['is_disable' => '1'],['id' => $_POST['id']]))
			{
				$this->viewMembership();
			}
			
		}
    }
    
    public function unsuspend()
    {
        if($_POST['id'])
		{
			if($this->model->edit('membership',['is_disable' => '0'],['id' => $_POST['id']]))
			{
				$this->viewMembership();
			}
			
		}
    }
    
    	public function detail()
    {
        $id=$this->uri->segment(2);
        $data['title'] = 'Membership Detail';
		$data['data'] = $this->model->getRowData('membership',['id' => $id]);
		
        $page = 'membership/detail';
        
        $this->header_and_footer($page, $data);
    }
    
	public function deleteMembership()
    {
        if($_POST['id'])
		{
			if($this->model->delete('Membership',['id' => $_POST['id']]))
			{
				$this->viewMembership();
			}
			
		}
    }
}

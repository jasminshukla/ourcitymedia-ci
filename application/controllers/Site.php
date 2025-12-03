<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Site extends CI_Controller {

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
       
        $data['title'] = 'Terms and Condition';
        	$data['site'] = $this->model->getResultData('terms',[]);
        $page = 'site/index';
        $this->header_and_footer($page, $data);
    }

	public function viewSite()
    {
        	$data['list'] = $this->model->getResultData('terms',[]);
		$this->load->view('site/tb',$data);
    }
	public function editSite()
    {
		$response=array();
        $data = $this->model->getRowData('terms',['id' => $_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'terms' => $data['terms'],
		);
		echo json_encode($response);
    }
	public function updateSite()
    {
    
        if($_POST['condition'])
		{
			$array = array(
				'terms' => $_POST['condition'],
			);
				if($this->model->edit('terms',$array,['id' => $_POST['id']]))
			{
				$this->viewSite();
			}
			
		}
    }
    
    // privacy
    
    public function privacyindex()
    {
        $data['title'] = 'Privacy and Conditions';
        $data['site'] = $this->model->getResultData('privacy',[]);
        $page = 'privacy/index';
        $this->header_and_footer($page, $data);
    }

	public function viewPrivacy()
    {
        	$data['list'] = $this->model->getResultData('privacy',[]);
		$this->load->view('privacy/tb',$data);
    }
	public function editPrivacy()
    {
		$response=array();
        $data = $this->model->getRowData('privacy',['id' => $_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'privacy' => $data['privacy'],
		);
		echo json_encode($response);
    }
	public function updatePrivacy()
    {
    
        if($_POST['privacy'])
		{
			$array = array(
				'privacy' => $_POST['privacy'],
			);
				if($this->model->edit('privacy',$array,['id' => $_POST['id']]))
			{
				$this->viewPrivacy();
			}
			
		}
    }
    
    // contactus
     public function contactindex()
    {
       
        $data['title'] = 'Contact Us';
        	$data['contact'] = $this->model->getResultData('contact',[]);
        $page = 'contact/index';
        $this->header_and_footer($page, $data);
    }

	public function viewcontact()
    {
        	$data['list'] = $this->model->getResultData('contact',[]);
		$this->load->view('contact/tb',$data);
    }
    public function hideTerms()
    {
      
        if(isset($_POST['id']))
		{
			if($this->model->edit('terms',['is_hidden' => '1'],['id' => $_POST['id']]))
			{
				$this->viewSite();
			}			
		}
    }
    
    public function unhideTerms()
    {
        if(isset($_POST['id']))
		{
			if($this->model->edit('terms',['is_hidden' => '0'],['id' => $_POST['id']]))
			{
				$this->viewSite();
			}			
		}
    }
    public function hidePrivacy()
    {
      
        if(isset($_POST['id']))
		{
			if($this->model->edit('privacy',['is_hidden' => '1'],['id' => $_POST['id']]))
			{
				$this->viewPrivacy();
			}			
		}
    }
    
    public function unhidePrivacy()
    {
        if(isset($_POST['id']))
		{
			if($this->model->edit('privacy',['is_hidden' => '0'],['id' => $_POST['id']]))
			{
				$this->viewPrivacy();
			}			
		}
    }
    public function hideContact()
    {
      
        if(isset($_POST['id']))
		{
			if($this->model->edit('contact',['is_hidden' => '1'],['id' => $_POST['id']]))
			{
				$this->viewContact();
			}			
		}
    }
    
    public function unhideContact()
    {
        if(isset($_POST['id']))
		{
			if($this->model->edit('contact',['is_hidden' => '0'],['id' => $_POST['id']]))
			{
				$this->viewContact();
			}			
		}
    }
}

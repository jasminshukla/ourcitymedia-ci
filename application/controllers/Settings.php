<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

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
        $data['title'] = 'Settings';
		$data['data'] = $this->model->getRowData('settings',[]);
        $page = 'settings/index';
        $this->header_and_footer($page, $data);
    }
	public function updateSettings()
    {
        if(isset($_POST))
		{
			$array = array(
				'phone1' => $_POST['phone1'],
				'phone2' => $_POST['phone2'],
				'email1' => $_POST['email1'],
				'email2' => $_POST['email2'],
				'title' => $_POST['title'],
				'keyword' => $_POST['keyword'],
				'address' => $_POST['address'],
			);
			$this->settings_model->updateSettings($array);
		}
    }
	public function deleteNewsCategory()
    {
        if($_POST['id'])
		{
			if($this->master_model->deleteNewsCategory($_POST['id']))
			{
				$this->viewNewsCategory();
			}			
		}
    }

   
	}

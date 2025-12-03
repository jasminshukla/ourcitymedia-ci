<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inquiry extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function header_and_footer($page, $data)
    {
        $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar',$data);
        $this->load->view($page);
        $this->load->view('includes/footer');
    }
	public function index()
    {
        $data['title'] = 'Inquiry';
		$data['notifications'] = $this->model->getResultData('notifications',[],'3,0');
		$data['projects'] = $this->model->getResultData('projects',['is_disabled'=>'0']);
        $page = 'inquiry/index';
        $this->header_and_footer($page, $data);
    }
	public function addInquiry()
    {
        if($_POST['name'])
		{
		    
		    $mob = "+".$_POST['ccode']." ".$_POST['contact'];
		    
			$array = array(
				'name' => ucfirst($_POST['name']),
				'project_id' => $_POST['project_id'],
				'residential_address' => $_POST['residential_address'],
				'pincode' => $_POST['pincode'],
				'work_address' => $_POST['work_address'],
				'contact' => $mob,
				'email' => $_POST['email'],
				'employment' => $_POST['employment'],
				'designation' => $_POST['designation'],
				'department' => $_POST['department'],
				'property_type' => $_POST['property_type'],
				'requirement' => $_POST['requirement'],
				'space_requirement' => $_POST['space_requirement'],
				'budget' => $_POST['budget'],
				'utility_purpose' => $_POST['utility_purpose'],
				'wish_home_loan' => $_POST['wish_home_loan'],
				'source_of_loan' => $_POST['source_of_loan'],
				'reference' => $_POST['reference'],
				'broker_detail' => $_POST['broker_detail'],
				'date' => $_POST['date'],
			);
			if($this->model->add('inquiry',$array))
			{
				$this->viewInquiry();
			}
			
		}
    }
	public function viewInquiry()
    {
		$where = [];
		if($this->session->userdata('usertype') == 'staff'){
			$userDetail = $this->model->getRowData('users',['id'=>$this->session->userdata('id')]);
			$where = ['t1.project_id' => $userDetail['project_id']];
		}
		$data['list'] = $this->inquiry_model->getInquiryResultData($where);
		$data['flag'] = '';
		$data['from_date'] = '';
		$data['to_date'] = '';
		$data['type'] = '';
		$this->load->view('inquiry/tb',$data);
    }
	public function editInquiry()
    {
		$data['data'] = $this->model->getRowData('inquiry',['id' => $_POST['id']]);
		$data['projects'] = $this->model->getResultData('projects',['is_disabled'=>'0']);
		$this->load->view('inquiry/edit',$data);
    }
	public function updateInquiry()
    {
        if($_POST['name'])
		{
		     $mob = "+".$_POST['ccode']." ".$_POST['contact'];
			$array = array(
				'name' => ucfirst($_POST['name']),
				'project_id' => $_POST['project_id'],
				'residential_address' => $_POST['residential_address'],
				'pincode' => $_POST['pincode'],
				'work_address' => $_POST['work_address'],
				'contact' =>  $mob,
				'email' => $_POST['email'],
				'employment' => $_POST['employment'],
				'designation' => $_POST['designation'],
				'department' => $_POST['department'],
				'property_type' => $_POST['property_type'],
				'requirement' => $_POST['requirement'],
				'space_requirement' => $_POST['space_requirement'],
				'budget' => $_POST['budget'],
				'utility_purpose' => $_POST['utility_purpose'],
				'wish_home_loan' => $_POST['wish_home_loan'],
				'source_of_loan' => $_POST['source_of_loan'],
				'reference' => $_POST['reference'],
				'broker_detail' => $_POST['broker_detail'],
				'date' => $_POST['date'],
			);
			if($this->model->edit('inquiry',$array,['id' => $_POST['id']]))
			{
				$this->viewInquiry();
			}
			
		}
    }
	public function deleteInquiry()
    {
        if($_POST['id'])
		{
			if($this->model->delete('inquiry',['id' => $_POST['id']]))
			{
				$this->viewInquiry();
			}
		}
    }
	public function detail()
    {
        $data['title'] = 'Inquiry Detail';
		$data['data'] = $this->inquiry_model->getInquiryRowData($this->uri->segment(2));
        $page = 'inquiry/detail';
        $this->header_and_footer($page, $data);
    }
}

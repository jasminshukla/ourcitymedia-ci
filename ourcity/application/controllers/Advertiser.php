<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Advertiser extends CI_Controller {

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
        $data['title'] = 'Advertiser';
		$data['countries'] = $this->model->getResultData('countries',[]);
        $page = 'advertiser/index';
        $this->header_and_footer($page, $data);
    }
	public function addAdvertiser()
    {
        if($_POST['name'])
		{
		    
			$array = array(
				'name' => $_POST['name'],
				'email' => $_POST['email'],
				'mobile' => $_POST['mobile'],
				'address' => $_POST['address'],
				'pincode' => $_POST['pincode'],
				'city' => $_POST['city'],
				'state' => $_POST['state'],
				'country' => $_POST['country'],
				'company_name' => $_POST['company_name'],
				'gst_no' => $_POST['gst_no'],
			);
			if($this->model->add('advertiser',$array))
			{
				$this->viewAdvertiser();
			}
			
		}
    }
	public function viewAdvertiser()
    {
		$data['list'] = $this->model->getResultData('advertiser',[]);
		$this->load->view('advertiser/tb',$data);
    }
	public function editAdvertiser()
    {
		$data['data'] = $this->model->getRowData('advertiser',['id' => $_POST['id']]);
		$data['countries'] = $this->model->getResultData('countries',[]);
		$data['states'] = $this->model->getResultData('states',['country_id'=>$data['data']['country']]);
		$data['cities'] = $this->model->getResultData('cities',['state_id'=>$data['data']['state']]);
		$this->load->view('advertiser/edit',$data);
    }
	public function updateAdvertiser()
    {
        if($_POST['name'])
		{
			 $array = array(
				'name' => $_POST['name'],
				'email' => $_POST['email'],
				'mobile' => $_POST['mobile'],
				'address' => $_POST['address'],
				'pincode' => $_POST['pincode'],
				'city' => $_POST['city'],
				'state' => $_POST['state'],
				'country' => $_POST['country'],
				'company_name' => $_POST['company_name'],
				'gst_no' => $_POST['gst_no'],
			);
			if($this->model->edit('advertiser',$array,['id' => $_POST['id']]))
			{
				$this->viewAdvertiser();
			}
			
		}
    }
	public function deleteAdvertiser()
    {
        if($_POST['id'])
		{
			if($this->model->deleteData('advertiser',['id' => $_POST['id']]))
			{
				$this->viewAdvertiser();
			}
		}
    }
	public function AdvertiserDetail()
    {
        $data['title'] = 'Advertiser Detail';
		$data['data'] = $this->advertiser_model->getAdvertiserRowData($this->uri->segment(2));
        $page = 'advertiser/detail';
        $this->header_and_footer($page, $data);
    }
           	public function suspendAdvertiser()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('advertiser',['is_suspended' => '1'],['id' => $_POST['id']]))
			{
				$this->viewAdvertiser();
			}
			
		}
    }
    
    public function unsuspendAdvertiser()
    {
        if($_POST['id'])
		{
			if($this->model->edit('advertiser',['is_suspended' => '0'],['id' => $_POST['id']]))
			{
				$this->viewAdvertiser();
			}
			
		}
    }
}

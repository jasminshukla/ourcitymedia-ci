<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Advertisement extends CI_Controller {

	public function header_and_footer($page, $data)
    {
        $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar',$data);
        $this->load->view($page);
        $this->load->view('includes/footer');
    }
	public function advertisement_slot()
    {
        $data['title'] = 'Advertisement Slot';
        $page = 'advertisement_slot/index';
        $this->header_and_footer($page, $data);
    }
	public function addAdvertisementSlot()
    {
        if($_POST['slot_name'])
		{
			$array = array(
				'slot_name' => $_POST['slot_name'],
				'slot_place' => $_POST['slot_place'],
				'no_of_slot' => $_POST['no_of_slot'],
				'banner_size' => $_POST['banner_size'],
			);
			if($this->model->add('advertisement_slot',$array))
			{
				$this->viewAdvertisementSlot();
			}
			
		}
    }
	public function viewAdvertisementSlot()
    {
		$data['list'] = $this->model->getResultData('advertisement_slot',[]);
		$this->load->view('advertisement_slot/tb',$data);
    }
	public function editAdvertisementSlot()
    {
		$data['data'] = $this->model->getRowData('advertisement_slot',['id' => $_POST['id']]);
// 		 	$response['id']=$_POST['id'];
// 		$response['slot_name']=$data['slot_name'];
// 		$response['slot_place']=$data['slot_place'];
// 		$response['no_of_slot']=$data['no_of_slot'];
// 	    $response['banner_size']=$data['banner_size'];
// 		echo json_encode($response);
		$this->load->view('advertisement_slot/edit',$data);
    }
	public function updateAdvertisementSlot()
    {
        if($_POST['slot_name'])
		{
			$array = array(
				'slot_name' => $_POST['slot_name'],
				'slot_place' => $_POST['slot_place'],
				'no_of_slot' => $_POST['no_of_slot'],
				'banner_size' => $_POST['banner_size'],
			);
			if($this->model->edit('advertisement_slot',$array,['id' => $_POST['id']]))
			{
				$this->viewAdvertisementSlot();
			}
		}
    }
	public function suspendadvertisement_slot()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('advertisement_slot',['is_hidden' => '1'],['id' => $_POST['id']]))
			{
				$this->viewAdvertisementSlot();
			}
			
		}
    }
    
    public function unsuspendadvertisement_slot()
    {
        if($_POST['id'])
		{
			if($this->model->edit('advertisement_slot',['is_hidden' => '0'],['id' => $_POST['id']]))
			{
				$this->viewAdvertisementSlot();
			}
			
		}
    }

	//Advertisement management
	public function advertisement()
    {
        $data['title'] = 'Advertisement';
        $data['slots'] = $this->model->getResultData('advertisement_slot',['is_hidden'=>0]);
        $data['advertisers'] = $this->model->getResultData('advertiser',[]);
        $page = 'advertisement/index';
        $this->header_and_footer($page, $data);
    }
	public function addAdvertisement()
    {
    
        if($_POST['slot_id'])
		{
	
			$array = array(
				'slot_id' => $_POST['slot_id'],
				'advertiser_id' => $_POST['advertiser_id'],
				'link' => $_POST['link'],
				'startdate' => $_POST['startdate'],
				'enddate' => $_POST['enddate'],
				'description' => $_POST['description'],
			);
			if($this->advertisement_model->addAdvertisement($array))
			{
				$this->viewAdvertisement();
			}
		}
    }
	public function viewAdvertisement()
    {
		$data['list'] = $this->advertisement_model->getAdvertisementResultData();
		$this->load->view('advertisement/tb',$data);
    }
	public function editAdvertisement()
    {
		$data['data'] = $this->advertisement_model->getAdvertisementRowData($_POST['id']);
        $data['slots'] = $this->model->getResultData('advertisement_slot',['is_hidden'=>0]);
        $data['advertisers'] = $this->model->getResultData('advertiser',[]);
//         	$response['id']=$_POST['id'];
// 		$response['slot_id']=$data['slot_id'];
// 		$response['advertiser_id']=$data['advertiser_id'];
// 		$response['banner']=$data['banner'];
// 	$response['startdate']=$data['startdate'];
// 		$response['enddate']=$data['enddate'];
// 			$response['description']=$data['description'];
// 		echo json_encode($response);
		$this->load->view('advertisement/edit',$data);
    }
	public function updateAdvertisement()
    {
        if($_POST['slot_id'])
		{
			$array = array(
				'slot_id' => $_POST['slot_id'],
				'advertiser_id' => $_POST['advertiser_id'],
				'link' => $_POST['link'],
				'startdate' => $_POST['startdate'],
				'enddate' => $_POST['enddate'],
				'description' => $_POST['description'],
			);
			if($this->advertisement_model->updateAdvertisement($array,$_POST['id']))
			{
				$this->viewAdvertisement();
			}
		}
    }
	public function deleteAdvertisement()
    {
        if($_POST['id'])
		{
			if($this->advertisement_model->deleteAdvertisement($_POST['id']))
			{
				$this->viewAdvertisement();
			}			
		}
    }
       	public function suspendAdvertisement()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('advertisement',['is_suspended' => '1'],['id' => $_POST['id']]))
			{
				$this->viewAdvertisement();
			}
			
		}
    }
    
    public function unsuspendAdvertisement()
    {
        if($_POST['id'])
		{
			if($this->model->edit('advertisement',['is_suspended' => '0'],['id' => $_POST['id']]))
			{
				$this->viewAdvertisement();
			}
			
		}
    }
}

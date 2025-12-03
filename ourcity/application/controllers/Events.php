<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Events extends CI_Controller {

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
        $data['title'] = 'Events';
		$data['cities'] = $this->model->getResultData('news_city',[]);
		$data['languages'] = $this->model->getResultData('news_language',[]);
		$data['categories'] = $this->model->getResultData('event_category',[]);
        $page = 'event/index';
        $this->header_and_footer($page, $data);
    }
	public function addEvent()
    {
		if($_POST['title'])
		{
			if(isset($_POST['amount'])){
				$amount = $_POST['amount'];
			}else{
				$amount = '';
			}
		    $cid = implode(',', $_POST['category_id']);
			$array = array(
				'category_id' => $cid,
				'city_id' => $_POST['city_id'],
				'language_id	' => $_POST['language_id'],
				'title	' => $_POST['title'],
				'description	' => $_POST['description'],
				'address' => $_POST['address'],
				'media_type	' => $_POST['media_type'],
				'is_paid	' => $_POST['is_paid'],
				'amount	' => $amount,
			);
			if($_POST['media_type'] == 'video')
			{
				$array['media_url'] = $_POST['media_url'];
				if($this->model->add('events',$array))
				{
					$this->pushNotification($_POST['title'],strip_tags($_POST['description']),'event',$this->db->insert_id());
					$this->viewEvent();
				}
			}
			else
			{
				if($this->event_model->addEvent($array))
				{
					$this->pushNotification($_POST['title'],strip_tags($_POST['description']),'event',$this->db->insert_id());
					$this->viewEvent();
				}
			}
			
		}
    }
	public function viewEvent()
    {
		$data['list'] = $this->event_model->getEvent();
		$this->load->view('event/tb',$data);
    }
	public function editEvent()
    {
		$response = array();
		$data = $this->event_model->getEventRowData($_POST['id']);
		$response['eid']=$_POST['id'];
		$response['description']=$data['description'];
		$response['address']=$data['address'];
		$response['category']=$data['cids'];
		$response['language']=$data['language_id'];
		$response['city']=$data['city_id'];
		$response['media']=base_url('assets/uploads/'.$data['media_url']);
		$response['media_type']=$data['media_type'];
		$response['title']=$data['title'];
		$response['is_paid']=$data['is_paid'];
		$response['amount']=$data['amount'];
		echo json_encode($response);
    }
	public function updateEvent()
    {
		if($_POST['e_title'])
		{
		    $cid = implode(',', $_POST['e_category_id']);
			if(isset($_POST['e_amount'])){
				$amount = $_POST['e_amount'];
			}else{
				$amount = '';
			}
			$array = array(
				'category_id' => $cid,
				'city_id' => $_POST['e_city_id'],
				'language_id	' => $_POST['e_language_id'],
				'title	' => $_POST['e_title'],
				'description	' => $_POST['description'],
				'address	' => $_POST['address'],
				'media_type	' => $_POST['e_media_type'],
				'is_paid	' => $_POST['e_is_paid'],
				'amount	' => $amount,
			);
			if($_POST['e_media_type'] == 'video')
			{
				$array['media_url'] = $_POST['e_media_url'];
				if($this->model->edit('events',$array,['id'=>$_POST['id']]))
				{
					$this->pushNotification($_POST['e_title'],strip_tags($_POST['description']),'event',$_POST['id']);
					$this->viewEvent();
				}
			}
			else
			{
				if($this->event_model->updateEvent($array,$_POST['id']))
				{
					$this->pushNotification($_POST['e_title'],strip_tags($_POST['description']),'event',$_POST['id']);
					$this->viewEvent();
				}
			}
			
		}
    }
	public function deleteEvent()
    {
        if($_POST['id'])
		{
			if($this->event_model->deleteEvent($_POST['id']))
			{
				$this->viewEvent();
			}
			
		}
    }
    
    public function suspendEvent()
    {
        if($_POST['id'])
		{
			if($this->model->edit('events',['is_hidden' => '1'],['id' => $_POST['id']]))
			{
				$this->viewEvent();
			}
		}
    }
    
    public function unsuspendEvent()
    {
        if($_POST['id'])
		{
			if($this->model->edit('events',['is_hidden' => '0'],['id' => $_POST['id']]))
			{
				$this->viewEvent();
			}
		}
    }
    public function eventOrganizer()
    {
        $data['title'] = 'Event Organizer';
        $page = 'event_organizer/index';
        $this->header_and_footer($page, $data);
    }
	public function addEventOrganizer()
    {
        if($_POST['name'])
		{
			$array = array(
				'name' => $_POST['name'],
				'detail' => $_POST['detail'],
				'company_name' => $_POST['company_name'],
				'company_address' => $_POST['company_address'],
				'mobile' => $_POST['mobile'],
				'email' => $_POST['email'],
				'gst' => $_POST['gst'],
			);
			if($this->model->add('event_organizer',$array))
			{
				$this->viewEventOrganizer();
			}
			
		}
    }
	public function viewEventOrganizer()
    {
		$data['list'] = $this->model->getResultData('event_organizer',[]);
		$this->load->view('event_organizer/tb',$data);
    }
	public function editEventOrganizer()
    {
		$data['data'] = $this->model->getRowData('event_organizer',['id' => $_POST['id']]);
		$this->load->view('event_organizer/edit',$data);
    }
	public function updateEventOrganizer()
    {
        if($_POST['name'])
		{
			 $array = array(
				'name' => $_POST['name'],
				'detail' => $_POST['detail'],
				'company_name' => $_POST['company_name'],
				'company_address' => $_POST['company_address'],
				'mobile' => $_POST['mobile'],
				'email' => $_POST['email'],
				'gst' => $_POST['gst'],
			);
			if($this->model->edit('event_organizer',$array,['id' => $_POST['id']]))
			{
				$this->viewEventOrganizer();
			}
			
		}
    }
	public function disableEventOrganizer()
    {
        if($_POST['id'])
		{
			if($this->model->edit('event_organizer',['is_disabled' => '1'],['id' => $_POST['id']]))
			{
				$this->viewEventOrganizer();
			}
		}
    }
	public function enableEventOrganizer()
    {
        if($_POST['id'])
		{
			if($this->model->edit('event_organizer',['is_disabled' => '0'],['id' => $_POST['id']]))
			{
				$this->viewEventOrganizer();
			}
		}
    }

	//Event Attendee
	public function eventAttendee()
    {
        $data['title'] = 'Event Attendee';
        $page = 'event_attendee/index';
        $this->header_and_footer($page, $data);
    }
	public function viewEventAttendee()
    {
		$data['list'] = $this->event_model->getEventAttendeeResultData();
		$this->load->view('event_attendee/tb',$data);
    }
	public function suspendEventAttendee()
    {
        if($_POST['id'])
		{
			if($this->model->edit('event_attendee',['is_suspended' => '1'],['id' => $_POST['id']]))
			{
				$this->viewEventAttendee();
			}
		}
    }
    
    public function unsuspendEventAttendee()
    {
        if($_POST['id'])
		{
			if($this->model->edit('event_attendee',['is_suspended' => '0'],['id' => $_POST['id']]))
			{
				$this->viewEventAttendee();
			}
		}
    }
	//Event Payment
	public function eventPayment()
    {
        $data['title'] = 'Event Payment';
        $page = 'event_payment/index';
        $this->header_and_footer($page, $data);
    }
	public function viewEventPayment()
    {
		$data['list'] = $this->event_model->getEventPaymentResultData();
		$this->load->view('event_payment/tb',$data);
    }
	

}


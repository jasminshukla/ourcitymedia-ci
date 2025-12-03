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
		     $cid = implode(',', $_POST['category_id']);
			$array = array(
				'category_id' => $cid,
				'city_id' => $_POST['city_id'],
				'language_id	' => $_POST['language_id'],
				'title	' => $_POST['title'],
				'description	' => $_POST['description'],
			);
			
			if($_POST['media_type'] == 'video')
			{
				$array['media_url'] = $_POST['media_url'];
				if($this->model->add('events',$array))
				{
					$this->viewEvent();
				}
			}
			else
			{
				if($this->event_model->addEvent($array))
				{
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
		$data['data'] = $this->event_model->getEventRowData($_POST['id']);
		$data['cities'] = $this->model->getResultData('news_city',[]);
		$data['languages'] = $this->model->getResultData('news_language',[]);
		$data['categories'] = $this->model->getResultData('event_category',[]);
		$this->load->view('event/edit',$data);
    }
	public function updateEvent()
    {
        if($_POST['title'])
		{
			$array = array(
				'category_id' => $_POST['category_id'],
				'city_id' => $_POST['city_id'],
				'language_id	' => $_POST['language_id'],
				'title	' => $_POST['title'],
				'description	' => $_POST['description'],
			);
			if($this->event_model->updateEvent($array,$_POST['id']))
			{
				$this->viewEvent();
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
	public function deleteEventOrganizer()
    {
        if($_POST['id'])
		{
			if($this->model->deleteData('event_organizer',['id' => $_POST['id']]))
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

}


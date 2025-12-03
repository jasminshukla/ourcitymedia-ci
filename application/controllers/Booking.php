<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends CI_Controller {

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
        $data['title'] = 'Booking';
		$data['staff'] = $this->model->getResultData('users',['usertype'=>'staff']);
		$data['projects'] = $this->model->getResultData('projects',['is_disabled' => '0']);
		$data['properties'] = $this->model->getResultData('property_type',[]);
		$data['units'] = $this->model->getResultData('unit_type',[]);
		$data['notifications'] = $this->model->getResultData('notifications',[],'3,0');
        $page = 'booking/index';
        $this->header_and_footer($page, $data);
    }
	public function addBooking()
    {
        if($_POST['user_id'])
		{
		    $mob1 = "+".$_POST['ccode1']." ".$_POST['customer_mobile1'];
		    $mob2 = "+".$_POST['ccode2']." ".$_POST['customer_mobile2'];
			$array = array(
				'user_id' => $_POST['user_id'],
				'project_id' => $_POST['project_id'],
				'property_type_id' => $_POST['property_type_id'],
				'unit_type_id' => $_POST['unit_type_id'],
				'unit_no' => $_POST['unit_no'],
				'inquiry_date' => $_POST['inquiry_date'],
				'booking_date' => $_POST['booking_date'],
				'email' => $_POST['email'],
				'surname' => ucfirst($_POST['surname']),
				'customer_name' => ucfirst($_POST['customer_name']),
				'customer_mobile1' =>$mob1,
				'customer_mobile2' => $mob2,
				'customer_email' => $_POST['customer_email'],
				'customer_dob' => $_POST['customer_dob'],
				'person_name' => ucfirst($_POST['person_name']),
				'person_mobile' => $_POST['person_mobile'],
				'person_dob' => $_POST['person_dob'],
				'anniversary_date' => $_POST['anniversary_date'],
				'remark' => $_POST['remark'],
				'referred_by' => $_POST['referred_by'],
			);
			if($this->model->add('bookings',$array))
			{
				$this->viewBooking();
			}
			
		}
    }
	public function viewBooking()
    {
		$where = [];
		if($this->session->userdata('usertype') == 'staff'){
			$userDetail = $this->model->getRowData('users',['id'=>$this->session->userdata('id')]);
			$where = ['t1.project_id' => $userDetail['project_id']];
		}
		$data['list'] = $this->booking_model->getBookingsData($where);
		$data['flag'] = '';
		$data['from_date'] = '';
		$data['to_date'] = '';
		$data['type'] = '';
		$this->load->view('booking/tb',$data);
    }
	public function editBooking()
    {
		$data['data'] = $this->model->getRowData('bookings',['id' => $_POST['id']]);
		$data['staff'] = $this->model->getResultData('users',['usertype'=>'staff']);
		$data['projects'] = $this->model->getResultData('projects',['is_disabled' => '0']);
		$data['properties'] = $this->model->getResultData('property_type',[]);
		$data['units'] = $this->model->getResultData('unit_type',[]);
		$this->load->view('booking/edit',$data);
    }
	public function updateBooking()
    {
        if($_POST['id'])
		{
		    
		    $mob1 = "+".$_POST['ccode1']." ".$_POST['customer_mobile1'];
		
		    $mob2 = "+".$_POST['ccode2']." ".$_POST['customer_mobile2'];
		    
			$array = array(
				'user_id' => $_POST['user_id'],
				'project_id' => $_POST['project_id'],
				'property_type_id' => $_POST['property_type_id'],
				'unit_type_id' => $_POST['unit_type_id'],
				'unit_no' => $_POST['unit_no'],
				'inquiry_date' => $_POST['inquiry_date'],
				'booking_date' => $_POST['booking_date'],
				'email' => $_POST['email'],
				'surname' => ucfirst($_POST['surname']),
				'customer_name' => ucfirst($_POST['customer_name']),
				'customer_mobile1' => $mob1,
				'customer_mobile2' => $mob2,
				'customer_email' => $_POST['customer_email'],
				'customer_dob' => $_POST['customer_dob'],
				'person_name' => ucfirst($_POST['person_name']),
				'person_mobile' => $_POST['person_mobile'],
				'person_dob' => $_POST['person_dob'],
				'anniversary_date' => $_POST['anniversary_date'],
				'remark' => $_POST['remark'],
				'referred_by' => $_POST['referred_by'],
			);
			if($this->model->edit('bookings',$array,['id' => $_POST['id']]))
			{
				$this->viewBooking();
			}
			
		}
    }
	public function deleteBooking()
    {
        if($_POST['id'])
		{
			if($this->model->delete('bookings',['id' => $_POST['id']]))
			{
				$this->viewBooking();
			}
		}
    }
	public function detail()
    {
        $data['title'] = 'Booking Detail';
		$data['data'] = $this->booking_model->getBookingsRowData($this->uri->segment(2));
        $page = 'booking/detail';
        $this->header_and_footer($page, $data);
    }
}

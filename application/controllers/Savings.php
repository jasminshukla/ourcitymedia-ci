<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Savings extends CI_Controller {
	public function __construct()
    {
        parent::__construct();

        $this->isAdminLoggedIn();
    }
    public function isAdminLoggedIn()
	{
        if($this->session->userdata('usertype') !== 'admin' && $this->session->userdata('usertype') !== 'staff')
        {
            redirect(base_url('dashboard'));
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
	// Hotel savings
	public function hotelSavings()
    {
        $data['title'] = 'Hotel savings';
        $page = 'hotel_savings/index';
        $this->header_and_footer($page, $data);
    }
	public function addHotelSavings()
    {
		redirect(base_url('pdf'));
		// echo json_encode(['return'=>true,'msg'=>$_POST]);
		// if($_POST['overall_coupon_pricing'])
		// {
		// 	$array = array(
		// 		'no_of_room' => $_POST['no_of_room'],
		// 		'overall_coupon_pricing' => $_POST['overall_coupon_pricing'],
		// 		'food_discount1' =>  $_POST['food_discount1'],
		// 		'food_discount2' => $_POST['food_discount2'],
		// 		'no_of_sold_coupon' => $_POST['no_of_sold_coupon'],
		// 		'no_of_food_coupon1' => $_POST['no_of_food_coupon1'],
		// 		'no_of_food_coupon2' => $_POST['no_of_food_coupon2'],
		// 		'initial_share_received_by_property_owner' => $_POST['initial_share_received_by_property_owner'],
		// 		'additional_room_charge' => $_POST['additional_room_charge'],
		// 		'total_propable_revenue' => $_POST['total_propable_revenue'],
		// 	);
		// 	if($this->model->add('hotel_savings',$array))
		// 	{
		// 		$lead_id = $this->db->insert_id();
		// 		$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'add','hotel savings');
				
		// 		echo json_encode(['return'=>true,'msg'=>'Added Successfully']);
		// 	}
			
		// }
    }
	public function pdfDownload()
	{
		$this->load->view('website/hotel_savings_pdf',$_POST);
	}
	public function viewHotelSavings()
    {
		$data['list'] = $this->model->getResultData('hotel_savings',[]);
		$this->load->view('hotel_savings/tb',$data);
    }
	public function editHotelSavings()
    {
        $response=array();
		$data = $this->model->getRowData('hotel_savings',['id' => $_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'no_of_room' => $data['no_of_room'],
			'overall_coupon_pricing' => $data['overall_coupon_pricing'],
			'food_discount1' =>  $data['food_discount1'],
			'food_discount2' => $data['food_discount2'],
			'no_of_sold_coupon' => $data['no_of_sold_coupon'],
			'no_of_food_coupon1' => $data['no_of_food_coupon1'],
			'no_of_food_coupon2' => $data['no_of_food_coupon2'],
			'initial_share_received_by_property_owner' => $data['initial_share_received_by_property_owner'],
			'additional_room_charge' => $data['additional_room_charge'],
			'total_propable_revenue' => $data['total_propable_revenue'],
		);
		echo json_encode($response);
    }
	public function updateHotelSavings()
    {
		if(isset($_POST['id']))
		{
			$array = array(
				'no_of_room' => $_POST['no_of_room'],
				'overall_coupon_pricing' => $_POST['overall_coupon_pricing'],
				'food_discount1' =>  $_POST['food_discount1'],
				'food_discount2' => $_POST['food_discount2'],
				'no_of_sold_coupon' => $_POST['no_of_sold_coupon'],
				'no_of_food_coupon1' => $_POST['no_of_food_coupon1'],
				'no_of_food_coupon2' => $_POST['no_of_food_coupon2'],
				'initial_share_received_by_property_owner' => $_POST['initial_share_received_by_property_owner'],
				'additional_room_charge' => $_POST['additional_room_charge'],
				'total_propable_revenue' => $_POST['total_propable_revenue'],
			);
			if($this->model->edit('hotel_savings',$array,['id' => $_POST['id']]))
			{
				$lead_id = $_POST['id'];
				$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'edit','hotel savings');

				echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
			}
			
		}
    }
    
	
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Coupon extends CI_Controller {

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
	public function coupon_vendor()
    {
        $data['title'] = 'Coupon Vendor';
		$data['countries'] = $this->model->getResultData('countries',[]);
        $page = 'coupon_vendor/index';
        $this->header_and_footer($page, $data);
    }
	public function addCouponVendor()
    {
        if($_POST['name'])
		{
		    $mob = "+".$_POST['ccode']." ".$_POST['mobile'];
		    
			$array = array(
				'name' => $_POST['name'],
				'email' => $_POST['email'],
				'mobile' => $mob,
				'address' => $_POST['address'],
				'pincode' => $_POST['pincode'],
				'city' => $_POST['city'],
				'state' => $_POST['state'],
				'country' => $_POST['country'],
				'company_name' => $_POST['company_name'],
				'gst_no' => $_POST['gst_no'],
			);
			if($this->model->add('coupon_vendor',$array))
			{
				$this->viewCouponVendor();
			}
			
		}
    }
	public function viewCouponVendor()
    {
		$data['list'] = $this->model->getResultData('coupon_vendor',[]);
		$this->load->view('coupon_vendor/tb',$data);
    }
	public function editCouponVendor()
    {
		$data['data'] = $this->model->getRowData('coupon_vendor',['id' => $_POST['id']]);
		$data['countries'] = $this->model->getResultData('countries',[]);
		$data['states'] = $this->model->getResultData('states',['country_id'=>$data['data']['country']]);
		$data['cities'] = $this->model->getResultData('cities',['state_id'=>$data['data']['state']]);
		$this->load->view('coupon_vendor/edit',$data);
    }
	public function updateCouponVendor()
    {
        if($_POST['name'])
		{
		     $mob = "+".$_POST['ccode']." ".$_POST['mobile'];
			 $array = array(
				'name' => $_POST['name'],
				'email' => $_POST['email'],
				'mobile' => $mob,
				'address' => $_POST['address'],
				'pincode' => $_POST['pincode'],
				'city' => $_POST['city'],
				'state' => $_POST['state'],
				'country' => $_POST['country'],
				'company_name' => $_POST['company_name'],
				'gst_no' => $_POST['gst_no'],
			);
			if($this->model->edit('coupon_vendor',$array,['id' => $_POST['id']]))
			{
				$this->viewCouponVendor();
			}
			
		}
    }

	public function couponVendorDetail()
    {
        $data['title'] = 'Coupon Vendor Detail';
		$data['data'] = $this->coupon_model->getCouponVendorRowData($this->uri->segment(2));
        $page = 'coupon_vendor/detail';
        $this->header_and_footer($page, $data);
    }
       	public function suspendcouponVendor()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('coupon_vendor',['is_suspended' => '1'],['id' => $_POST['id']]))
			{
				$this->viewCouponVendor();
			}
			
		}
    }
    
    public function unsuspendcouponVendor()
    {
        if($_POST['id'])
		{
			if($this->model->edit('coupon_vendor',['is_suspended' => '0'],['id' => $_POST['id']]))
			{
				$this->viewCouponVendor();
			}
			
		}
    }

	//Coupon management
	public function coupon()
    {
        $data['title'] = 'Coupons';
        $data['vendors'] = $this->model->getResultData('coupon_vendor',[]);
        $page = 'coupon/index';
        $this->header_and_footer($page, $data);
    }
	public function addCoupon()
    {
        if($_POST['vendor_id'])
		{
			$array = array(
				'vendor_id' => $_POST['vendor_id'],
				'coupon_code' => $_POST['coupon_code'],
				'startdate' => $_POST['startdate'],
				'enddate' => $_POST['enddate'],
				'description' => $_POST['description'],
			);
			if($this->coupon_model->addCoupon($array))
			{
				$this->viewCoupon();
			}
		}
    }
	public function viewCoupon()
    {
		$data['list'] = $this->coupon_model->getCouponResultData();
		$this->load->view('coupon/tb',$data);
    }
	public function editCoupon()
    {
		$data = $this->coupon_model->getCouponRowData($_POST['id']);
        $data['vendors'] = $this->model->getResultData('coupon_vendor',[]);
		$response = array(
			'eid' => $_POST['id'],
			'vendor_id' => $data['vendor_id'],
			'coupon_code' => $data['coupon_code'],
			'startdate' => $data['startdate'],
			'enddate' => $data['enddate'],
			'banner' => 'assets/uploads/'.$data['banner'],
			'description' => $data['description'],
		);
		echo json_encode($response);
    }
	public function updateCoupon()
    {
        if($_POST['vendor_id'])
		{
			$array = array(
				'vendor_id' => $_POST['vendor_id'],
				'coupon_code' => $_POST['coupon_code'],
				'startdate' => $_POST['startdate'],
				'enddate' => $_POST['enddate'],
				'description' => $_POST['description'],
			);
			if($this->coupon_model->updateCoupon($array,$_POST['id']))
			{
				$this->viewCoupon();
			}
		}
    }
       	public function suspendcoupon()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('coupon',['is_suspended' => '1'],['id' => $_POST['id']]))
			{
				$this->viewCoupon();
			}
			
		}
    }
    
    public function unsuspendcoupon()
    {
        if($_POST['id'])
		{
			if($this->model->edit('coupon',['is_suspended' => '0'],['id' => $_POST['id']]))
			{
				$this->viewCoupon();
			}
			
		}
    }
}

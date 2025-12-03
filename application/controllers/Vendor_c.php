<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_c extends CI_Controller {

	public function __construct()
    {
        parent::__construct();

        // $this->isAdminLoggedIn();
    }

   

	public function header_and_footer($page, $data)
    {
        $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar',$data);
        $this->load->view($page);
        $this->load->view('includes/footer');
    }
	
	//Vendor Branch
	public function branch()
    {
        $data['title'] = 'Vendor Branch';
		$data['vendors'] = $this->model->getResultData('vendor',['is_disable'=>0]);
		$data['countries'] = $this->model->getResultData('countries',[]);
        $page = 'vendor_branch/index';
        $this->header_and_footer($page, $data);
    }
	public function addVendorBranch()
    {
        if(isset($_POST['name']))
		{
			$array = array(
				'vendor_id' => $_POST['vendor_id'],
				'name' =>  $_POST['name'],
				'address' => $_POST['address'],
				'pincode' => $_POST['pincode'],
				'country' => $_POST['country'],
				'state' => $_POST['state'],
				'city' => $_POST['city'],
			);
			if($this->model->add('vendor_branch',$array))
			{
				$lead_id = $this->db->insert_id();
				$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'add','vendor branch');
				
				echo json_encode(['return'=>true,'msg'=>'Added Successfully']);
			}
			
		}
    }
	public function viewVendorBranch()
    {
		$where = null;
		if($this->session->userdata('usertype') == 'vendor')
		{
			$where = ['t1.vendor_id'=>$this->session->userdata('id')];
		}
		$data['list'] = $this->vendor_model->getVendorBranchResultData($where);
		$this->load->view('vendor_branch/tb',$data);
    }
	public function editVendorBranch()
    {
        $response=array();
		$data = $this->model->getRowData('vendor_branch',['id'=>$_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'vendor_id' => $data['vendor_id'],
			'name' =>  $data['name'],
			'address' => $data['address'],
			'pincode' => $data['pincode'],
			'country' => $data['country'],
			'state' => $data['state'],
			'city' => $data['city'],
		);
		echo json_encode($response);
    }
	public function updateVendorBranch()
    {
        if(isset($_POST['id']))
		{
			$array = array(
				'vendor_id' => $_POST['vendor_id'],
				'name' =>  $_POST['name'],
				'address' => $_POST['address'],
				'pincode' => $_POST['pincode'],
				'country' => $_POST['country'],
				'state' => $_POST['state'],
				'city' => $_POST['city'],
			);
			if($this->model->edit('vendor_branch',$array,['id' => $_POST['id']]))
			{
				$lead_id = $_POST['id'];
				$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'edit','vendor branch');

				echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
			}
			
		}
    }
  
    public function branchDetail()
    {
        $id=$this->uri->segment(2);
        $data['title'] = 'Vendor Branch Detail';
		$data['data'] = $this->vendor_model->getVendorBranchRowData($id);
        $page = 'vendor_branch/detail';
        $this->header_and_footer($page, $data);
    }
    
	//Coupon
	public function coupon()
    {
        $data['title'] = 'Coupon';		
		$data['vendors'] = $this->model->getResultData('vendor',['is_disable'=>0]);
        $data['categories'] = $this->model->getResultData('coupon_category',['is_disable'=>0]);
        $page = 'vendor_coupon/index';
        $this->header_and_footer($page, $data);
    }
	public function viewVendorCoupon()
    {
		if($this->session->userdata('usertype') == 'vendor'){
			$where = ['t1.vendor_id'=>$this->session->userdata('id')];
		}else{$where=null;}
		$vendor = null;$type=null;$status=null;
		if(isset($_POST['vendor']) && $_POST['vendor'] !== ''){
			$vendor = $_POST['vendor'];
		}
		if(isset($_POST['type']) && $_POST['type'] !== ''){
			$type = $_POST['type'];
		}
		if(isset($_POST['status']) && $_POST['status'] !== ''){
			$status = $_POST['status'];
		}
			$data['list'] = $this->vendor_model->getVendorCouponResultData($where,$vendor,$type,$status);
			// echo $this->db->last_query();die();
			// echo "<pre>";print_r($data['list']);die();
			// echo $this->db->last_query();die();
		$this->load->view('vendor_coupon/tb',$data);
    }
	public function addVendorCoupon()
    {
        if(isset($_POST['vendor_id']))
		{
			$countName = $this->model->countData('coupon',['title'=>$_POST['title']]);
			if($countName > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Coupon title already exist']);
			}
			else
			{
				$vendor = $this->model->getRowData('vendor',['id'=>$_POST['vendor_id']])['name'];
				$branch = $this->model->getRowData('vendor_branch',['vendor_id'=>$_POST['vendor_id']]);
				if($branch){
					$vendor_branch = $this->model->getRowData('vendor_branch',['vendor_id'=>$_POST['vendor_id']])['name'];
				}
				$to = ['[', ']', '"'];
				$from   = ['', '', ''];
				$available_days = str_replace($to, $from, $_POST['available_days']);
				$category = $this->model->getRowData('coupon_category',['id'=>$_POST['coupon_category_id']])['name'];
				if($this->model->countData('coupon',[]) > 0){
					$number = $this->model->getRowData('coupon',[],null,'id','DESC')['id'] + 1;
					$number = sprintf('%03d',$number);
				}else{
					$number = sprintf('%03d',1);
				}
				if($branch){
					$coupon_code = substr($vendor, 0, 2).substr($vendor_branch, 0, 2).substr($category, 0, 2).$number;
				}else{
					$coupon_code = substr($vendor, 0, 2).substr($category, 0, 2).$number;
				}
				
				$array = array(
					'vendor_id' => $_POST['vendor_id'],
					'coupon_category_id' => $_POST['coupon_category_id'],
					'coupon_type' => $_POST['coupon_type'],
					'redeem_limit' => $_POST['redeem_limit'],
					'title' =>  $_POST['title'],
					'coupon_code' => $coupon_code,
					'description' => $_POST['description'],
					'actual_revenue' => $_POST['actual_revenue'],
					'estimated_revenue' => $_POST['estimated_revenue'],
					'off_percentage' => $_POST['off_percentage'],
					'priority' => $_POST['priority'],
					'available_days' => $available_days,
				);
				if($this->session->userdata('usertype') == 'admin'){
					$array['is_approve'] = '1';
				}
				if(isset($_POST['vendor_branch_id'])){
					$array['vendor_branch_id'] = $_POST['vendor_branch_id'];
				}if(isset($_POST['plan_id'])){
					$array['plan_id'] = $_POST['plan_id'];
				}
				if(isset($_POST['loyality_point'])){
					$array['loyality_point'] = $_POST['loyality_point'];
				}
				if($this->coupon_model->addCoupon($array))
				{
					$lead_id = $this->db->insert_id();
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'add','coupon');
					
					echo json_encode(['return'=>true,'msg'=>'Added Successfully']);
				}
			}
			
		}
    }
	public function editVendorCoupon()
    {
        $response=array();
		$data = $this->model->getRowData('coupon',['id'=>$_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'vendor_id' => $data['vendor_id'],
			'vendor_branch_id' => $data['vendor_branch_id'],
			'coupon_category_id' => $data['coupon_category_id'],
			'plan_id' => $data['plan_id'],
			'coupon_type' => $data['coupon_type'],
			'redeem_limit' => $data['redeem_limit'],
			'title' =>  $data['title'],
			'icon' => base_url('assets/uploads/'.$data['icon'].''),
			'coupon_code' => $data['coupon_code'],
			'description' => $data['description'],
			'loyality_point' => $data['loyality_point'],
			'actual_revenue' => $data['actual_revenue'],
			'estimated_revenue' => $data['estimated_revenue'],
			'off_percentage' => $data['off_percentage'],
			'priority' => $data['priority'],
			'available_days' => $data['available_days'],
		);
		echo json_encode($response);
    }
	public function updateVendorCoupon()
    {
        if(isset($_POST['id']))
		{
			$countName = $this->model->countData('coupon',['title'=>$_POST['title'],'id!='=>$_POST['id']]);
			if($countName > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Coupon title already exist']);
			}
			else
			{
				if($this->session->userdata('usertype') == 'vendor'){
					$vendor_id = $this->session->userdata('id');
				}else{
					$vendor_id = $_POST['vendor_id'];
				}
				$to = ['[', ']', '"'];
				$from   = ['', '', ''];
				$available_days = str_replace($to, $from, $_POST['available_days']);
				$array = array(
					'vendor_id' => $vendor_id,
					'coupon_category_id' => $_POST['coupon_category_id'],
					'coupon_type' => $_POST['coupon_type'],
					'redeem_limit' => $_POST['redeem_limit'],
					'title' =>  $_POST['title'],
					// 'coupon_code' => $_POST['coupon_code'],
					'description' => $_POST['description'],
					'actual_revenue' => $_POST['actual_revenue'],
					'estimated_revenue' => $_POST['estimated_revenue'],
					'off_percentage' => $_POST['off_percentage'],
					'priority' => $_POST['priority'],
					'available_days' => $available_days,
				);
				if(isset($_POST['vendor_branch_id'])){
					$array['vendor_branch_id'] = $_POST['vendor_branch_id'];
				}
				if(isset($_POST['loyality_point'])){
					$array['loyality_point'] = $_POST['loyality_point'];
				}
				if(isset($_POST['plan_id'])){
					$array['plan_id'] = $_POST['plan_id'];
				}
				if($this->coupon_model->updateCoupon($array,$_POST['id']))
				{
					$lead_id = $_POST['id'];
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'edit','coupon');

					echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
				}
			}
			
		}
    }
	public function couponDetail()
    {
        $id=$this->uri->segment(2);
        $data['title'] = 'Coupon Detail';
		$data['data'] = $this->vendor_model->getVendorCouponRowData($id);
        $page = 'vendor_coupon/detail';
        $this->header_and_footer($page, $data);
    }
	//Coupon Redemption
	public function couponRedemption()
    {
        $data['title'] = 'Coupon Redemption';
		$data['vendors'] = $this->model->getResultData('vendor',['is_disable'=>0]);
        $page = 'coupon_redemption/index';
        $this->header_and_footer($page, $data);
    }
	public function viewCouponRedemption()
    {
		$where = null;
		if($this->session->userdata('usertype') == 'vendor')
		{
			$where = ['t3.vendor_id'=>$this->session->userdata('id')];
		}
		$vendor = null;$from_date = null; $to_date = null;
		if(isset($_POST['vendor']) && $_POST['vendor'] !== ''){
			$vendor = $_POST['vendor'];
		}
		if(isset($_POST['from_date']) && $_POST['from_date'] !== '')
		{
			$from_date = $_POST['from_date'];
		}
		if(isset($_POST['to_date']) && $_POST['to_date'] !== '')
		{
			$to_date = $_POST['to_date'];
		}
		$data['list'] = $this->coupon_model->getCouponRedemptionResultData($where,$vendor,$from_date,$to_date);
		$this->load->view('coupon_redemption/tb',$data);
    }
	public function redeemCoupon()
    {
        if(isset($_POST['redeem_coupon_id']))
		{
			$checkValidate = $this->model->getRowData('coupon_redemption',['id'=>$_POST['redeem_coupon_id']]);
			if($checkValidate['redeem_code'] == $_POST['redeem_code'] )
			{
				$array = array(
					'is_redeem' => '1',
				);
				if($this->model->edit('coupon_redemption',$array,['id'=>$_POST['redeem_coupon_id']]))
				{
					$lead_id = $_POST['redeem_coupon_id'];
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'edit','redeem coupon');
					echo json_encode(['return'=>true,'msg'=>'Coupon Redeem Successfully']);
				}
			}else{
				echo json_encode(['return'=>false,'msg'=>'Invalid code']);
			}
			
		}
    }
    
    //Coupon category
    //Coupon Category management
	public function couponCategory()
    {
        $data['title'] = 'Coupon Category';
        $page = 'coupon_category/index';
        $this->header_and_footer($page, $data);
    }
    public function addCouponCategory()
    {
        if($_POST['name'])
		{
			$countName = $this->model->countData('coupon_category',['name'=>$_POST['name']]);
			if($countName > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Category already exist']);
			}
			else
			{
				$array = array(
					'name' => $_POST['name'],
					'description' => $_POST['description'],
				);
				if($this->coupon_model->addCouponCategory($array))
				{
					$lead_id = $this->db->insert_id();
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'add','coupon category');
					echo json_encode(['return'=>true,'msg'=>'Added Successfully']);
				}
			}
		}
    }
	public function viewCouponCategory()
    {
		$data['list'] = $this->model->getResultData('coupon_category',[]);
		$this->load->view('coupon_category/tb',$data);
    }
	public function editCouponCategory()
    {
		$data = $this->model->getRowData('coupon_category',['id'=>$_POST['id']]);
		$response = array(
			'eid' => $_POST['id'],
			'name' => $data['name'],
			'description' => $data['description'],
			'icon' => base_url('assets/uploads/'.$data['icon'].''),
			'banner' => base_url('assets/uploads/'.$data['banner'].''),
		);
		echo json_encode($response);
    }
	public function updateCouponCategory()
    {
        if(isset($_POST['id']))
		{
			$countName = $this->model->countData('coupon_category',['name'=>$_POST['name'],'id!='=>$_POST['id']]);
			if($countName > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Category already exist']);
			}
			else
			{
				$array = array(
					'name' => $_POST['name'],
					'description' => $_POST['description'],
				);
				if($this->coupon_model->updateCouponCategory($array,$_POST['id']))
				{
					$lead_id = $_POST['id'];
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'edit','coupon category');
					echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
				}
			}
		}
    }
		
}

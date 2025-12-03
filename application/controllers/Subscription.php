<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscription extends CI_Controller {

	public function __construct()
    {
        parent::__construct();

        $this->isAdminLoggedIn();
    }

    public function isAdminLoggedIn(){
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

	//Duration
	public function duration()
    {
        $data['title'] = 'Duration';
        $page = 'duration/index';
        $this->header_and_footer($page, $data);
    }
	public function addDuration()
    {
        if(isset($_POST['name']))
		{
			$countName = $this->model->countData('duration',['name'=>$_POST['name']]);
			if($countName > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Duration already exist']);
			}
			else
			{
				$array = array(
					'name' => $_POST['name'],
				);
				if($this->model->add('duration',$array))
				{
					$lead_id = $this->db->insert_id();
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'add','duration');

					echo json_encode(['return'=>true,'msg'=>'Added Successfully']);
				}
			}
		}
    }
	public function viewDuration()
    {
		$data['list'] = $this->model->getResultData('duration',[]);
		$this->load->view('duration/tb',$data);
    }
	public function editDuration()
    {
        $response=array();
		$data = $this->model->getRowData('duration',['id' => $_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'name' => $data['name'],
		);
		echo json_encode($response);
    }
	public function updateDuration()
    {
        if(isset($_POST['id']))
		{
			$countName = $this->model->countData('duration',['name'=>$_POST['name'],'id!='=>$_POST['id']]);
			if($countName > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Plan already exist']);
			}
			else
			{
				$array = array(
					'name' => $_POST['name'],
				);
				if($this->model->edit('duration',$array,['id' => $_POST['id']]))
				{
					$lead_id = $_POST['id'];
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'edit','duration');
					echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
				}
			}
			
		}
    }

	//Subscription plan
	public function subscriptionPlans()
    {
        $data['title'] = 'Subscription Plans';
		$data['vendors'] = $this->model->getResultData('vendor',['is_disable'=>0]);
		$data['durations'] = $this->model->getResultData('duration',['is_disable'=>0]);
        $page = 'subscription_plans/index';
        $this->header_and_footer($page, $data);
    }
	public function addSubscriptionPlan()
    {
        if(isset($_POST['name']))
		{
			$countName = $this->model->countData('subscription_plans',['name'=>$_POST['name']]);
			if($countName > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Plan already exist']);
			}
			else
			{
				$array = array(
					'vendor_id' => $_POST['vendor_id'],
					'name' => $_POST['name'],
					'duration' =>  $_POST['duration'],
					'amount' => $_POST['amount'],
					'description' => $_POST['description'],
				);
				if($this->model->add('subscription_plans',$array))
				{
					$lead_id = $this->db->insert_id();
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'add','subscription plan');

					echo json_encode(['return'=>true,'msg'=>'Added Successfully']);
				}
			}
		}
    }
	public function viewSubscriptionPlan()
    {
		$data['list'] = $this->subscription_model->getSubscriptionPlanResultData();
		$this->load->view('subscription_plans/tb',$data);
    }
	public function editSubscriptionPlan()
    {
        $response=array();
		$data = $this->model->getRowData('subscription_plans',['id' => $_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'vendor_id' => $data['vendor_id'],
			'name' => $data['name'],
			'duration' =>  $data['duration'],
			'amount' => $data['amount'],
			'description' => $data['description'],
		);
		echo json_encode($response);
    }
	public function updateSubscriptionPlan()
    {
        if(isset($_POST['id']))
		{
			$countName = $this->model->countData('subscription_plans',['name'=>$_POST['name'],'id!='=>$_POST['id']]);
			if($countName > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Plan already exist']);
			}
			else
			{
				$array = array(
					'vendor_id' => $_POST['vendor_id'],
					'name' => $_POST['name'],
					'duration' =>  $_POST['duration'],
					'amount' => $_POST['amount'],
					'description' => $_POST['description'],
				);
				if($this->model->edit('subscription_plans',$array,['id' => $_POST['id']]))
				{
					$lead_id = $_POST['id'];
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'edit','subscription plan');
					echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
				}
			}
			
		}
    }

	// Subscription management

	public function subscriptionManagement()
    {
        $data['title'] = 'Subscription Management';
		if($this->model->countData('subscription',[]) > 0){
		$number = $this->model->getRowData('subscription',[],null,'id','DESC')['id'] + 1;
		$number = sprintf('%03d',$number);
		$data['orderId'] = 'CO'.$number;
		}else{
			$data['orderId'] = 'CO'.sprintf('%03d',1);
		}
        $data['users'] = $this->model->getResultData('user',['is_suspended'=>0,'fullname!='=>'']);
        $data['plans'] = $this->model->getResultData('subscription_plans',['is_disable'=>0]);
        $data['staffs'] = $this->model->getResultData('staff',['is_suspended'=>0,'type'=>'Sales']);
		$data['vendors'] = $this->model->getResultData('vendor',['is_disable'=>0]);
        $page = 'subscription/index';
        $this->header_and_footer($page, $data);
    }
	public function addSubscription()
    {
        if(isset($_POST['user_id']))
		{
			$planData = $this->model->getRowData('subscription_plans',['id'=>$_POST['plan_id']]);
			$subscription_expired_on = date('Y-m-d', strtotime('+'.$planData['duration'].''));
			$array = array(
				'order_id' => $_POST['order_id'],
				'user_id' => $_POST['user_id'],
				'plan_id' =>  $_POST['plan_id'],
				'staff_id' => $_POST['staff_id'],
				'vendor_id' =>  $_POST['vendor_id'],
				'expiry_date' =>  $subscription_expired_on,
				'comments' => $_POST['comments'],
				'created' => date('Y-m-d H:i:s'),
			);
			if(checkSubscriptionExpirationByVendorPlan($_POST['user_id'],$_POST['vendor_id'],$_POST['plan_id']) == 'active'){
				echo json_encode(['return'=>false,'msg'=>'User is already subscribed for this vendor']);
			}else{
				if($this->model->add('subscription',$array))
				{	
					$lead_id = $this->db->insert_id();
					//add subscription expiry date to user table
					// $planData = $this->model->getRowData('subscription_plans',['id'=>$_POST['plan_id']]);
					// $editArray['order_id'] = $lead_id;
					// $editArray['subscription_id'] = $_POST['plan_id'];
					// $editArray['subscription_expired_on'] = date('Y-m-d', strtotime('+'.$planData['duration'].''));
					// $this->model->edit('user',$editArray,['id'=>$_POST['user_id']]);

					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'add','subscription/order management');

					//generate order id
					if($this->model->countData('subscription',[]) > 0){
					$number = $this->model->getRowData('subscription',[],null,'id','DESC')['id'] + 1;
					$number = sprintf('%03d',$number);
					$data['orderId'] = 'RO'.$number;
					}else{
						$data['orderId'] = 'RO'.sprintf('%03d',1);
					}
					echo json_encode(['return'=>true,'msg'=>'Added Successfully','order_id'=>$data['orderId']]);
				}
			}
			
		}
    }
	public function viewSubscription()
    {
		$vendor = null;
		if(isset($_POST['vendor']) && $_POST['vendor'] !== ''){
			$vendor = $_POST['vendor'];
		}
		$data['list'] = $this->subscription_model->getSubscriptionResultData(null,$vendor);
		$this->load->view('subscription/tb',$data);
    }
	public function editSubscription()
    {
        $response=array();
		$data = $this->model->getRowData('subscription',['id' => $_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'order_id' => $data['order_id'],
			'user_id' => $data['user_id'],
			'plan_id' =>  $data['plan_id'],
			'staff_id' => $data['staff_id'],
            'vendor_id' =>  $data['vendor_id'],
			'comments' => $data['comments'],
		);
		echo json_encode($response);
    }
	public function updateSubscription()
    {
        if(isset($_POST['id']))
		{
			$array = array(
				'order_id' => $_POST['order_id'],
				'user_id' => $_POST['user_id'],
				'plan_id' =>  $_POST['plan_id'],
				'staff_id' => $_POST['staff_id'],
				'vendor_id' =>  $_POST['vendor_id'],
				'comments' => $_POST['comments'],
			);
			if($this->model->edit('subscription',$array,['id' => $_POST['id']]))
			{
				//add subscription expiry date to user table
				$planData = $this->model->getRowData('subscription_plans',['id'=>$_POST['plan_id']]);
				$editArray['order_id'] = $_POST['id'];
				$editArray['subscription_id'] = $_POST['plan_id'];
				$editArray['subscription_expired_on'] = date('Y-m-d', strtotime('+'.$planData['duration'].''));
				$this->model->edit('user',$editArray,['id'=>$_POST['user_id']]);

				$lead_id = $_POST['id'];
				$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'edit','subscription/order management');

				echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
			}			
		}
    }
	public function subscriptionDetail()
    {
        $id=$this->uri->segment(2);
        $data['title'] = 'Subscription/Order Detail';
		$data['data'] = $this->subscription_model->getSubscriptionRowData($id);
		$data['user'] = $this->model->getRowData('user',['id'=>$data['data']['user_id']]);
        $page = 'subscription/detail';
        $this->header_and_footer($page, $data);
    }
	public function renewSubscription()
    {
        if(isset($_POST['subscription_id']))
		{
			$expired = '';
			$subscriptionData = $this->model->getRowData('subscription',['id'=>$_POST['subscription_id']]);
			$sameSubscriptionResultData = $this->model->getResultData('subscription',['user_id'=>$subscriptionData['user_id'],'plan_id'=>$subscriptionData['plan_id'],'vendor_id'=>$subscriptionData['vendor_id']]);
			foreach($sameSubscriptionResultData as $subData){
				$is_expired = isExpired($subData['expiry_date']);
				if($is_expired == 'active'){
					$expired = 'active';
				}
			}
			if($expired !== 'active'){
				$planData = $this->model->getRowData('subscription_plans',['id'=>$subscriptionData['plan_id']]);
				$subscription_expired_on = date('Y-m-d', strtotime('+'.$planData['duration'].''));
				if($this->model->countData('subscription',[]) > 0){
				$number = $this->model->getRowData('subscription',[],null,'id','DESC')['id'] + 1;
				$number = sprintf('%03d',$number);
				$orderId = 'CO'.$number;
				}else{
					$orderId = 'CO'.sprintf('%03d',1);
				}
				$array = array(
					'order_id' => $orderId,
					'user_id' => $subscriptionData['user_id'],
					'plan_id' =>  $subscriptionData['plan_id'],
					'staff_id' => $subscriptionData['staff_id'],
					'vendor_id' =>  $subscriptionData['vendor_id'],
					'expiry_date' =>  $subscription_expired_on,
					'comments' => $subscriptionData['comments'],
					'created' => date('Y-m-d H:i:s'),
				);
				if($this->model->add('subscription',$array))
				{	
					echo json_encode(['return'=>true,'msg'=>'Subscription Renewed Successfully']);
				}
			}else{
				echo json_encode(['return'=>false,'msg'=>'This plan is already subscribed with active plan']);
			}
			
			
		}
    }

}

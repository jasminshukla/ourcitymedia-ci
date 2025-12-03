<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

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

	//Payment
	public function index()
	{
		$data['add_flag'] = '';
		if($this->uri->segment(2))
		{
			$data['add_flag'] = '1';
			$data['subscription_id'] = $this->uri->segment(2);
		}
		$data['title'] = 'Payment';
		$data['orders'] = $this->model->getResultData('subscription',['is_disable'=>0]);
		$data['staffs'] = $this->model->getResultData('staff',['is_suspended'=>0]);
		$page = 'payment/index';
		$this->header_and_footer($page, $data);
	}
	public function addPayment()
	{
		if(isset($_POST['order_id']))
		{
			$countOrder = $this->model->countData('payment',['order_id'=>$_POST['order_id']]);
			if($countOrder > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Order already exist']);
			}
			else
			{
				$amount = $_POST['amount'] - ($_POST['reward_points']/2);
				$array = array(
					'order_id' => $_POST['order_id'],
					'staff_id' =>  $_POST['staff_id'],
					'amount' => $amount,
					'payment_mode' => $_POST['payment_mode'],
				);
				if($this->model->add('payment',$array))
				{
					//add reward point of user
					// $loyalityPoint = ($_POST['amount']*20)/100; //20% of paid amount
					$user_id = $this->model->getRowData('subscription',['id'=>$_POST['order_id']])['user_id'];
					// $this->db->set('reward_point', 'reward_point+'.$loyalityPoint.'', FALSE);
					// $this->db->where('id', $user_id);
					// $this->db->update('user');
					//substract reward point of user
					$this->db->set('reward_point', 'reward_point-'.$_POST['reward_points'].'', FALSE);
					$this->db->where('id', $user_id);
					$this->db->update('user');
					
					$lead_id = $this->db->insert_id();
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'add','payment');
					echo json_encode(['return'=>true,'msg'=>'Added Successfully']);
				}
			}
		}
	}
	public function viewPayment()
	{
		$data['list'] = $this->payment_model->getPaymentResultData();
		$this->load->view('payment/tb',$data);
	}
	public function editPayment()
	{
		$response=array();
		$data = $this->model->getRowData('payment',['id' => $_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'order_id' => $data['order_id'],
			'staff_id' =>  $data['staff_id'],
			'amount' => $data['amount'],
			'payment_mode' => $data['payment_mode'],
		);
		echo json_encode($response);
	}
	public function updatePayment()
	{
		if(isset($_POST['id']))
		{
			$countOrder = $this->model->countData('payment',['order_id'=>$_POST['order_id'],'id!='=>$_POST['id']]);
			if($countOrder > 0 )
			{
				echo json_encode(['return'=>false,'msg'=>'Order already exist']);
			}
			else
			{
				$array = array(
					'order_id' => $_POST['order_id'],
					'staff_id' =>  $_POST['staff_id'],
					'amount' => $_POST['amount'],
					'payment_mode' => $_POST['payment_mode'],
				);
				if($this->model->edit('payment',$array,['id' => $_POST['id']]))
				{
					$lead_id = $_POST['id'];
					$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'edit','payment');
					echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
				}
			}
			
		}
	}
	public function paymentDetail()
	{
		$id=$this->uri->segment(2);
		$data['title'] = 'Payment Detail';
		$data['data'] = $this->payment_model->getPaymentRowData($id);
		$page = 'payment/detail';
		$this->header_and_footer($page, $data);
	}
	
}

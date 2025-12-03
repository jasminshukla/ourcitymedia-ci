<?php
defined('BASEPATH') OR exit('No direct script access allowed');
include "phpqrcode/qrlib.php";
class Vendor extends CI_Controller {

	public function __construct()
    {
        parent::__construct();

        $this->isAdminLoggedIn();
    }

    public function isAdminLoggedIn(){
        if($this->session->userdata('usertype') =='vendor')
        {
            redirect(base_url('vendor-login'));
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
        $data['title'] = 'Vendor';
		$data['countries'] = $this->model->getResultData('countries',[]);
        $page = 'vendor/index';
        $this->header_and_footer($page, $data);
    }
	public function addvendor()
    {
        if(isset($_POST['name']))
		{
			if($this->model->countData('vendor',[]) > 0){
				$number = $this->model->getRowData('vendor',[],null,'id','DESC')['id'] + 1;
				$number = sprintf('%03d',$number);
			}else{
				$number = sprintf('%03d',1);
			}

			$dir = 'assets/uploads/vendor_qr/';
			$filename = rand(10000, 10000000000);
			$uploadpath = $dir. $filename. '.png';
			$qrText = '';
			$qrText.='Vendor name - '.ucfirst($_POST['name']).' | ';
			$qrText.='Vendor email - '.$_POST['email'].' | ';
			$qrText.='Vendor id - '.'VEN'.$number.' | ';
			$qrText.='Vendor mobile - '.$_POST['contact_mobile'];
			//generate and upload QR code
			QRcode::png($qrText,$uploadpath);

			

			$array = array(
				'vendor_unique_id' => 'VEN'.$number,
				'name' => ucfirst($_POST['name']),
				'email' => $_POST['email'],
				'address' =>  $_POST['address'],
				'location' =>  $_POST['location'],
				'contact_name' => $_POST['contact_name'],
				'contact_mobile' => $_POST['contact_mobile'],
				'password' => md5($_POST['password']),
				'qr_file' => 'vendor_qr/'.$filename.'.png',
				'country' => $_POST['country'],
				'state' => $_POST['state'],
				'city' => $_POST['city'],
			);
			if($this->vendor_model->addVendor($array))
			{
				$lead_id = $this->db->insert_id();
				$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'add','vendor detail');
				
				echo json_encode(['return'=>true,'msg'=>'Added Successfully']);
			}
			
		}
    }
	public function viewVendor()
    {
		$data['list'] = $this->model->getResultData('vendor',[]);
		$this->load->view('vendor/tb',$data);
    }
	public function editVendor()
    {
        $response=array();
		$data = $this->model->getRowData('vendor',['id' => $_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'name' => $data['name'],
			'email' => $data['email'],
			'address' =>  $data['address'],
			'location' =>  $data['location'],
			'contact_name' => $data['contact_name'],
			'contact_mobile' => $data['contact_mobile'],
			'icon' => base_url('assets/uploads/'.$data['icon'].''),
			'banner' => base_url('assets/uploads/'.$data['banner'].''),
			'country' => $data['country'],
			'state' => $data['state'],
			'city' => $data['city'],
		);
		echo json_encode($response);
    }
	public function updateVendor()
    {
        if(isset($_POST['id']))
		{
			$array = array(
				'name' => ucfirst($_POST['name']),
				'email' => $_POST['email'],
				'address' =>  $_POST['address'],
				'location' =>  $_POST['location'],
				'contact_name' => $_POST['contact_name'],
				'contact_mobile' => $_POST['contact_mobile'],
				'country' => $_POST['country'],
				'state' => $_POST['state'],
				'city' => $_POST['city'],
			);
			if($this->vendor_model->updateVendor($array,$_POST['id']))
			{
				$lead_id = $_POST['id'];
				$this->createLog($this->session->userdata('id'),$this->session->userdata('usertype'),$lead_id,'edit','vendor detail');

				echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
			}
			
		}
    }
  
    public function detail()
    {
        $id=$this->uri->segment(2);
        $data['title'] = 'Vendor Detail';
		$data['data'] = $this->vendor_model->getVendorRowData($id);
        $page = 'vendor/detail';
        $this->header_and_footer($page, $data);
    }
	public function changePassword()
    {
        if($_POST['id'])
		{
			if($this->model->edit('vendor',['password'=>md5($_POST['password'])],['id' => $_POST['id']]))
			{
				$this->viewVendor();
			}
			
		}
    }
			
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once('vendor/autoload.php');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class Report extends CI_Controller {
	public function header_and_footer($page, $data)
    {
        $this->load->view('includes/header',$data);
		$this->load->view('includes/sidebar',$data);
        $this->load->view($page);
        $this->load->view('includes/footer');
    }
	public function index()
    {
        $data['title'] = 'Report';
		$data['vendors'] = $this->model->getResultData('vendor',['is_disable'=>0]);
		$data['staffs'] = $this->model->getResultData('staff',['is_suspended'=>0]);
		$data['users'] = $this->model->getResultData('user',['is_suspended'=>0,'fullname!='=>'']);
        $page = 'report/index';
        $this->header_and_footer($page, $data);
    }
	public function viewReport()
    {
		$from_date = ''; $to_date = '';$type='';
		if(isset($_POST['from_date']) && $_POST['from_date'] !== '')
		{
			$from_date = $_POST['from_date'];
		}
		if(isset($_POST['to_date']) && $_POST['to_date'] !== '')
		{
			$to_date = $_POST['to_date'];
		}
		if(isset($_POST['type']) && $_POST['type'] !== '')
		{
			$type = $_POST['type'];
		}
		$data['from_date'] = $from_date;
		$data['to_date'] = $to_date;
		$data['type'] = $type;
		if($type == 'user')
		{
			$where = [];
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$data['list'] = $this->user_model->getUserResultData($where);
			$data['flag'] = 'report';
			$this->load->view('user/tb',$data);
		}
		else if($type == 'payment')
		{
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$data['list'] = $this->payment_model->getPaymentResultData($where);
			$data['flag'] = 'payment';
			$this->load->view('payment/tb',$data);
		}
		else if($type == 'vendor_list')
		{
			$where = ['DATE(created) >='=>$from_date , 'DATE(created) <='=>$to_date];
			$data['list'] = $this->model->getResultData('vendor',$where);
			$data['flag'] = 'vendor_list';
			$this->load->view('report/vendor_list',$data);
		}
		else if($type == 'subscription')
		{
			$vendor = null;$staff = null;
			$data['vendor'] = null;$data['staff'] = null;
			if(isset($_POST['vendor']) && $_POST['vendor'] !== ''){
				$vendor = $_POST['vendor'];
				$data['vendor'] = $_POST['vendor'];
			}
			if(isset($_POST['staff']) && $_POST['staff'] !== ''){
				$staff = $_POST['staff'];
				$data['staff'] = $_POST['staff'];
			}
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$data['list'] = $this->subscription_model->getSubscriptionResultData($where,$vendor,$staff);
			$data['flag'] = 'subscription';
			$this->load->view('subscription/tb',$data);
		}
		else if($type == 'staff_wise_order')
		{
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$subscriptionList = $this->subscription_model->getSubscriptionResultData($where);
			$data['list'] = array();
			foreach($subscriptionList as $val){
				if(!in_array($val['staff_id'],$data['list'])){
					array_push($data['list'],$val['staff_id']);

				}
				
			}
			$i=0;foreach($data['list'] as $staffId){
				$orderCount = $this->model->countData('subscription',['staff_id'=>$staffId,'is_disable'=>0,'DATE(created) >='=>$from_date , 'DATE(created) <='=>$to_date]);
				$data['list'][$i++] = ['staff_id'=>$staffId,'order_count'=>$orderCount];
			}
			$data['flag'] = 'staff_wise_order';
			$this->load->view('report/staff_wise_order',$data);
		}
		else if($type == 'vendor_wise_redemption')
		{
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$redemptionList = $this->coupon_model->getCouponRedemptionResultData(['is_redeem'=>1]);
			$data['list'] = array();
			foreach($redemptionList as $val){
				if(!in_array($val['vendor_id'],$data['list'])){
					array_push($data['list'],$val['vendor_id']);

				}
				
			}
			$i=0;foreach($data['list'] as $vendorId){
				$redeemCount = $this->model->countData('coupon_redemption',['vendor_id'=>$vendorId,'is_redeem'=>1,'DATE(created) >='=>$from_date , 'DATE(created) <='=>$to_date]);
				$data['list'][$i++] = ['vendor_id'=>$vendorId,'redeem_count'=>$redeemCount];
			}
			$data['flag'] = 'vendor_wise_redemption';
			$this->load->view('report/vendor_wise_redemption',$data);
		}
		else if($type == 'user_wise_redemption')
		{
			$user = null;
			$data['user'] = null;
			if(isset($_POST['user']) && $_POST['user'] !== ''){
				$user = $_POST['user'];
				$data['user'] = $_POST['user'];
			}
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date, 'DATE(t1.is_redeem) '=>'1'];
			$data['list'] = $this->coupon_model->getCouponRedemptionResultData($where,null,null,null,$user);
			$data['flag'] = 'user_wise_redemption';
			$this->load->view('report/user_wise_redemption',$data);
		}
		else if($type == 'user_subscription_expiry')
		{
			$user = null;
			$data['user'] = null;
			if(isset($_POST['user']) && $_POST['user'] !== ''){
				$user = $_POST['user'];
				$data['user'] = $_POST['user'];
			}
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$data['list'] = $this->subscription_model->getSubscriptionResultData($where,null,null,$user);
			$data['flag'] = 'user_subscription_expiry';
			$this->load->view('report/user_subscription_expiry',$data);
		}
		else if($type == 'subscription_expiry_tobe')
		{
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$data['list'] = $this->subscription_model->getSubscriptionExpiryTobeResultData($where);
			$data['flag'] = 'subscription_expiry_tobe';
			$this->load->view('report/subscription_expiry_tobe',$data);
		}
		else if($type == 'user_subscription_expiry')
		{
			$user = null;
			$data['user'] = null;
			if(isset($_POST['user']) && $_POST['user'] !== ''){
				$user = $_POST['user'];
				$data['user'] = $_POST['user'];
			}
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$data['list'] = $this->subscription_model->getSubscriptionResultData($where,null,null,$user);
			$data['flag'] = 'user_subscription_expiry';
			$this->load->view('report/user_subscription_expiry',$data);
		}
		else if($type == 'support_ticket')
		{
			$status = null;
			$data['status'] = null;
			if(isset($_POST['status']) && $_POST['status'] !== ''){
				$status = $_POST['status'];
				$data['status'] = $_POST['status'];
			}
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$data['list'] = $this->support_ticket_model->getSupportTicketResultData($where,$status);
			$data['flag'] = 'support_ticket';
			$this->load->view('report/support_ticket',$data);
		}
    }
	public function exportToExcel()
    {
		$from_date = $this->uri->segment(3);
		$to_date = $this->uri->segment(4);
		$type = $this->uri->segment(5);
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		if($type == 'user')
		{
			$where = [];
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$result = $this->user_model->getUserResultData($where);
			$sheet->setCellValue('A1', 'Lead.No.');
			$sheet->setCellValue('B1', 'Full name');
			$sheet->setCellValue('C1', 'Email');
			$sheet->setCellValue('D1', 'Mobile Number');
			$sheet->setCellValue('E1', 'Country');
			$sheet->setCellValue('F1', 'State');
			$sheet->setCellValue('G1', 'City');
			$sheet->setCellValue('H1', 'Pincode');
			$sheet->setCellValue('I1', 'Address');
			$sheet->setCellValue('J1', 'Created');
			$count = 2;
			foreach($result as $value){
				$sheet->setCellValue('A'.$count, $value['id']);
				$sheet->setCellValue('B'.$count, $value['fullname']);
				$sheet->setCellValue('C'.$count, $value['emailid']);
				$sheet->setCellValue('D'.$count, $value['mobile']);
				$sheet->setCellValue('E'.$count, $value['country_name']);
				$sheet->setCellValue('F'.$count, $value['state_name']);
				$sheet->setCellValue('G'.$count, $value['city_name']);
				$sheet->setCellValue('H'.$count, $value['pincode']);
				$sheet->setCellValue('I'.$count, $value['address']);
				$sheet->setCellValue('J'.$count, date('d-m-Y',strtotime($value['created'])));
				$count++;
			}
		}
		else if($type == 'payment')
		{
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$result = $this->payment_model->getPaymentResultData($where);
			$sheet->setCellValue('A1', 'Lead.No.');
			$sheet->setCellValue('B1', 'Order');
			$sheet->setCellValue('C1', 'Staff');
			$sheet->setCellValue('D1', 'Amount');
			$sheet->setCellValue('E1', 'Payment Mode');
			$sheet->setCellValue('F1', 'Disabled');
			$sheet->setCellValue('G1', 'Created');
			$count = 2;
			foreach($result as $value){
				$sheet->setCellValue('A'.$count, $value['id']);
				$sheet->setCellValue('B'.$count, $value['order_id']);
				$sheet->setCellValue('C'.$count, $value['staff_name']);
				$sheet->setCellValue('D'.$count, $value['amount']);
				$sheet->setCellValue('E'.$count, $value['payment_mode']);
				$sheet->setCellValue('F'.$count, ($value['is_disable'] == '1') ? "Yes" : "No");
				$sheet->setCellValue('G'.$count, date('d-m-Y',strtotime($value['created'])));
				$count++;
			}
		}
		else if($type == 'subscription')
		{
			$vendor = null;$staff = null;
			if($this->uri->segment(6) !== null){
				$vendor = $this->uri->segment(6);
			}
			if($this->uri->segment(7) !== null){
				$staff = $this->uri->segment(7);
			}
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$result = $this->subscription_model->getSubscriptionResultData($where,$vendor,$staff);
			$sheet->setCellValue('A1', 'Lead.No.');
			$sheet->setCellValue('B1', 'User');
			$sheet->setCellValue('C1', 'Plan');
			$sheet->setCellValue('D1', 'Staff');
			$sheet->setCellValue('E1', 'Datetime');
			$sheet->setCellValue('F1', 'Comments');
			$sheet->setCellValue('G1', 'Disabled');
			$sheet->setCellValue('H1', 'Created');
			$count = 2;
			foreach($result as $value){
				$sheet->setCellValue('A'.$count, $value['id']);
				$sheet->setCellValue('B'.$count, $value['user_name']);
				$sheet->setCellValue('C'.$count, $value['plan_name']);
				$sheet->setCellValue('D'.$count, $value['staff_name']);
				$sheet->setCellValue('E'.$count, date('d-m-Y',strtotime($value['datetime'])));
				$sheet->setCellValue('F'.$count, $value['comments']);
				$sheet->setCellValue('G'.$count, ($value['is_disable'] == '1') ? "Yes" : "No");
				$sheet->setCellValue('H'.$count, date('d-m-Y',strtotime($value['created'])));
				$count++;
			}
		}
		else if($type == 'staff_wise_order')
		{
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$subscriptionList = $this->subscription_model->getSubscriptionResultData($where);
			$result= array();
			foreach($subscriptionList as $val){
				if(!in_array($val['staff_id'],$result)){
					array_push($result,$val['staff_id']);

				}
				
			}
			$i=0;foreach($result as $staffId){
				$orderCount = $this->model->countData('subscription',['staff_id'=>$staffId,'is_disable'=>0,'DATE(created) >='=>$from_date , 'DATE(created) <='=>$to_date]);
				$result[$i++] = ['staff_id'=>$staffId,'order_count'=>$orderCount];
			}
			$sheet->setCellValue('A1', 'S.No.');
			$sheet->setCellValue('B1', 'Staff');
			$sheet->setCellValue('C1', 'Order Count');
			$count = 2;$i=1;
			foreach($result as $value){
				$staff = $this->model->getRowData('staff',['id'=>$value['staff_id']]);
				$sheet->setCellValue('A'.$count, $i++);
				$sheet->setCellValue('B'.$count, $staff['fullname']);
				$sheet->setCellValue('C'.$count, $value['order_count']);
				$count++;
			}
		}
		else if($type == 'vendor_wise_redemption')
		{
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			$redemptionList = $this->coupon_model->getCouponRedemptionResultData(['is_redeem'=>1]);
			$result = array();
			foreach($redemptionList as $val){
				if(!in_array($val['vendor_id'],$result)){
					array_push($result,$val['vendor_id']);
				}
				
			}
			$i=0;foreach($result as $vendorId){
				$redeemCount = $this->model->countData('coupon_redemption',['vendor_id'=>$vendorId,'is_redeem'=>1,'DATE(created) >='=>$from_date , 'DATE(created) <='=>$to_date]);
				$result[$i++] = ['vendor_id'=>$vendorId,'redeem_count'=>$redeemCount];
			}

			$sheet->setCellValue('A1', 'S.No.');
			$sheet->setCellValue('B1', 'Vendor');
			$sheet->setCellValue('C1', 'Redeem Count');
			$count = 2;$i=1;
			foreach($result as $value){
        		$vendor = $this->model->getRowData('vendor',['id'=>$value['vendor_id']]);
				$sheet->setCellValue('A'.$count, $i++);
				$sheet->setCellValue('B'.$count, $vendor['name']);
				$sheet->setCellValue('C'.$count, $value['redeem_count']);
				$count++;
			}
		}

		
		
		
		$writer = new Xlsx($spreadsheet);
		$filename = 'Report';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'. $filename .'.xls"');
		header('Cache-Control: max-age=0');
		$writer->save('php://output'); // download file
    }
	function vendorPlanDetail(){
		$list = $this->model->getResultData('subscription_plans',['vendor_id'=>$_POST['vendor_id']]);
		$data = '';
		$data.= '<table class="table table-bordered" id="mytable">
		<thead>
		  <tr>
			<th scope="col">Lead.No.</th>
			<th scope="col">Name</th>
			<th scope="col">Duration</th>
			<th scope="col">Amount</th>
		  </tr>
		</thead>
		<tbody>';
		$i=1;foreach($list as $val){
		$data.=  '<tr>
			<th>'.$i++.'</th>
			<td>'.$val['name'].'</td>
			<td>'.$val['duration'].'</td>
			<td>'.$val['amount'].'</td>
		  </tr>';
		}
		$data.= '</tbody>
	  </table>';
	  echo $data;
	}
}

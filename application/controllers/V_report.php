<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once('vendor/autoload.php');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class V_report extends CI_Controller {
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
        $page = 'vendor_report/index';
        $this->header_and_footer($page, $data);
    }
	public function viewReport()
    {
		$from_date = ''; $to_date = '';
		if(isset($_POST['from_date']) && $_POST['from_date'] !== '')
		{
			$from_date = $_POST['from_date'];
		}
		if(isset($_POST['to_date']) && $_POST['to_date'] !== '')
		{
			$to_date = $_POST['to_date'];
		}
		$data['from_date'] = $from_date;
		$data['to_date'] = $to_date;
		$where = [];
		if($this->session->userdata('usertype') == 'vendor')
		{
			$where = ['t1.is_redeem'=>1,'t1.vendor_id'=>$this->session->userdata('id'),'DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
		}
		$data['list'] = $this->coupon_model->getCouponRedemptionResultData($where);
			
			$this->load->view('vendor_report/tb',$data);
    }
	public function exportToExcel()
    {
		$from_date = $this->uri->segment(3);
		$to_date = $this->uri->segment(4);
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		if($this->session->userdata('usertype') == 'vendor')
		{
			$where = ['t1.is_redeem'=>1,'t1.vendor_id'=>$this->session->userdata('id'),'DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
		}
		$result = $this->coupon_model->getCouponRedemptionResultData($where);

		$sheet->setCellValue('A1', 'Lead.No.');
		$sheet->setCellValue('B1', 'User Name');
		$sheet->setCellValue('C1', 'Coupon code');
		$sheet->setCellValue('D1', 'Datetime');
		$count = 2;$i=1;
		foreach($result as $value){
			$total_revenue+= $val['vendor_revenue'];
			$sheet->setCellValue('A'.$count, $i++);
			$sheet->setCellValue('B'.$count, $value['username']);
			$sheet->setCellValue('C'.$count, $value['coupon_code']);
			$sheet->setCellValue('C'.$count, date('d-m-Y h:i a',strtotime($value['created'])));
			$count++;
		}

		
		
		
		$writer = new Xlsx($spreadsheet);
		$filename = 'Report';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'. $filename .'.xls"');
		header('Cache-Control: max-age=0');
		$writer->save('php://output'); // download file
    }
}

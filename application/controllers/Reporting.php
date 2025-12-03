<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once('vendor/autoload.php');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class Reporting extends CI_Controller {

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
        $data['title'] = 'Reporting';
// 		$data['notifications'] = $this->model->getResultData('events',[],'3,0');
        $page = 'reporting/index';
        $this->header_and_footer($page, $data);
    }
	public function viewReporting()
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
		$data['flag'] = 'report';
		// $data['list'] = $this->report_model->getReporting($from_date,$to_date,$type);
		if($type == 'event')
		{
		   
			$where = [];
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			if($this->session->userdata('usertype') == 'staff'){
				$userDetail = $this->model->getRowData('users',['id'=>$this->session->userdata('id')]);
				$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date , 't1.project_id' => $userDetail['project_id']];
			}
			 $this->Event_model = new Event_model();
			$data['list'] = $this->Event_model->getEventResultData($where);
			
			$data['flag'] = 'report';
			$this->load->view('event/tb',$data);
		}
		else if($type == 'news')
		{
		      
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			if($this->session->userdata('usertype') == 'staff'){
				$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date , 't1.user_id' => $this->session->userdata('id')];
			}
		$this->News_model = new News_model();
			$data['list'] = $this->News_model->getNewsData($where);
			$data['flag'] = 'report';
			$this->load->view('news/tb',$data);
		}
		else if($type == 'attendee')
		{
		      
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			if($this->session->userdata('usertype') == 'staff'){
				$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date , 't1.user_id' => $this->session->userdata('id')];
			}
			$data['list'] = $this->event_model->getEventAttendeeResultData($where);
			$data['flag'] = 'report';
			$this->load->view('event_attendee/tb',$data);
		}
    }
	public function exportToExcel()
    {
		$from_date = $this->uri->segment(3);
		$to_date = $this->uri->segment(4);
		$type = $this->uri->segment(5);
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		if($type == 'event')
		{
			$where = [];
			$userDetail = $this->model->getRowData('users',['id'=>$this->session->userdata('id')]);
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			if($this->session->userdata('usertype') == 'staff'){
				$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date , 't1.project_id' => $userDetail['project_id']];
			}
			 $this->Event_model = new Event_model();
			$result = $this->Event_model->getEventResultData($where);
			$sheet->setCellValue('A1', 'Category');
			$sheet->setCellValue('B1', 'Language');
			$sheet->setCellValue('C1', 'City');
			$sheet->setCellValue('D1', 'Title');
			$sheet->setCellValue('E1', 'Description');
			$sheet->setCellValue('F1', 'Created');
		
			$count = 2;
			foreach($result as $value){

				$sheet->setCellValue('A'.$count, $value['category_name']);
				$sheet->setCellValue('B'.$count, $value['language_name']);
				$sheet->setCellValue('C'.$count, $value['city_name']);
				$sheet->setCellValue('D'.$count, $value['title']);
				$sheet->setCellValue('E'.$count, $value['description']);
				$sheet->setCellValue('F'.$count, date('d-m-Y',strtotime($value['created'])));
			
				$count++;
			}
		}
		else if($type == 'news')
		{
			$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date];
			if($this->session->userdata('usertype') == 'staff'){
				$where = ['DATE(t1.created) >='=>$from_date , 'DATE(t1.created) <='=>$to_date , 't1.user_id' => $this->session->userdata('id')];
			}
		$this->News_model = new News_model();
		$result = $this->News_model->getNewsData($where);
		$sheet->setCellValue('A1', 'Category');
			$sheet->setCellValue('B1', 'Language');
			$sheet->setCellValue('C1', 'City');
			$sheet->setCellValue('D1', 'Title');
			$sheet->setCellValue('E1', 'Description');
			$sheet->setCellValue('F1', 'Created');
			$count = 2;
			foreach($result as $value){
			$sheet->setCellValue('A'.$count, $value['category_name']);
				$sheet->setCellValue('B'.$count, $value['language_name']);
				$sheet->setCellValue('C'.$count, $value['city_name']);
				$sheet->setCellValue('D'.$count, $value['title']);
				$sheet->setCellValue('E'.$count, $value['description']);
				$sheet->setCellValue('F'.$count, date('d-m-Y',strtotime($value['created'])));
				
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
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class News extends CI_Controller {

	public function __construct()
    {
        parent::__construct();

        $this->isAdminLoggedIn();
    }

    public function isAdminLoggedIn(){
        $is_logged_in = $this->session->userdata('logged_in');
        if(!isset($is_logged_in) || $is_logged_in!==TRUE && $this->session->userdata('usertype') != 'admin')
        {
            redirect(base_url());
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
        $data['title'] = 'News';
		$data['cities'] = $this->model->getResultData('news_city',[]);
		$data['languages'] = $this->model->getResultData('news_language',[]);
		$data['categories'] = $this->model->getResultData('news_category',[]);
		$data['authors'] = $this->model->getResultData('author',[]);
        $page = 'news/index';
        $this->header_and_footer($page, $data);
    }
	public function addNews()
    {
        if($_POST['title'])
		{
		    $cid = implode(',', $_POST['category_id']);
			if($this->session->userdata('usertype') == 'author'){
				$author_id = $this->session->userdata('id');
				$is_approve = 0;
			}else{
				$author_id = $_POST['author_id'];
				$is_approve = 1;
			}
			$array = array(
				'category_id' => $cid,
				'city_id' => $_POST['city_id'],
				'language_id	' => $_POST['language_id'],
				'author_id	' => $author_id,
				'title	' => $_POST['title'],
				'description	' => $_POST['description'],
				'media_type	' => $_POST['media_type'],
				'is_breaking	' => $_POST['is_breaking'],
				'is_approve	' => $is_approve,
			);
			if($_POST['media_type'] == 'video')
			{
				$array['video_url'] = $_POST['videofile'];
				// if($this->model->add('news',$array))
				// {
				// 	$this->pushNotification($_POST['title'],strip_tags($_POST['description']),'news',$this->db->insert_id());
				// 	$this->viewNews();
				// }
			}
			// else
			// {
				if($this->news_model->addNews($array))
				{
					// $this->pushNotification($_POST['title'],strip_tags($_POST['description']),'news',$this->db->insert_id());
					$this->viewNews();
				}
			// }
			
		}
    }
	public function viewNews()
    {
		if($this->session->userdata('usertype') == 'author'){
			$where = ['t1.author_id'=>$this->session->userdata('id')];
		}else{
			$where = [];
		}
		//pagination
		$recordsPerPage = 10;
		$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
		$data['page'] = $page;
		$start = ($page > 1) ? ($page * $recordsPerPage) - $recordsPerPage : 0;
		// Get the total number of records from the database
		$total = count($this->news_model->getNews($where));
		// Calculate the total pages
		$totalPages = ceil($total / $recordsPerPage);
		$data['totalPages'] = $totalPages;
		// echo 'start-'.$start;echo 'recordsPerPage-'.$recordsPerPage;die('AA');

		$data['list'] = $this->news_model->getNews($where,$recordsPerPage,$start);
		$data['flag'] = '';
		$this->load->view('news/tb',$data);
    }
	public function editNews()
    {
        $response = array();
		$data['data'] = $this->news_model->getNewsRowData($_POST['id']);
		$response['eid']=$_POST['id'];
		$response['description']=$data['data']['description'];
		$response['category']=$data['data']['category_id'];
		$response['language']=$data['data']['language_id'];
		$response['city']=$data['data']['city_id'];
		
		$response['media_type']=$data['data']['media_type'];
		if($data['data']['media_type'] == 'image'){
		    $response['media']=base_url('assets/uploads/'.$data['data']['media_url']);
		}else if($data['data']['media_type'] == 'video'){
		    $response['media']=$data['data']['video_url'];
		}
		$response['title']=$data['data']['title'];
		$response['is_breaking']=$data['data']['is_breaking'];
		$response['author_id']=$data['data']['author_id'];
		echo json_encode($response);
    }
	public function updateNews()
    {
		if($_POST['id'])
		{
		    $cid = implode(',', $_POST['e_category_id']);
			if($this->session->userdata('usertype') == 'author'){
				$author_id = $this->session->userdata('id');
			}else{
				$author_id = $_POST['author_id'];
			}
			$array = array(
				'category_id' => $cid,
				'city_id' => $_POST['e_city_id'],
				'language_id	' => $_POST['e_language_id'],
				'author_id	' => $author_id,
				'title	' => $_POST['e_title'],
				'description	' => $_POST['description'],
				'media_type	' => $_POST['e_media_type'],
				'is_breaking	' => $_POST['is_breaking'],
			);
			if($_POST['e_media_type'] == 'video')
			{
				$array['video_url'] = $_POST['e_videofile'];
				// if($this->model->edit('news',$array,['id'=>$_POST['id']]))
				// {
				// 	$this->pushNotification($_POST['e_title'],strip_tags($_POST['description']),'news',$_POST['id']);
				// 	$this->viewNews();
				// }
			}
			// else
			// {
				
			// }
			if($this->news_model->updateNews($array,$_POST['id']))
				{
					// $this->pushNotification($_POST['e_title'],strip_tags($_POST['description']),'news',$_POST['id']);
					$this->viewNews();
				}
			
		}
    }
	public function deleteNews()
    {
        if($_POST['id'])
		{
			if($this->news_model->deleteNews($_POST['id']))
			{
				$this->viewNews();
			}
			
		}
    }
    public function suspendnews()
    {
      
        if(isset($_POST['id']))
		{
			if($this->model->edit('news',['is_hidden' => '1'],['id' => $_POST['id']]))
			{
				$this->viewNews();
			}			
		}
    }
    
    public function unsuspendnews()
    {
        if(isset($_POST['id']))
		{
			if($this->model->edit('news',['is_hidden' => '0'],['id' => $_POST['id']]))
			{
				$this->viewNews();
			}			
		}
    }
    //Import Vadodara News
	public function importVadodaraNews()
    {
		ini_set('max_execution_time', 0);
		ini_set('memory_limit','-1');
        if(isset($_FILES["file"]["name"]))
		{
			$path = $_FILES["file"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
            //Import primary customer
			$pcusArr = array();
			
			// foreach($object->getWorksheetIterator() as $worksheet)
			// {
				$worksheet = $object->getActiveSheet();
				$highestRow = $worksheet->getHighestRow();
				$highestColumn = $worksheet->getHighestRow();
				// for($row=2; $row<=91; $row++)
				// for($row=667; $row<=927; $row++)
				// for($row=1085; $row<=1268; $row++)
				// for($row=1637; $row<=7066; $row++)
				// for($row=7522; $row<=7537; $row++)
				// for($row=7975; $row<=8015; $row++)
				// for($row=8472; $row<=8546; $row++)
				for($row=9902; $row<=17283; $row++)
				{
					$author_id = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
					// $created = date('d-m-Y',PHPExcel_Shared_Date::ExcelToPHP($worksheet->getCellByColumnAndRow(2, $row)->getValue()));
					$date = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
					if($this->containsDecimal($date)){
						$created =  date('Y-m-d h:i:s',strtotime('14-03-2014 18:26'));
					}else{
						$created =  date('Y-m-d h:i:s',strtotime($date));
					}
					
					// $created = '2014-03-15 13:01:54';
					$title = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$description = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
					$city_id = 1;
					$category_id = 0;
					$language_id = 2;
					$media_type = 'image';
					$media_url = 'news.png';
					$is_breaking = 0;
					$array = array(
						'author_id'  => $author_id,
						'title'  => $title,
						'description'  => $description,
						'city_id'  => $city_id,
						'category_id'  => $category_id,
						'language_id'  => $language_id,
						'media_type'  => $media_type,
						'media_url'  => $media_url,
						'is_breaking'  => $is_breaking,
						'created'  => $created,
					);
					if($description  !== NULL){
						// echo $description.'&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&';
						$this->db->insert('news', $array);
					}
					
					
				
				}
			// }
		}
    }
	public function importGujaratiNews()
    {
		ini_set('max_execution_time', 0);
		ini_set('memory_limit','-1');
        if(isset($_FILES["file"]["name"]))
		{
			$path = $_FILES["file"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
            //Import primary customer
			$pcusArr = array();
			
			// foreach($object->getWorksheetIterator() as $worksheet)
			// {
				$worksheet = $object->getActiveSheet();
				$highestRow = $worksheet->getHighestRow();
				$highestColumn = $worksheet->getHighestRow();
				for($row=14; $row<=15; $row++)
				{
					echo $title = $worksheet->getCellByColumnAndRow(5, $row)->getValue();die('A');
					$author_id = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
					// $created = date('d-m-Y',PHPExcel_Shared_Date::ExcelToPHP($worksheet->getCellByColumnAndRow(2, $row)->getValue()));
					$date = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
					if($this->containsDecimal($date)){
						$created =  date('Y-m-d h:i:s',strtotime('14-03-2014 18:26'));
					}else{
						$created =  date('Y-m-d h:i:s',strtotime($date));
					}
					
					// $created = '2014-03-15 13:01:54';
					$title = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$description = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
					$city_id = 1;
					$category_id = 0;
					$language_id = 2;
					$media_type = 'image';
					$media_url = 'news.png';
					$is_breaking = 0;
					$array = array(
						'author_id'  => $author_id,
						'title'  => $title,
						'description'  => $description,
						'city_id'  => $city_id,
						'category_id'  => $category_id,
						'language_id'  => $language_id,
						'media_type'  => $media_type,
						'media_url'  => $media_url,
						'is_breaking'  => $is_breaking,
						'created'  => $created,
					);
					if($description  !== NULL){
						// echo $description.'&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&';
						$this->db->insert('news', $array);
					}
					
					
				
				}
			// }
		}
    }
	function containsDecimal( $value ) {
		if ( strpos( $value, "." ) !== false ) {
			return true;
		}
		return false;
	}


	//imported news
	public function imported_news()
    {
        $data['title'] = 'Imported News';
		$data['cities'] = $this->model->getResultData('news_city',[]);
		$data['languages'] = $this->model->getResultData('news_language',[]);
		$data['categories'] = $this->model->getResultData('news_category',[]);
		$data['authors'] = $this->model->getResultData('author',[]);
        $page = 'imported_news/index';
        $this->header_and_footer($page, $data);
    }
	public function viewImportedNews()
    {
		if($this->session->userdata('usertype') == 'author'){
			$where = ['t1.author_id'=>$this->session->userdata('id')];
		}else{
			$where = [];
		}
		$data['list'] = $this->news_model->getImportedNews($where);
		$data['flag'] = '';
		$this->load->view('imported_news/tb',$data);
    }
}

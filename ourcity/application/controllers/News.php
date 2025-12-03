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
        $page = 'news/index';
        $this->header_and_footer($page, $data);
    }
	public function addNews()
    {
        if($_POST['title'])
		{
		    $cid = implode(',', $_POST['category_id']);
			$array = array(
				'category_id' => $cid,
				'city_id' => $_POST['city_id'],
				'language_id	' => $_POST['language_id'],
				'title	' => $_POST['title'],
				'description	' => $_POST['description'],
				'media_type	' => $_POST['media_type'],
				'is_breaking	' => $_POST['is_breaking'],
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
		$data['list'] = $this->news_model->getNews();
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
		echo json_encode($response);
    }
	public function updateNews()
    {
		if($_POST['id'])
		{
		    $cid = implode(',', $_POST['e_category_id']);
			$array = array(
				'category_id' => $cid,
				'city_id' => $_POST['e_city_id'],
				'language_id	' => $_POST['e_language_id'],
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
    

}

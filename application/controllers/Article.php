<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Article extends CI_Controller {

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
        $data['title'] = 'Article';
		$data['cities'] = $this->model->getResultData('news_city',[]);
		$data['languages'] = $this->model->getResultData('news_language',['is_disable'=>0]);
		$data['authors'] = $this->model->getResultData('author',['is_disable'=>0]);
        $page = 'article/index';
        $this->header_and_footer($page, $data);
    }
	public function addArticle()
    {
		if($_POST['title'])
		{
			$array = array(
				'city_id' => $_POST['city_id'],
				'language_id	' => $_POST['language_id'],
				'author_id	' => $_POST['author_id'],
				'title	' => $_POST['title'],
				'description	' => $_POST['description'],
			);
			if($this->article_model->addArticle($array)){
				$this->viewArticle();
			}
			
		}
    }
	public function viewArticle()
    {
		$data['list'] = $this->article_model->getArticleResultData();
		$this->load->view('article/tb',$data);
    }
	public function editArticle()
    {
		$data = $this->model->getRowData('article',['id'=>$_POST['id']]);
		$response = array(
			'id' => $_POST['id'],
			'city_id' => $data['city_id'],
			'language_id' => $data['language_id'],
			'author_id' => $data['author_id'],
			'title' => $data['title'],
			'description' => $data['description'],
			'icon' => base_url('assets/uploads/'.$data['icon'].''),
		);
		echo json_encode($response);
    }
	public function updateArticle()
    {
		if($_POST['id'])
		{
			$array = array(
				'city_id' => $_POST['city_id'],
				'language_id	' => $_POST['language_id'],
				'author_id	' => $_POST['author_id'],
				'title	' => $_POST['title'],
				'description	' => $_POST['description'],
			);
			if($this->article_model->updateArticle($array,$_POST['id']))
			{
				$this->viewArticle();
			}
			
		}
    }
    

}


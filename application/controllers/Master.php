<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master extends CI_Controller {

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
	
	//news category master
	public function news_category()
    {
        $data['title'] = 'News category';
        $page = 'master/news_category/index';
        $this->header_and_footer($page, $data);
    }
	public function addNewsCategory()
    {
        if($_POST['name'])
		{
			$array = array(
				'name' => $_POST['name'],
			);
			if($this->master_model->addNewsCategory($array))
			{
				$this->viewNewsCategory();
			}
		}
    }
	public function viewNewsCategory()
    {
		$data['list'] = $this->model->getResultData('news_category',[]);
		$this->load->view('master/news_category/tb',$data);
    }
	public function editNewsCategory()
    {
		$data['data'] = $this->model->getRowData('news_category',['id' => $_POST['id']]);
		$this->load->view('master/news_category/edit',$data);
    }
	public function updateNewsCategory()
    {
        if($_POST['name'])
		{
			$array = array(
				'name' => $_POST['name'],
			);
			if($this->master_model->updateNewsCategory($array,$_POST['id']))
			{
				$this->viewNewsCategory();
			}
		}
    }
	public function deleteNewsCategory()
    {
        if($_POST['id'])
		{
			if($this->master_model->deleteNewsCategory($_POST['id']))
			{
				$this->viewNewsCategory();
			}			
		}
    }
    
    	public function suspendnewscategory()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('news_category',['is_disable' => '1'],['id' => $_POST['id']]))
			{
				$this->viewNewsCategory();
			}
			
		}
    }
    
    public function unsuspendnewscategory()
    {
        if($_POST['id'])
		{
			if($this->model->edit('news_category',['is_disable' => '0'],['id' => $_POST['id']]))
			{
				$this->viewNewsCategory();
			}
			
		}
    }
   
	//news language master
	public function news_language()
    {
        $data['title'] = 'News language';
        $page = 'master/news_language/index';
        $this->header_and_footer($page, $data);
    }
	public function addNewsLanguage()
    {
        if($_POST['name'])
		{
			$array = array(
				'name' => $_POST['name'],
				'shortname' => $_POST['shortname'],
			);
			if($this->master_model->addNewsLanguage($array))
			{
				$this->viewNewsLanguage();
			}
		}
    }
	public function viewNewsLanguage()
    {
		$data['list'] = $this->model->getResultData('news_language',[]);
		$this->load->view('master/news_language/tb',$data);
    }
	public function editNewsLanguage()
    {
		$data['data'] = $this->model->getRowData('news_language',['id' => $_POST['id']]);
		$this->load->view('master/news_language/edit',$data);
    }
	public function updateNewsLanguage()
    {
        if($_POST['name'])
		{
			$array = array(
				'name' => $_POST['name'],
				'shortname' => $_POST['shortname'],
			);
			if($this->master_model->updateNewsLanguage($array,$_POST['id']))
			{
				$this->viewNewsLanguage();
			}
		}
    }
	public function deleteNewsLanguage()
    {
        if($_POST['id'])
		{
			if($this->master_model->deleteNewsLanguage($_POST['id']))
			{
				$this->viewNewsLanguage();
			}			
		}
    }
    	public function suspendNewsLanguage()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('news_language',['is_disable' => '1'],['id' => $_POST['id']]))
			{
				$this->viewNewsLanguage();
			}
			
		}
    }
    
    public function unsuspendNewsLanguage()
    {
        if($_POST['id'])
		{
			if($this->model->edit('news_language',['is_disable' => '0'],['id' => $_POST['id']]))
			{
				$this->viewNewsLanguage();
			}
			
		}
    }

	//news city master
	public function news_city()
    {
        $data['title'] = 'News city';
        $page = 'master/news_city/index';
        $this->header_and_footer($page, $data);
    }
	public function addNewsCity()
    {
        if($_POST['name'])
		{
			$array = array(
				'name' => $_POST['name'],
				'description' => $_POST['description'],
				'facebook_url' => $_POST['facebook_url'],
				'insta_url' => $_POST['insta_url'],
				'phone1' => $_POST['phone1'],
				'phone2' => $_POST['phone2'],
				'email1' => $_POST['email1'],
				'email2' => $_POST['email2'],
				'address' => $_POST['address'],
			);
			if($this->master_model->addNewsCity($array))
			{
				$this->viewNewsCity();
			}
		}
    }
	public function viewNewsCity()
    {
		$data['list'] = $this->model->getResultData('news_city',[]);
		$this->load->view('master/news_city/tb',$data);
    }
	public function editNewsCity()
    {
		$response = array();
		$data = $this->model->getRowData('news_city',['id' => $_POST['id']]);
		$response = array(
			'eid' => $_POST['id'],
			'name' => $data['name'],
			'icon' => base_url('assets/uploads/'.$data['icon']),
			'description' => $data['description'],
			'facebook_url' => $data['facebook_url'],
			'insta_url' => $data['insta_url'],
			'phone1' => $data['phone1'],
			'phone2' => $data['phone2'],
			'email1' => $data['email1'],
			'email2' => $data['email2'],
			'address' => $data['address'],
		);
		echo json_encode($response);
    }
	public function updateNewsCity()
    {
        if($_POST['id'])
		{
			$array = array(
				'name' => $_POST['name'],
				'description' => $_POST['description'],
				'facebook_url' => $_POST['facebook_url'],
				'insta_url' => $_POST['insta_url'],
				'phone1' => $_POST['phone1'],
				'phone2' => $_POST['phone2'],
				'email1' => $_POST['email1'],
				'email2' => $_POST['email2'],
				'address' => $_POST['address'],
			);
			if($this->master_model->updateNewsCity($array,$_POST['id']))
			{
				$this->viewNewsCity();
			}
		}
    }
	public function deleteNewsCity()
    {
        if($_POST['id'])
		{
			if($this->master_model->deleteNewsCity($_POST['id']))
			{
				$this->viewNewsCity();
			}			
		}
    }
    	public function suspendNewsCity()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('news_city',['is_disable' => '1'],['id' => $_POST['id']]))
			{
				$this->viewNewsCity();
			}
			
		}
    }
    
    public function unsuspendNewsCity()
    {
        if($_POST['id'])
		{
			if($this->model->edit('news_city',['is_disable' => '0'],['id' => $_POST['id']]))
			{
				$this->viewNewsCity();
			}
			
		}
    }


	//news reaction master
	public function news_reaction()
    {
        $data['title'] = 'News reaction';
        $page = 'master/news_reaction/index';
        $this->header_and_footer($page, $data);
    }
	public function addNewsReaction()
    {
        if($_POST['name'])
		{
			$array = array(
				'name' => $_POST['name'],
			);
			if($this->master_model->addNewsReaction($array))
			{
				$this->viewNewsReaction();
			}
		}
    }
	public function viewNewsReaction()
    {
		$data['list'] = $this->model->getResultData('news_reaction',[]);
		$this->load->view('master/news_reaction/tb',$data);
    }
	public function editNewsReaction()
    {
		$data['data'] = $this->model->getRowData('news_reaction',['id' => $_POST['id']]);
		$this->load->view('master/news_reaction/edit',$data);
    }
	public function updateNewsReaction()
    {
        if($_POST['name'])
		{
			$array = array(
				'name' => $_POST['name'],
			);
			if($this->master_model->updateNewsReaction($array,$_POST['id']))
			{
				$this->viewNewsReaction();
			}
		}
    }
	public function deleteNewsReaction()
    {
        if($_POST['id'])
		{
			if($this->master_model->deleteNewsReaction($_POST['id']))
			{
				$this->viewNewsReaction();
			}			
		}
    }
        	public function suspendNewsReaction()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('news_reaction',['is_hidden' => '1'],['id' => $_POST['id']]))
			{
				$this->viewNewsReaction();
			}
			
		}
    }
    
    public function unsuspendNewsReaction()
    {
        if($_POST['id'])
		{
			if($this->model->edit('news_reaction',['is_hidden' => '0'],['id' => $_POST['id']]))
			{
				$this->viewNewsReaction();
			}
			
		}
    }
    
	//event category master
	public function event_category()
    {
        $data['title'] = 'Event Category';
        $page = 'master/event_category/index';
        $this->header_and_footer($page, $data);
    }
	public function addEventCategory()
    {
        if($_POST['name'])
		{
			$array = array(
				'name' => $_POST['name'],
			);
			if($this->master_model->addEventCategory($array))
			{
				$this->viewEventCategory();
			}
		}
    }
	public function viewEventCategory()
    {
		$data['list'] = $this->model->getResultData('event_category',[]);
		$this->load->view('master/event_category/tb',$data);
    }
	public function editEventCategory()
    {
		$data['data'] = $this->model->getRowData('event_category',['id' => $_POST['id']]);
		$this->load->view('master/event_category/edit',$data);
    }
	public function updateEventCategory()
    {
        if($_POST['name'])
		{
			$array = array(
				'name' => $_POST['name'],
			);
			if($this->master_model->updateEventCategory($array,$_POST['id']))
			{
				$this->viewEventCategory();
			}
		}
    }
	public function deleteEventCategory()
    {
        if($_POST['id'])
		{
			if($this->master_model->deleteEventCategory($_POST['id']))
			{
				$this->viewEventCategory();
			}			
		}
    }
    
    	public function suspendEventCategory()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('event_category',['is_disable' => '1'],['id' => $_POST['id']]))
			{
				$this->viewEventCategory();
			}
			
		}
    }
    
    public function unsuspendEventCategory()
    {
        if($_POST['id'])
		{
			if($this->model->edit('event_category',['is_disable' => '0'],['id' => $_POST['id']]))
			{
				$this->viewEventCategory();
			}
			
		}
    }

	//author master
	public function author()
    {
        $data['title'] = 'Author';
        $page = 'master/author/index';
        $this->header_and_footer($page, $data);
    }
	public function addAuthor()
    {
		$countEmail = $this->model->countData('author',['email'=>$_POST['email']]);
		if($countEmail > 0 )
		{
			echo json_encode(['return'=>false,'msg'=>'Email already exist']);
		}
		else
		{
			if($_POST['name'])
			{
				$array = array(
					'name' => $_POST['name'],
					'email' => $_POST['email'],
					'password' =>md5($_POST['password']),
					'insta_url' => $_POST['insta_url'],
					'fb_url' => $_POST['fb_url'],
					'twitter_url' => $_POST['twitter_url'],
					'youtube_url' => $_POST['youtube_url'],
				);
				if($this->master_model->addAuthor($array))
				{
					echo json_encode(['return'=>true,'msg'=>'Added successfully']);
				}
			}
		}
    }
	public function viewAuthor()
    {
		$data['list'] = $this->model->getResultData('author',[]);
		$this->load->view('master/author/tb',$data);
    }
	public function editAuthor()
    {
		$data['data'] = $this->model->getRowData('author',['id' => $_POST['id']]);
		$this->load->view('master/author/edit',$data);
    }
	public function updateAuthor()
    {
		$countEmail = $this->model->countData('author',['email'=>$_POST['email'],'id!='=>$_POST['id']]);
		if($countEmail > 0 )
		{
			echo json_encode(['return'=>false,'msg'=>'Email already exist']);
		}
		else
		{
			if($_POST['name'])
			{
				$array = array(
					'name' => $_POST['name'],
					'email' => $_POST['email'],
					'insta_url' => $_POST['insta_url'],
					'fb_url' => $_POST['fb_url'],
					'twitter_url' => $_POST['twitter_url'],
					'youtube_url' => $_POST['youtube_url'],
				);
				if($this->master_model->updateAuthor($array,$_POST['id']))
				{
					echo json_encode(['return'=>true,'msg'=>'Updated Successfully']);
				}
			}
		}
    }
	public function suspendAuthor()
    {
      
        if($_POST['id'])
		{
			if($this->model->edit('author',['is_disable' => '1'],['id' => $_POST['id']]))
			{
				$this->viewAuthor();
			}
			
		}
    }
    
    public function unsuspendAuthor()
    {
        if($_POST['id'])
		{
			if($this->model->edit('author',['is_disable' => '0'],['id' => $_POST['id']]))
			{
				$this->viewAuthor();
			}
			
		}
    }
	public function changeAuthorPassword()
    {
        if($_POST['id'])
		{
			if($this->model->edit('author',['password'=>md5($_POST['password'])],['id' => $_POST['id']]))
			{
				$this->viewAuthor();
			}
			
		}
    }

	
	//Auhtor Account delete info
	public function author_account_delete_reason()
    {
        $data['title'] = 'Ourcity | Author Account Delete Reason';
        $page = 'author_account/index';
        $this->header_and_footer($page, $data);
    }
	public function viewAuthorAccount()
    {
		$data['list'] = $this->model->getResultData('author_delete_reason',[]);
		$this->load->view('author_account/tb',$data);
    }
	}

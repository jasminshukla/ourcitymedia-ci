<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Website extends CI_Controller {

    public function setCitySession()
	{
		if($this->session->set_userdata('city',$_POST['city_id']))
        {
            redirect(base_url());
        }
	}
    public function removeCitySession()
	{
		$this->session->unset_userdata('city');
	}
    public function removeCityLanguageSession()
	{
		$this->session->unset_userdata('city');
        $this->session->unset_userdata('language');
	}
    public function setLanguageSession()
	{
		$this->session->set_userdata('language',$_POST['language_id']);
	}
    public function removeLanguageSession()
	{
		$this->session->unset_userdata('language');
	}
	public function header_and_footer($page, $data)
    {
        $data['logo'] = 'assets/uploads/'.get_setting()['icon'];
        $data['facebook_url'] = '';
        $data['insta_url'] = '';
        // get news
        $news_cond = [];
        $article_cond = [];
        $cat_id = "";
        $data['city'] = 'City';       
        $data['language'] = 'All';   
        if($this->session->userdata('city'))
        {
            $cityData = $this->model->getRowData('news_city',['id'=>$this->session->userdata('city')]);
            $data['logo'] = 'assets/uploads/'.$cityData['icon'];
            $data['facebook_url'] = $cityData['facebook_url'];
            $data['insta_url'] = $cityData['insta_url'];  
            $data['city'] = $cityData['name'];            
            if($this->session->userdata('language')){
                $news_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
                $article_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
            }else{
                $news_cond = ['city_id'=>$this->session->userdata('city')];
                $article_cond = ['city_id'=>$this->session->userdata('city')];
            }
        }
        if($this->session->userdata('language'))
        {
            $langData = $this->model->getRowData('news_language',['id'=>$this->session->userdata('language')]);
            $data['language'] = $langData['name'];   
            if($this->session->userdata('city')){
                $news_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
                $article_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
            }else{
                $news_cond = ['language_id'=>$this->session->userdata('language')];
                $article_cond = ['language_id'=>$this->session->userdata('language')];
            }
        }
        if($this->uri->segment(1) == 'news')
        {
            $cat_id = $this->uri->segment(3);
        }
        $data['slider_news'] = $this->website_model->getNewsResultData($news_cond,$cat_id,false,false,$order_by='DESC');
        $data['all_news'] = $this->website_model->getNewsResultData($news_cond,$cat_id,false,$limit=6,$order_by='DESC');
        // $data['all_news'] = $this->website_model->getNewsResultData($news_cond,$cat_id,false,$limit=false,$order_by='DESC');
        $data['random_news'] = $this->website_model->getRandomNewsData($news_cond);
        $data['latest_news'] = $this->website_model->getLatestNewsRowData($news_cond);
        $data['latestNews'] = $this->website_model->getLatestNewsResultData($news_cond);
        $data['article_languages'] = array();
        $article_language = null;$data['article_language']=null;
        if(isset($_POST['article_language']) && $_POST['article_language']!==''){
            $article_language = $_POST['article_language'];
            $data['article_language'] = $_POST['article_language'];
        }
        $data['articles'] = $this->website_model->getArticleResultData($article_cond,$order_by='DESC',$article_language);
        $data['all_articles'] = $this->website_model->getArticleResultData($article_cond,$order_by='DESC');
        foreach($data['all_articles'] as $art){
            if(!in_array($art['language_id'],$data['article_languages'])){
                array_push($data['article_languages'],$art['language_id']);
            }	
        }
        $data['breaking_news'] = $this->website_model->getBreakingResultData($news_cond);
        // echo "<pre>";print_r($data['breaking_news']);die('A');
        // end get news
        $data['cities'] = $this->model->getResultData('news_city',['is_disable' => 0]);
        $data['news_categories'] = $this->model->getResultData('news_category',['is_disable' => 0]);
        $data['event_categories'] = $this->model->getResultData('event_category',['is_disable' => 0]);
        $data['languages'] = $this->model->getResultData('news_language',['is_disable' => 0]);
        $data['privacy_policy'] = $this->model->getRowData('privacy',[]);
        $data['term_condition'] = $this->model->getRowData('terms',[]);
        $data['advertisement'] = $this->website_model->getAdvertisementRowData();
        $this->load->view('website/includes/header',$data);
        $this->load->view('website/'.$page);
        $this->load->view('website/includes/footer');
    }
	public function index()
	{
        // $this->model->send_otp('918299419866','111111');
        // die();
		$data['title'] = 'Home';
        $page = 'index';
        $this->header_and_footer($page, $data);
	}
    public function news_detail()
	{
		$data['title'] = 'News Detail';
        $id = $this->uri->segment(2);
        $data['news'] = $this->news_model->getNewsRowData($id);
        $data['advertisement'] = $this->website_model->getAdvertisementRowData();
        $page = 'news_detail';
        $this->header_and_footer($page, $data);
	}
    public function privacy_policy()
	{
		$data['title'] = 'Privacy & Policy';
        $data['data'] = $this->model->getRowData('privacy',[]);
        $page = 'privacy_policy';
        $this->header_and_footer($page, $data);
	}
    public function terms_conditions()
	{
		$data['title'] = 'Terms & Conditions';
        $data['data'] = $this->model->getRowData('terms',[]);
        $page = 'terms_conditions';
        $this->header_and_footer($page, $data);
	}
    public function contact_us()
	{
        if($this->session->userdata('city'))
		{
			$row = $this->model->getRowData('news_city',['id'=>$this->session->userdata('city')]);
			$facebook_url = $row['facebook_url'];
			$insta_url = $row['insta_url'];
		}
		else
		{
			$row = $this->model->getRowData('settings',[]);
			$facebook_url = '';
			$insta_url = '';
		}
		$data = array(
			'icon' => base_url('assets/uploads/'.$row['icon'].''),
			'phone1' => $row['phone1'],
			'phone2' => $row['phone2'],
			'email1' => $row['email1'],
			'email2' => $row['email2'],
			'address' => $row['address'],
			'facebook_url' => $facebook_url,
			'insta_url' => $insta_url,
            'title' => 'Contact us'
		);
        $page = 'contact_us';
        $this->header_and_footer($page, $data);
	}
    public function submit_contact()
	{
        $contactEmailCount = $this->model->countData('contact',['email'=>$_POST['email']]);
        $contactPhoneCount = $this->model->getRowData('contact',['phone'=>$_POST['phone']]);
        if($contactEmailCount > 0)
        {
            echo json_encode(['return'=>false,'msg'=>'Email already exist!!']);
        }
        else if($contactPhoneCount > 0)
        {
            echo json_encode(['return'=>false,'msg'=>'Phone already exist!!']);
        }
        else
        {
            $array = array(
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'subject' => $_POST['subject'],
                'comment' => $_POST['comment'],
            );
            if($this->model->add('contact',$array))
            {
                echo json_encode(['return'=>true,'msg'=>'You details are submitted successfully..']);
            }
        }
        
	}
    // Category wise news
    public function news()
	{
        $data['category_id'] = $this->uri->segment(3);
        $data['category'] = $this->model->getRowData('news_category',['id'=>$data['category_id']]);
		$data['title'] = 'News';
        $page = 'news';
        $this->header_and_footer($page, $data);
	}
    // city wise events
    public function events()
	{
        $category_id = $this->uri->segment(3);
        if($this->session->userdata('city'))
        {
            if($this->session->userdata('language')){
                $cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
            }else{
                $cond = ['city_id'=>$this->session->userdata('city')];
            }
        }
        if($this->session->userdata('language'))
        {
            if($this->session->userdata('city')){
                $cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
            }else{
                $cond = ['language_id'=>$this->session->userdata('language')];
            }
        }
        else
        {
            $cond = [];
        }
        $data['category'] = $this->model->getRowData('event_category',['id'=>$category_id]);
        $data['all_events'] = $this->website_model->getEventsResultData($cond,$category_id);
		$data['title'] = 'Events';
        $page = 'events';
        $this->header_and_footer($page, $data);
	}
    public function event_detail()
	{
		$data['title'] = 'Event Detail';
        $id = $this->uri->segment(2);
        $data['event'] = $this->event_model->getEventRowData($id);
        $data['user'] = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
        $data['advertisement'] = $this->website_model->getAdvertisementRowData();
        $data['countEvents'] = $this->model->countData('event_attendee',['user_id'=>$this->session->userdata('user_id'), 'event_id'=>$data['event']['id']]);
        $page = 'event_detail';
        $this->header_and_footer($page, $data);
	}
    public function handleEvent()
	{
        if(isset($_POST['id']))
        {
            if($_POST['is_paid'] == 'Yes')
            {
                $payment_array = array(
                    'event_id' => $_POST['id'],
                    'user_id' => $this->session->userdata('user_id'),
                    'amount' => $_POST['amount'],
                );
                $this->model->add('event_payments',$payment_array);
            }
            $array = array(
                'event_id' => $_POST['id'],
                'user_id' => $this->session->userdata('user_id'),
            );
            if($this->model->add('event_attendee',$array))
            {
                echo json_encode(['return'=>true,'msg'=>'You are successfully registered to this event..']);
            }
        }
	}


    //AUTH
    public function register()
	{
        $data['event_id'] = $this->uri->segment(2);
		$data['title'] = 'Register';
        $this->load->view('website/register',$data);
	}
    
    
    public function login()
	{
		$data['title'] = 'Login';
        $this->load->view('website/login',$data);
	}
    public function submit_login()
	{
        $userCount = $this->model->countData('user',['emailid'=>$_POST['email']]);
        $userData = $this->model->getRowData('user',['emailid'=>$_POST['email']]);
        if($userCount == 0)
        {
            echo json_encode(['return'=>false,'msg'=>'Email does not exist!!']);
        }
        else if($userData['is_suspended'] == '1')
        {
            echo json_encode(['return'=>false,'msg'=>'User is suspended']);
        }
        else if($userData['password'] !== md5($_POST['password']))
        {
            echo json_encode(['return'=>false,'msg'=>'Password does not match!!']);
        }
        else
        {
            $this->session->set_userdata(array('user_email' => $userData['emailid'],'user_logged_in'=>TRUE,'user_id'=>$userData['id']) );
            echo json_encode(['return'=>true,'msg'=>'Logged in Successfully']);
        }
        
	}
	public function logout(){
		$this->session->unset_userdata(array('user_logged_in','user_mobile','user_id'));
		redirect(base_url());
	}
    
    //Membership
    public function membership()
	{
		$data['title'] = 'Memberships';
        $data['user'] = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
        $data['memberships'] = $this->model->getResultData('membership',['is_disable'=>0]);
        $page = 'membership';
        $this->header_and_footer($page, $data);
	}
    public function upgradeMembership()
	{
        if(isset($_POST['id']))
        {
            $membershipDetail = $this->model->getRowData('membership',['id'=>$_POST['id']]);
            $userDetail = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
            $duration = $membershipDetail['duration'];
            if(checkSubscriptionExpiration($userDetail['package_expired_on']) == 'expired' ||  $userDetail['package_expired_on'] == '' || $userDetail['package_expired_on'] == NULL)
            {
                $expiryDate = date('Y-m-d', strtotime('+'.$duration.''));
            }
            else
            {             
                $expiryDate = date('Y-m-d', strtotime("+".$duration."", strtotime($userDetail['package_expired_on']))); 
            }
            $array = array(
                'package_id' => $_POST['id'],
                'package_expired_on' => $expiryDate,
            );
            if($this->model->edit('user',$array,['id'=>$this->session->userdata('user_id')]))
            {
                echo json_encode(['return'=>true,'msg'=>'Membership upgraded successfully..']);
            }
            else
            {
                echo json_encode(['return'=>false,'msg'=>'Something went wrong']);
            }
            
        }
        else
        {
            echo json_encode(['return'=>false,'msg'=>'Membership id is required']);
        }
	}
    public function checkCurrentMembership()
	{
        $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
        if(checkSubscriptionExpiration($userData['package_expired_on']) == 'active')
        {
            echo json_encode(['return'=>true,'package_id'=>$userData['package_id'],'package_status'=>'active','expired_on'=>date('d-m-Y',strtotime($userData['package_expired_on']))]);
        }
        else
        {
            echo json_encode(['return'=>false,'package_id'=>$userData['package_id'],'package_status'=>'expired']);
        }
	}
    public function userProfile()
	{
		$data['title'] = 'Profile';
        $data['data'] = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
		$data['countries'] = $this->model->getResultData('countries',[]);
		$data['states'] = $this->model->getResultData('states',['country_id'=>$data['data']['country']]);
		$data['all_cities'] = $this->model->getResultData('cities',['state_id'=>$data['data']['state']]);
        $page = 'user_profile';
        $this->header_and_footer($page, $data);
	}

    public function article_detail()
	{
	    die('A');
		$data['title'] = 'Article Detail';
        $id = $this->uri->segment(2);
        $data['article'] = $this->article_model->getArticleRowData($id);
        $page = 'article_detail';
        $this->header_and_footer($page, $data);
	}

    
}

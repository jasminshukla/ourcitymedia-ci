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
        $data['city'] = 'All';   
        $city_cond = null;  
        if($this->session->userdata('city'))
        {
            $cityData = $this->model->getRowData('news_city',['id'=>$this->session->userdata('city')]);
            $data['city'] = $cityData['name'];  
            $cityData = $this->model->getRowData('news_city',['id'=>$this->session->userdata('city')]);
            $data['logo'] = 'assets/uploads/'.$cityData['icon'];
            $data['facebook_url'] = $cityData['facebook_url'];
            $data['insta_url'] = $cityData['insta_url'];  
            $data['city'] = $cityData['name'];           
            $city_cond = [$this->session->userdata('city'),0]; 
            if($this->session->userdata('language')){
                // $news_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
                
                $news_cond = ['language_id'=>$this->session->userdata('language')];
                // $article_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
                $article_cond = ['language_id'=>$this->session->userdata('language')];
            }else{
                // $news_cond = ['city_id'=>$this->session->userdata('city')];
                // $article_cond = ['city_id'=>$this->session->userdata('city')];
            }
        }
        if($this->session->userdata('language'))
        {
            $langData = $this->model->getRowData('news_language',['id'=>$this->session->userdata('language')]);
            $data['language'] = $langData['name'];   
            // if($this->session->userdata('city')){
            //     $news_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
            //     $article_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
            // }else{
                $news_cond = ['language_id'=>$this->session->userdata('language')];
                $article_cond = ['language_id'=>$this->session->userdata('language')];
            // }
        }
        if($this->uri->segment(1) == 'news')
        {
            $cat_id = $this->uri->segment(3);
        }
        $data['slider_news'] = $this->website_model->getNewsResultData($news_cond,$cat_id,false,$limit=5,$order_by='DESC',false,false,$city_cond);
        // $data['all_news'] = $this->website_model->getNewsResultData($news_cond,$cat_id,false,$limit=8,$order_by='DESC');
        //PAGINATION CODE START
        if (!isset ($_POST['page']) ) {  
            $data['page_number'] = 1;  
        } else {  
            $data['page_number'] = $_POST['page'];  
        }  
        $page_limit = 4;  
        if($data['page_number'] == 2){
            $page_limit = 8; 
        }
        // variable to store the number of rows per page

        
        // get the initial page number

        // $initial_page = ($data['page_number']-1) * $page_limit; 
        $initial_page = ($data['page_number']) * $page_limit; 

        // get the required number of pages
        $total_rows = count($this->website_model->getNewsResultData($news_cond,$cat_id,false,$limit=8,$order_by='DESC',false,false,$city_cond));
        // echo($page_limit);die('A');
        $data['total_pages'] = ceil ($total_rows / $page_limit);  

        //PAGINATION CODE END
        $data['all_news'] = $this->website_model->getNewsResultData($news_cond,$cat_id,false,$limit=false,$order_by='DESC',$initial_page,$page_limit,$city_cond);
        $data['random_news'] = $this->website_model->getRandomNewsData($news_cond,$city_cond);
        $data['latest_news'] = $this->website_model->getLatestNewsRowData($news_cond);
        $data['latestNews'] = $this->website_model->getLatestNewsResultData($news_cond,$city_cond);
        $data['article_languages'] = array();
        $article_language = null;$data['article_language']=null;
        if(isset($_POST['article_language']) && $_POST['article_language']!==''){
            $article_language = $_POST['article_language'];
            $data['article_language'] = $_POST['article_language'];
        }
        $data['articles'] = $this->website_model->getArticleResultData($article_cond,$order_by='DESC',$article_language,$city_cond);
        $data['all_articles'] = $this->website_model->getArticleResultData($article_cond,$order_by='DESC');
        foreach($data['all_articles'] as $art){
            if(!in_array($art['language_id'],$data['article_languages'])){
                array_push($data['article_languages'],$art['language_id']);
            }	
        }
        $data['breaking_news'] = $this->website_model->getBreakingResultData($news_cond,$city_cond,$limit=10);
        $data['latest_events'] = $this->website_model->getLatestEventsResultData($news_cond,$city_cond);
        // echo "<pre>";print_r($data['breaking_news']);die('A');
        // end get news
        $data['cities'] = $this->model->getResultData('news_city',['is_disable' => 0]);
        $data['news_categories'] = $this->model->getResultData('news_category',['is_disable' => 0]);
        $data['event_categories'] = $this->model->getResultData('event_category',['is_disable' => 0]);
        $data['authors'] = $this->model->getResultData('author',['is_disable' => 0]);
        $data['languages'] = $this->model->getResultData('news_language',['is_disable' => 0]);
        $data['privacy_policy'] = $this->model->getRowData('privacy',[]);
        $data['term_condition'] = $this->model->getRowData('terms',[]);
        $data['slider_advertisement'] = $this->website_model->getSliderAdvertisementRowData();
        $data['news_advertisement'] = $this->website_model->getNewsAdvertisementRowData();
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
    public function showMoreNews()
	{
        $news_cond = []; 
        $city_cond = null;  
        if($this->session->userdata('city'))
        {      
            $city_cond = [$this->session->userdata('city'),0]; 
            if($this->session->userdata('language')){
                $news_cond = ['language_id'=>$this->session->userdata('language')];
            }else{
                // $news_cond = ['city_id'=>$this->session->userdata('city')];
            }
        }
        if($this->session->userdata('language'))
        { 
            // if($this->session->userdata('city')){
            //     $news_cond = ['language_id'=>$this->session->userdata('language')];
            //     // $news_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language')];
            // }else{
                $news_cond = ['language_id'=>$this->session->userdata('language')];
            // }
        }
         //PAGINATION CODE START
         if (!isset ($_POST['page']) ) {  
            $data['page_number'] = 1;  
        } else {  
            $data['page_number'] = $_POST['page'];  
        }  
        $page_limit = 4;  
        if($data['page_number'] == 2){
            $page_limit = 8; 
        }
        // variable to store the number of rows per page

        
        // get the initial page number

        // $initial_page = ($data['page_number']-1) * $page_limit; 
        $initial_page = ($data['page_number']) * $page_limit; 

        // get the required number of pages
        $total_rows = count($this->website_model->getNewsResultData($news_cond,$cat_id="",false,$limit=8,$order_by='DESC',false,false,$city_cond));
        // echo($page_limit);die('A');
        $data['total_pages'] = ceil ($total_rows / $page_limit);  

        //PAGINATION CODE END
        $all_news = $this->website_model->getNewsResultData($news_cond,$cat_id="",false,$limit=false,$order_by='DESC',$initial_page,$page_limit,$city_cond);
        $news_data = '';
        foreach($all_news as $news){
        $news_data.=
        '<div class="col-lg-6">
            <div class="trending-news-item aa">
                <div class="trending-news-thumb">';
                    if($news['media_type'] == 'image'){
                        $news_data.= '<a href="'.base_url('news-detail/'.$news['id'].'').'" target="blank">
                            <img src="'.IMGS_URL.'assets/uploads/'.$news['media_url'].''.'" alt="trending">
                            
                        </a>';
                    } else{
                        $news_data.= '<a href="'.$news['video_url'].'" target="blank">
                            <img src="'.IMGS_URL.'assets/uploads/'.$news['media_url'].''.'" alt="trending" onerror="this.src='.base_url('website_assets/images/video.png').'" class="image">
                            <div class="overlay">
                                <a href="'.$news['video_url'].'" class="myicon" title="Click here" target="blank">
                                    <i class="fa fa-video"></i>
                                </a>
                            </div>
                        </a>
                        <!-- <iframe width="400" height="250" src="'.$news['media_url'].'" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->';
                    }
                    
                    $news_link = base_url('news-detail/'.$news['id']);
                    $news_title = $news['title'];
                    $click = "onclick=shareNews('$news_link')";
                    $news_data.='<div class="icon" >
                        <a href="javascript:void(0)" '.$click.'>
                        <img src="'.base_url('website_assets/images/icons/share.png').'" alt="" style="height: 16px;width: 15px;">
                        </a>
                    </div>
                </div>
                <div class="trending-news-content">
                    <div class="post-meta">
                        <div class="meta-categories">
                            <a href="#">'.strtoupper($news['category_name']).' / '.strtoupper($news['city_name']).' / <a href="'.base_url('author-news/'.$news['author_id'].'').'">'.strtoupper($news['author_name']).'</a>'.';</a>
                        </div>
                        <div class="meta-date">
                            <span>'.date('M d, Y',strtotime($news['created'])).';</span>
                        </div>
                    </div>
                    <a href="'.base_url('news-detail/'.$news['id'].'').'">';
                        
                        if(strlen($news['title']) > 100){
                            $news_data.= '<h3 class="title" style="min-height: 85px;">'.mb_substr($news['title'],0,100,'utf-8').';...</h3>';
                        } else{
                            $news_data.='<h3 class="title" style="min-height: 85px;">'.$news['title'].';</h3>';
                        }

                        if(strlen($news['description']) > 190){
                            $news_data.= '<div style="min-height: 190px;">
                                '.mb_substr(strip_tags($news['description']),0,190,'utf-8').';
                            ...<a class="text-blue read-more-btn" href="'.base_url('news-detail/'.$news['id'].'').'">Read More</a>
                            </div>';
                        } else{
                            $news_data.= '<span>'.$news['description'].';</span>';
                        }
                        $news_data.='</a>
                </div>
            </div>
        </div>';
        }
        echo $news_data;
        
	}
    public function news_detail()
	{
		$data['title'] = 'News Detail';
        $id = $this->uri->segment(2);
        $data['news'] = $this->news_model->getNewsRowData($id);
        $data['advertisement'] = $this->website_model->getDetailAdvertisementRowData();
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
        $data['event_types'] = $this->model->getResultData('event_type',['event_id'=>$id]);
        $data['event'] = $this->event_model->getEventRowData($id);
        $data['user'] = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
        $data['advertisement'] = $this->website_model->getDetailAdvertisementRowData();
        $data['countEvents'] = $this->model->countData('event_attendee',['user_id'=>$this->session->userdata('user_id'), 'event_id'=>$data['event']['id']]);
        $page = 'event_detail';
        $this->header_and_footer($page, $data);
	}
    public function handleEvent()
	{
        if(isset($_POST['id']))
        {
            $to = ['[', ']', '"'];
			$from   = ['', '', ''];
            $event_types = str_replace($to, $from, $_POST['event_types']);
            $event_types_arr = explode(',',$event_types);
            $quantities = str_replace($to, $from, $_POST['quantities']);
            $quantities_arr = explode(',',$quantities);
            $amounts = str_replace($to, $from, $_POST['amounts']);
            $amounts_arr = explode(',',$amounts);
            $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
            $eventData = $this->model->getRowData('events',['id'=>$_POST['id']]);
            $title = $eventData['title'];
            $event_id = $eventData['event_id'];

            $i=-1;foreach($event_types_arr as $types){ $i++;
                $typeData = $this->model->getRowData('event_type',['id'=>$types]);

                //start qr code
                
                $dir = 'assets/uploads/event_qr/';
                $filename = rand(10000, 10000000000);
                $uploadpath = $dir. $filename. '.png';
                $qrText = '';
                $qrText.='Event name - '.ucfirst($title).' | ';
                $qrText.='User name - '.ucfirst($userData['fullname']).' | ';
                $qrText.='User mobile - '.$userData['mobile'].' | ';
                $qrText.='Type - '.$typeData['type'].' | ';
                $qrText.='Quantity - '.$quantities_arr[$i].' | ';
                $qrText.='Event id - '.$event_id;

                //generate and upload QR code
                // QRcode::png($qrText,$uploadpath);
                //end qr code
                $array = array(
                    'event_id' => $_POST['id'],
                    'event_types' => $types,
                    'qty' => $quantities_arr[$i],
                    'amount' => $amounts_arr[$i],
                    'user_id' => $this->session->userdata('user_id'),
                    'qr_file' => 'event_qr/'.$filename.'.png',
                );
                $this->model->add('event_attendee',$array);
                
            }
            if($_POST['is_paid'] == 'Yes')
            {
                $payment_array = array(
                    'event_id' => $_POST['id'],
                    'user_id' => $this->session->userdata('user_id'),
                    'amount' => $_POST['amount'],
                );
                $this->model->add('event_payments',$payment_array);
            }
          
            echo json_encode(['return'=>true,'msg'=>'You are successfully registered to this event..']);
        }
	}


    //AUTH
    public function register()
	{
        $data['event_id'] = $this->uri->segment(2);
        $data['event_title'] = $this->uri->segment(3);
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

    public function articles()
	{
        $author_id = $this->uri->segment(3);
        $data['author'] = $this->model->getRowData('author',['id'=>$author_id]);
        $data['articles'] = $this->model->getResultData('article',['author_id'=>$author_id]);
		$data['title'] = 'Articles';
        $page = 'articles';
        $this->header_and_footer($page, $data);
	}
    public function article_detail()
	{
		$data['title'] = 'Article Detail';
        $id = $this->uri->segment(2);
        $data['article'] = $this->website_model->getArticleRowData($id);
        $page = 'article_detail';
        $this->header_and_footer($page, $data);
	}
    public function authorNews()
	{
		$data['title'] = 'Author News';
        $author_id = $this->uri->segment(2);
        $data['author'] = $this->model->getRowData('author',['id'=>$author_id]);
        $data['author_news'] = $this->website_model->getAuthorNewsResultData($author_id);
        $page = 'author_news';
        $this->header_and_footer($page, $data);
	}

    public function userEvents()
	{
		$data['title'] = 'Events';
        $data['list'] = $this->website_model->getUserEventsResultData();
	
        $page = 'user_events';
        $this->header_and_footer($page, $data);
	}
    
}

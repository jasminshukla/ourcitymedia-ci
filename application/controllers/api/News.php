<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class News extends CI_Controller {

	public function allNews()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {

				

                $response = [];
        		$news_cond = [];
                $cat_id = "";
				$language_id = "";
				if(isset($_REQUEST['language_id']))
                {
					$language_id = $_REQUEST['language_id'];
                }
                if(isset($_REQUEST['category_id']))
                {
                    $cat_id = $_REQUEST['category_id'];
                }
				if(isset($_REQUEST['city_id']))
				{
					$cityData = $this->model->getRowData('news_city',['id'=>$_REQUEST['city_id']]);
					$array['logo'] = base_url('assets/uploads/'.$cityData['icon'].'');
					$array['facebook_url'] = $cityData['facebook_url'];
					$array['insta_url'] = $cityData['insta_url'];
					$news_cond = ['city_id'=>$_REQUEST['city_id']];
				}
				 //pagination code start
				 if (!isset ($_REQUEST['page']) ) {  
					$page_number = 1;  
				} else {  
					$page_number = $_REQUEST['page'];  
				}  
				// variable to store the number of rows per page

				$limit = 10;  

				// get the initial page number

				$initial_page = ($page_number-1) * $limit; 

				//pagination code end
				
				 // get the required number of pages
				 $total_rows = count($this->website_model->getNewsResultData($news_cond,$cat_id,$language_id,false,$order_by='DESC'));
				 $total_pages = ceil ($total_rows / $limit);  


				 //pagination code end

                $list = $this->website_model->getNewsResultData($news_cond,$cat_id,$language_id,false,$order_by='DESC',$initial_page,$limit);
				//  echo $this->db->last_query();
				//  exit();
        		foreach($list as $key => $val)
        		{
        			if($val['media_type'] == 'image')
        			{
        				$media_url = base_url('assets/uploads/'.$val['media_url'].'');
						$video_url = '';
        			}
        			else
        			{
						$media_url = base_url('assets/uploads/'.$val['media_url'].'');
        				$video_url = $val['video_url'];
        			}
        			$array = array(
        				'id' => $val['id'],
        				'title' => $val['title'],
        				'category_id' => $val['category_id'],
        				'category_name' => $val['category_name'],
        				'language_id' => $val['language_id'],
        				'language_name' => $val['language_name'],
        				'city_id' => $val['city_id'],
        				'city_name' => $val['city_name'],
        				'description' => $val['description'],
        				'media_type' => $val['media_type'],
        				'media_url' => $media_url,
        				'video_url' => $video_url,
        				'is_breaking' => $val['is_breaking'],
        				'url' => base_url('news-detail/'.$val['id'].''),
        				'date' => date('d-m-Y',strtotime($val['created'])),
        			);
					
					if(isset($_REQUEST['user_id']))
					{
						$getUserReaction = $this->model->getRowData('user_reaction',['user_id'=>$_REQUEST['user_id'],'news_id'=>$val['id']]);
						if($getUserReaction){
							$getReactionDetail = $this->model->getRowData('news_reaction',['id'=>$getUserReaction['reaction_id']]);
						}
    					
						$getNewsSavedCount = $this->model->countData('saved_news',['user_id'=>$_REQUEST['user_id'],'news_id'=>$val['id']]);
						if(!empty($getUserReaction)){
    						$array['reaction_id'] = $getReactionDetail['id'];
    						$array['reaction_name'] = $getReactionDetail['name'];
    						$array['reaction_icon'] = base_url('assets/uploads/'.$getReactionDetail['icon'].'');
						}else{
					    $array['reaction_id'] = '';
						$array['reaction_name'] = '';
						$array['reaction_icon'] = '';
						
						}
						if($getNewsSavedCount > 0){
								$array['saved'] = 'yes';
							}else{
								$array['saved'] = 'no';
							}
					}
					$array['total_reactions'] = $this->model->countData('user_reaction',['news_id'=>$val['id']]);
        			array_push($response,$array);
        		}
        		echo json_encode(['return'=>true,'list'=>$response]);
				clearstatcache();
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
	public function news_by_id()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
        		if(isset($_REQUEST['id']))
        		{
					$response = [];
					$news_cond = [];
					$cat_id = "";
					$language_id = "";
					if(isset($_REQUEST['language_id']))
					{
						$language_id = $_REQUEST['language_id'];
					}
					if(isset($_REQUEST['category_id']))
					{
						$cat_id = $_REQUEST['category_id'];
					}
					if(isset($_REQUEST['city_id']))
					{
						$cityData = $this->model->getRowData('news_city',['id'=>$_REQUEST['city_id']]);
						$data['logo'] = 'assets/uploads/'.$cityData['icon'];
						$data['facebook_url'] = $cityData['facebook_url'];
						$data['insta_url'] = $cityData['insta_url'];
						$news_cond = ['city_id'=>$_REQUEST['city_id']];
					}
        			$data = $this->news_model->getNewsRowData($_REQUEST['id'],$news_cond,$cat_id,$language_id);
        			if(!empty($data))
        			{
						$media_url = base_url('assets/uploads/'.$data['media_url'].'');
						if($data['media_type'] == 'image')
						{
							$video_url = '';
						}
						else
						{
							// $media_url = $data['media_url'];
							$video_url = $data['video_url'];
						}
						$array = array(
							'id' => $data['id'],
							'title' => $data['title'],
							'category_id' => $data['category_id'],
							'category_name' => $data['category_name'],
							'language_id' => $data['language_id'],
							'language_name' => $data['language_name'],
							'city_id' => $data['city_id'],
							'city_name' => $data['city_name'],
							'description' => $data['description'],
							'media_type' => $data['media_type'],
							'media_url' => $media_url,
							'video_url' => $video_url,
							'is_breaking' => $data['is_breaking'],
							'url' => base_url('news-detail/'.$data['id'].''),
							'date' => date('d-m-Y',strtotime($data['created'])),
						);
						if(isset($_REQUEST['user_id']))
						{
							$getUserReaction = $this->model->getRowData('user_reaction',['user_id'=>$_REQUEST['user_id'],'news_id'=>$data['id']]);
							$getReactionDetail = $this->model->getRowData('news_reaction',['id'=>$getUserReaction['reaction_id']]);
							$getNewsSavedCount = $this->model->countData('saved_news',['user_id'=>$_REQUEST['user_id'],'news_id'=>$data['id']]);
							if(!empty($getUserReaction)){
								$array['reaction_id'] = $getReactionDetail['id'];
								$array['reaction_name'] = $getReactionDetail['name'];
								$array['reaction_icon'] = base_url('assets/uploads/'.$getReactionDetail['icon'].'');
							}else{
							$array['reaction_id'] = '';
							$array['reaction_name'] = '';
							$array['reaction_icon'] = '';
							
							}
							if($getNewsSavedCount > 0){
								$array['saved'] = 'yes';
							}else{
								$array['saved'] = 'no';
							}
						}
						$array['total_reactions'] = $this->model->countData('user_reaction',['news_id'=>$data['id']]);
						array_push($response,$array);
        				echo json_encode(['return'=>true,'list'=>$response]);
						clearstatcache();
        			}
        			else
        			{
        				echo json_encode(['return'=>false,'msg'=>'No data found']);
        			}
        		}
        		else
        		{
        			echo json_encode(['return'=>false,'msg'=>'`id` is required']);
        		}
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
	    
	public function newsReaction()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
                $list = $this->model->getResultData('news_reaction',['is_hidden'=>0]);
        		foreach($list as $key => $val)
        		{
        			$array = array(
        				'id' => $val['id'],
        				'name' => $val['name'],
        				'icon' => base_url('assets/uploads/'.$val['icon'].''),
        				'created' => $val['created'],
        			);
        			array_push($response,$array);
        		}
        		echo json_encode(['return'=>true,'list'=>$response]);
				clearstatcache();
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
    public function addUserReaction()
    {
        if(isset($_POST['api_key']) && $_POST['api_key']!=='')
	    {
    	    if($_POST['api_key'] == get_setting()['api_key'])
    	    {
        		if(isset($_POST['user_id']) && $_POST['user_id'] !== '' && isset($_POST['news_id']) && $_POST['news_id'] !== '' && isset($_POST['reaction_id']) && $_POST['reaction_id'] !== '')
        		{
        			$countUserReaction = $this->model->countData('user_reaction',['user_id'=>$_POST['user_id'],'news_id'=>$_POST['news_id']]);
        			$array = array(
        				'user_id' => $_POST['user_id'],
        				'news_id' => $_POST['news_id'],
        				'reaction_id' => $_POST['reaction_id'],
        			);
        			if($countUserReaction > 0)
        			{
        				$getUserReaction = $this->model->getRowData('user_reaction',['user_id'=>$_POST['user_id'],'news_id'=>$_POST['news_id']]);
        				if($this->model->edit('user_reaction',$array,['id'=>$getUserReaction['id']]))
        				{
        					echo json_encode(['return'=>true,'msg'=>'Reaction updated successfully..']);
        				}
        			}
        			else
        			{
        				if($this->model->add('user_reaction',$array))
        				{
        					echo json_encode(['return'=>true,'msg'=>'Reaction added successfully..']);
        				}
        			}
        		}
        		else
                {
                    echo json_encode(['return'=>false,'msg'=>'`user_id`,`news_id`,`reaction_id` is required']);
                }
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
	public function saveNews()
    {
        if(isset($_POST['api_key']) && $_POST['api_key']!=='')
	    {
    	    if($_POST['api_key'] == get_setting()['api_key'])
    	    {
        		if(isset($_POST['user_id']) && $_POST['user_id'] !== '' && isset($_POST['news_id']) && $_POST['news_id'] !== '')
        		{
					if(isset($_POST['is_save']) && $_POST['is_save'] == 'true'){
						$countSavedNews = $this->model->countData('saved_news',['user_id'=>$_POST['user_id'],'news_id'=>$_POST['news_id']]);
						$array = array(
							'user_id' => $_POST['user_id'],
							'news_id' => $_POST['news_id'],
						);
						if($countSavedNews > 0)
						{
							echo json_encode(['return'=>false,'msg'=>'News already saved']);
						}
						else
						{
							if($this->model->add('saved_news',$array))
							{
								echo json_encode(['return'=>true,'msg'=>'News saved successfully..']);
							}
						}
					}
					else if(isset($_POST['is_save']) && $_POST['is_save'] == 'false')
					{
						if($this->model->deleteData('saved_news',['user_id'=>$_POST['user_id'],'news_id'=>$_POST['news_id']]))
						{
							echo json_encode(['return'=>true,'msg'=>'News unsaved successfully..']);
						}
					}
					else
					{
						echo json_encode(['return'=>false,'msg'=>'`is_save` is required']);
					}
        		}
        		else
                {
                    echo json_encode(['return'=>false,'msg'=>'`user_id`,`news_id` is required']);
                }
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
	public function getSavedNews()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
				if(isset($_REQUEST['user_id']) && $_REQUEST['user_id']!=='')
    	    	{
					$response = [];
					$list = $this->news_model->getSavedNewsResultData($_REQUEST['user_id']);
					foreach($list as $key => $val)
					{
						$media_url = base_url('assets/uploads/'.$val['media_url'].'');
					    if($val['media_type'] == 'image')
            			{
							$video_url = '';
            			}
            			else
            			{
            				// $media_url = $val['media_url'];
							$video_url = $val['video_url'];
            			}
						// $array = array(
						// 	'id' => $val['id'],
						// 	'user_id' => $val['user_id'],
						// 	'news_id' => $val['news_id'],
						// 	'username' => $val['username'],
						// 	'news_title' => $val['news_title'],
						// 	'description' => $val['description'],
            			// 	'media_type' => $val['media_type'],
            			// 	'media_url' => $media_url,
            			// 	'is_breaking' => $val['is_breaking'],
						// 	'created' => $val['created'],
						// );
						$array = array(
							'id' => $val['news_id'],
							'title' => $val['news_title'],
							'category_id' => $val['category_id'],
							'category_name' => $val['category_name'],
							'language_id' => $val['language_id'],
							'language_name' => $val['language_name'],
							'city_id' => $val['city_id'],
							'city_name' => $val['city_name'],
							'description' => $val['description'],
							'media_type' => $val['media_type'],
							'media_url' => $media_url,
							'video_url' => $video_url,
							'is_breaking' => $val['is_breaking'],
							'url' => base_url('news-detail/'.$val['news_id'].''),
							'date' => date('d-m-Y',strtotime($val['created'])),
						);
						$getUserReaction = $this->model->getRowData('user_reaction',['user_id'=>$_REQUEST['user_id'],'news_id'=>$val['news_id']]);
    					$getReactionDetail = $this->model->getRowData('news_reaction',['id'=>$getUserReaction['reaction_id']]);
						$getNewsSavedCount = $this->model->countData('saved_news',['user_id'=>$_REQUEST['user_id'],'news_id'=>$val['news_id']]);
						if(!empty($getUserReaction)){
    						$array['reaction_id'] = $getReactionDetail['id'];
    						$array['reaction_name'] = $getReactionDetail['name'];
    						$array['reaction_icon'] = base_url('assets/uploads/'.$getReactionDetail['icon'].'');
						}else{
					    $array['reaction_id'] = '';
						$array['reaction_name'] = '';
						$array['reaction_icon'] = '';
						
						}
						if($getNewsSavedCount > 0){
							$array['saved'] = 'yes';
						}else{
							$array['saved'] = 'no';
						}
						$array['total_reactions'] = $this->model->countData('user_reaction',['news_id'=>$val['news_id']]);
						array_push($response,$array);
					}
					echo json_encode(['return'=>true,'list'=>$response]);
					clearstatcache();
				}
				else
				{
					echo json_encode(['return'=>false,'msg'=>'user_id is required']);
				}
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }

	
}
